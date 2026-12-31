<?php

namespace App\Controllers;

use App\Models\PostModel;

class Board extends BaseController
{
    private function getDefaultSkin(): string
    {
        $path = WRITEPATH . 'layout/settings.json';
        if (!is_file($path)) {
            return 'default';
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $skin = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($decoded['default_skin'] ?? 'default'));
        return $skin !== '' ? $skin : 'default';
    }

    /**
     * IP 차단 여부 확인 (차단 시 403 응답 반환, 아니면 null)
     * $boardId가 null이면 전체 게시판(board_id = 0) 차단만 검사합니다.
     */
    private function checkIpBan(?int $boardId = null)
    {
        $ip = $this->request->getIPAddress();
        $ipBanModel = new \App\Models\BoardIpBanModel();

        if (! $ipBanModel->isBlocked($ip, $boardId)) {
            return null;
        }

        $html = view('layout/header', ['title' => '접근 차단'])
            . '<div class="max-w-xl mx-auto my-12 bg-white border border-rose-200 rounded-2xl p-10 text-center shadow-sm">'
            . '<h2 class="text-2xl font-bold text-rose-600 mb-3">IP가 차단되어 접근할 수 없습니다</h2>'
            . '<p class="text-gray-600">관리자에 의해 차단된 IP 주소로는 이 게시판을 이용할 수 없습니다.</p>'
            . '<p class="text-xs text-gray-400 mt-4">접속 IP: ' . esc($ip) . '</p>'
            . '</div>'
            . view('layout/footer');

        return $this->response->setStatusCode(403)->setBody($html);
    }

    public function index()
    {
        $model = new PostModel();
        $boardModel = new \App\Models\BoardConfigModel();

        $code = trim((string) $this->request->getGet('id'));

        if ($code === '') {
            if ($blocked = $this->checkIpBan()) {
                return $blocked;
            }

            $data = [
                'title'            => '메인',
                'boardRecentPosts' => $model->getRecentPostsByBoard(5, true),
                'skin'             => $this->getDefaultSkin(),
            ];

            echo view('layout/header', $data);
            echo view(\App\Libraries\SkinResolver::resolveView($data['skin'], 'home'), $data);
            echo view('layout/footer');
            return;
        }

        $board = $boardModel->where('code', $code)->first();
        if (!$board) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($blocked = $this->checkIpBan((int) $board['id'])) {
            return $blocked;
        }

        $data['posts'] = $model->getPostsWithNickname($board['id']);
        $data['model'] = $model; // 시간 변환 메서드 사용을 위해 모델 전달
        $data['board'] = $board;
        $data['title'] = $board['title'] ?? '게시글 목록';

        $skin = $board['skin'] ?? $this->getDefaultSkin();
        $data['skin'] = $skin;

        // 반드시 echo를 붙여서 차례대로 출력해야 합니다.
        echo view('layout/header', $data);
        echo view(\App\Libraries\SkinResolver::resolveView($skin, 'list'), $data);
        echo view('layout/footer');
    }


    public function view($id = null)
    {
        $model = new PostModel();
        $boardModel = new \App\Models\BoardConfigModel();

        $boardCode = trim((string) $this->request->getGet('id'));
        $postNo = $this->request->getGet('no');

        $board = null;
        $post = null;

        if ($boardCode !== '' && $postNo !== null && $postNo !== '') {
            $board = $boardModel->where('code', $boardCode)->first();
            if (!$board) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $post = $model->where('board_id', $board['id'])->where($model->getTable() . '.id', $postNo)->first();
            if (!$post) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        } else {
            $postId = $postNo !== null && $postNo !== '' ? $postNo : $id;
            $post = $model->find($postId);

            if (!$post) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $board = $boardModel->find($post['board_id'] ?? null);
            if ($boardCode !== '' && (!$board || ($board['code'] ?? '') !== $boardCode)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        if ($blocked = $this->checkIpBan($board ? (int) $board['id'] : null)) {
            return $blocked;
        }

        // 3. 조회수 증가 (선택 사항)
        $model->update($post['id'], ['views' => $post['views'] + 1]);
        $post['views'] = (int) ($post['views'] ?? 0) + 1;

        $skin = $board['skin'] ?? $this->getDefaultSkin();

        $data = [
            'post'  => $post,
            'model' => $model, // 뷰에서 convertToKST() 사용을 위해 전달
            'board' => $board,
            'skin'  => $skin,
        ];

        //return view('board/view', $data);
        echo view('layout/header', $data);
        echo view(\App\Libraries\SkinResolver::resolveView($skin, 'view'), $data);
        echo view('layout/footer');
    }

    public function create($board_id = null) // 기본값은 공지사항(1)으로 설정
    {
        $boardModel = new \App\Models\BoardConfigModel();
        $boardId = $board_id ?? $this->request->getGet('board_id') ?? $this->request->getGet('id') ?? 1;
        $board = $boardModel->find($boardId);

        if (!$board) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        if ($blocked = $this->checkIpBan((int) $board['id'])) {
            return $blocked;
        }

        // DB에 저장된 "질문,답변,정보" 문자열을 배열로 변환
        $categories = [];
        if (!empty($board['categories'])) {
            $categories = explode(',', $board['categories']);
        }

        $skin = $board['skin'] ?? $this->getDefaultSkin();
        $data = [
            'title'      => $board['title'] . ' 글쓰기',
            'board_id'   => $board['id'],
            'categories' => $categories,
            'board'      => $board,
            'skin'       => $skin,
        ];

        echo view('layout/header', $data);
        echo view(\App\Libraries\SkinResolver::resolveView($skin, 'create'), $data);
        echo view('layout/footer');
    }
    public function store()
    {
        $postBoardId = (int) $this->request->getPost('board_id');
        if ($blocked = $this->checkIpBan($postBoardId > 0 ? $postBoardId : null)) {
            return $blocked;
        }

        $boardPath = config('App')->boardPath; // 'c4bbs'
        $uploadDir = config('App')->uploadDir; // 'uploads'

        // 1. 기준이 되는 public 절대 경로 확보
        $basePath = rtrim(FCPATH, DIRECTORY_SEPARATOR);

        // 2. 최종 목적지 조립
        $targetPath = $basePath . DIRECTORY_SEPARATOR . $boardPath . DIRECTORY_SEPARATOR . $uploadDir;

        $model = new \App\Models\PostModel();


        // 1. 이미지 파일 처리
        $file = $this->request->getFile('userfile');

        // 1. 목적지 폴더가 없으면 생성 (0777 권한)
        if (!is_dir($targetPath)) {
            mkdir($targetPath, 0777, true);
        }

        try {
            if ($file->isValid() && !$file->hasMoved()) {

                $imgName = $file->getRandomName();

                $file->move($targetPath, $imgName);
                echo "업로드 성공: " . $targetPath . DIRECTORY_SEPARATOR . $imgName;
            } else {
                echo "파일이 유효하지 않거나 이미 이동됨: " . $file->getErrorString();
            }
        } catch (\Exception $e) {
            die("이동 중 에러 발생: " . $e->getMessage());
        }

        // 2. 데이터 저장
        // PostModel에서 $useTimestamps = true 설정 시, 
        // 기본적으로 UTC 기반의 현재 시간이 created_at에 저장됩니다.
        $data = [
            'board_id' => $this->request->getPost('board_id'),
            //'board_id' => 1,
            'category' => $this->request->getPost('category'), // 선택된 카테고리 저장
            'user_id'  => session()->get('user_id'),
            'writer'   => session()->get('nickname'),
            'title'    => $this->request->getPost('title'),
            'content'  => $this->request->getPost('content'),
            // $imgName이 존재하고 값이 있으면 그 값을, 없으면 null을 저장
            'image'    => $imgName ?? null,
            'views'    => 0
        ];

        if ($model->save($data)) {
            // 성공 시 목록으로 이동
            return redirect()->to(base_url('list'))->with('message', '새 글이 등록되었습니다.');
        } else {
            // 실패 시 이전 페이지로 이동
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
    }

    public function edit($id = null)
    {
        $model = new \App\Models\PostModel();
        $post = $model->find($id);

        if (!$post) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // 게시판 설정 정보 가져오기 (카테고리 목록 추출용)
        $boardModel = new \App\Models\BoardConfigModel();
        $board = $boardModel->find($post['board_id']);

        if ($blocked = $this->checkIpBan(!empty($post['board_id']) ? (int) $post['board_id'] : null)) {
            return $blocked;
        }

        $categories = [];
        if ($board && !empty($board['categories'])) {
            $categories = explode(',', $board['categories']);
        }

        $skin = $board['skin'] ?? $this->getDefaultSkin();
        $data = [
            'title'      => '게시글 수정',
            'post'       => $post,
            'categories' => $categories, // 카테고리 배열 전달
            'board'      => $board,
            'skin'       => $skin,
        ];

        echo view('layout/header', $data);
        echo view(\App\Libraries\SkinResolver::resolveView($skin, 'edit'), $data);
        echo view('layout/footer');
    }

    // 2. 수정 데이터 처리
    public function update($id = null)
    {
        //die('Hello');        

        $boardPath = config('App')->boardPath; // 'c4bbs'
        $uploadDir = config('App')->uploadDir; // 'uploads'

        // 1. 기준이 되는 public 절대 경로 확보
        $basePath = rtrim(FCPATH, DIRECTORY_SEPARATOR);

        // 2. 최종 목적지 조립
        $targetPath = $basePath . DIRECTORY_SEPARATOR . $boardPath . DIRECTORY_SEPARATOR . $uploadDir;


        $model = new \App\Models\PostModel();
        $post = $model->find($id);

        if (!$post) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        if ($blocked = $this->checkIpBan(!empty($post['board_id']) ? (int) $post['board_id'] : null)) {
            return $blocked;
        }

        $imgName = $post['image']; // 기본값은 기존 파일명
        $file = $this->request->getFile('userfile');

        // 새 이미지가 업로드 되었을 경우
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // 기존 파일이 있다면 삭제 (서버 용량 관리)
            if ($post['image'] && file_exists($targetPath . DIRECTORY_SEPARATOR . $post['image'])) {
                unlink($targetPath . DIRECTORY_SEPARATOR . $post['image']);
            }

            $imgName = $file->getRandomName();
            $file->move($targetPath, $imgName);
            $fileName = $file->getName();
        }

        $updateData = [
            'category' => $this->request->getPost('category'), // 카테고리 업데이트 추가
            'title'    => $this->request->getPost('title'),
            'content'  => $this->request->getPost('content'),
            'writer'   => $this->request->getPost('writer'),
            'image'    => $imgName,
            'filename' => $fileName,
        ];

        if ($model->update($id, $updateData)) {
            return redirect()->to(base_url('view/' . $id))->with('message', '게시글이 수정되었습니다.');
        } else {
            return redirect()->back()->withInput();
        }
    }

    public function delete($id = null)
    {

        $boardPath = config('App')->boardPath; // 'c4bbs'
        $uploadDir = config('App')->uploadDir; // 'uploads'

        $basePath = rtrim(FCPATH, DIRECTORY_SEPARATOR);

        // 2. 최종 목적지 조립
        $targetPath = $basePath . DIRECTORY_SEPARATOR . $boardPath . DIRECTORY_SEPARATOR . $uploadDir;

        $model = new \App\Models\PostModel();
        $post = $model->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($blocked = $this->checkIpBan(!empty($post['board_id']) ? (int) $post['board_id'] : null)) {
            return $blocked;
        }

        // 1. 서버에서 실제 이미지 파일 삭제
        if ($post['image'] && file_exists($targetPath . DIRECTORY_SEPARATOR . $post['image'])) {
            unlink($targetPath . DIRECTORY_SEPARATOR . $post['image']);
        }

        // 2. DB 레코드 삭제
        $model->delete($id);

        //return redirect()->to(base_url('list'))->with('message', '게시글과 첨부파일이 안전하게 삭제되었습니다.');
        return redirect()->to('/admin/boardPosts/1')->withInput();
    }

    public function vote($id = null)
    {
        $model = new \App\Models\PostModel();
        $post = $model->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($blocked = $this->checkIpBan(!empty($post['board_id']) ? (int) $post['board_id'] : null)) {
            return $blocked;
        }

        $type = $this->request->getPost('type');
        if (! in_array($type, ['like', 'dislike'], true)) {
            return redirect()->back()->with('error', '잘못된 요청입니다.');
        }

        $session = session();
        $userId = $session->get('user_id');
        if ($userId) {
            $voterKey = 'user:' . $userId;
        } else {
            $voterKey = 'guest:' . session_id();
        }

        $db = \Config\Database::connect();
        $builder = $db->table('post_votes');
        $existing = $builder->where('post_id', $id)->where('voter_key', $voterKey)->get()->getRowArray();

        if ($existing) {
            return redirect()->back()->with('error', '이미 추천/비추천에 참여했습니다.');
        }

        $builder->insert([
            'post_id'    => (int) $id,
            'user_id'    => $userId ? (int) $userId : null,
            'voter_key'  => $voterKey,
            'vote_type'  => $type,
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);

        $field = $type === 'like' ? 'likes' : 'dislikes';
        $db->table('posts')->set($field, $field . '+1', false)->where('id', $id)->update();

        $message = $type === 'like' ? '추천했습니다.' : '비추천했습니다.';
        return redirect()->back()->with('message', $message);
    }
}
