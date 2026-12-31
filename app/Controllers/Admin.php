<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    /**
     * 레이아웃 저장 디렉토리 경로 반환
     */
    private function getLayoutDir(): string
    {
        $dir = WRITEPATH . 'layout' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private function getLayoutSettingsPath(): string
    {
        return $this->getLayoutDir() . 'settings.json';
    }

    private function loadLayoutSettings(): array
    {
        $path = $this->getLayoutSettingsPath();
        $defaults = ['default_skin' => 'default'];

        if (!is_file($path)) {
            return $defaults;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $skin = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($decoded['default_skin'] ?? 'default'));
        $defaults['default_skin'] = $skin !== '' ? $skin : 'default';

        return $defaults;
    }

    private function saveLayoutSettings(array $settings): bool
    {
        $path = $this->getLayoutSettingsPath();
        return file_put_contents($path, json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * 현재 적용 중인 헤더/푸터 HTML 조회
     * 커스텀 저장 파일이 없으면 기존 기본 뷰(또는 기본 템플릿)를 반환
     */
    private function loadLayoutPart(string $part): array
    {
        $dir = $this->getLayoutDir();
        $customFile = $dir . 'custom_' . $part . '.html';

        if (is_file($customFile)) {
            return [
                'content'   => (string) file_get_contents($customFile),
                'is_custom' => true,
                'source'    => 'custom_' . $part . '.html',
            ];
        }

        // 기본 뷰 파일 탐색 순서 (프로젝트 뷰 구조에 맞게 필요 시 조정)
        $candidates = [
            APPPATH . 'Views/layout/' . $part . '.php',
            APPPATH . 'Views/layouts/' . $part . '.php',
            APPPATH . 'Views/partials/' . $part . '.php',
            APPPATH . 'Views/' . $part . '.php',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return [
                    'content'   => (string) file_get_contents($candidate),
                    'is_custom' => false,
                    'source'    => basename($candidate),
                ];
            }
        }

        $defaultFallback = $part === 'header'
            ? "<header class=\"border-b py-4 px-6 bg-white\">\n  <div class=\"container mx-auto flex justify-between items-center\">\n    <a href=\"/\" class=\"font-bold text-lg\">c4board</a>\n  </div>\n</header>"
            : "<footer class=\"border-t py-6 px-6 bg-gray-50 text-center text-sm text-gray-500\">\n  <p>&copy; " . date('Y') . " c4board. All rights reserved.</p>\n</footer>";

        return [
            'content'   => $defaultFallback,
            'is_custom' => false,
            'source'    => 'default_fallback',
        ];
    }

    /**
     * 업로드 파일 또는 텍스트 입력값에서 레이아웃 HTML 추출
     */
    private function resolveLayoutInput(string $part): array
    {
        $file = $this->request->getFile($part . '_file');
        $text = $this->request->getPost($part . '_html');

        // 1. 파일이 업로드된 경우 우선 반영
        if ($file !== null && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower((string) $file->getClientExtension());
            $allowedExt = ['html', 'htm', 'php', 'txt'];

            if (!in_array($ext, $allowedExt, true)) {
                return [
                    'error' => strtoupper($part) . ' 파일은 html, htm, php, txt 확장자만 허용됩니다.',
                ];
            }

            if ($file->getSizeByUnit('kb') > 512) {
                return [
                    'error' => strtoupper($part) . ' 파일 크기는 512KB 이하만 가능합니다.',
                ];
            }

            $raw = file_get_contents($file->getTempName());
            return [
                'content' => $raw === false ? '' : $raw,
            ];
        }

        // 2. 텍스트 입력값 반영
        return [
            'content' => $text !== null ? (string) $text : '',
        ];
    }

    // 레이아웃 설정 폼 (헤더 / 푸터 / 스킨)
    public function layout()
    {
        $headerInfo = $this->loadLayoutPart('header');
        $footerInfo = $this->loadLayoutPart('footer');
        $settings = $this->loadLayoutSettings();

        $data = [
            'title'         => '레이아웃 설정',
            'activeMenu'    => 'layout',
            'headerHtml'    => $headerInfo['content'],
            'footerHtml'    => $footerInfo['content'],
            'headerMeta'    => $headerInfo,
            'footerMeta'    => $footerInfo,
            'defaultSkin'   => $settings['default_skin'] ?? 'default',
            'availableSkins'=> \App\Libraries\SkinResolver::listAvailableSkins(),
        ];

        return view('admin/layout', $data);
    }

    // 레이아웃 저장 (텍스트 또는 파일 업로드)
    public function layoutUpdate()
    {
        $headerResolved = $this->resolveLayoutInput('header');
        if (isset($headerResolved['error'])) {
            return redirect()->back()->withInput()->with('error', $headerResolved['error']);
        }

        $footerResolved = $this->resolveLayoutInput('footer');
        if (isset($footerResolved['error'])) {
            return redirect()->back()->withInput()->with('error', $footerResolved['error']);
        }

        $dir = $this->getLayoutDir();
        $headerSaved = file_put_contents($dir . 'custom_header.html', $headerResolved['content']);
        $footerSaved = file_put_contents($dir . 'custom_footer.html', $footerResolved['content']);

        $defaultSkin = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($this->request->getPost('default_skin') ?? 'default'));
        if ($defaultSkin === '') {
            $defaultSkin = 'default';
        }
        $settingsSaved = $this->saveLayoutSettings(['default_skin' => $defaultSkin]);

        if ($headerSaved === false || $footerSaved === false || !$settingsSaved) {
            return redirect()->back()->withInput()->with('error', '레이아웃 설정을 저장하는 중 오류가 발생했습니다.');
        }

        return redirect()->to(base_url('admin/layout'))->with('message', '레이아웃 및 스킨 설정이 저장되었습니다.');
    }

    // 기본 레이아웃으로 초기화
    public function layoutReset()
    {
        $dir = $this->getLayoutDir();
        foreach (['custom_header.html', 'custom_footer.html'] as $fileName) {
            $path = $dir . $fileName;
            if (is_file($path)) {
                @unlink($path);
            }
        }

        return redirect()->to(base_url('admin/layout'))->with('message', '기본 헤더 및 푸터 레이아웃으로 복원되었습니다.');
    }

    public function posts()
    {
        $boardConfigModel = new \App\Models\BoardConfigModel();

        $data = [
            'title'      => '게시판 관리',
            'activeMenu' => 'posts',
            'boards'     => $boardConfigModel->findAll(),
        ];

        return view('admin/board_list', $data);
    }

    // 게시판 생성 폼
    public function boardCreate()
    {
        $data = [
            'title'      => '새 게시판 생성',
            'activeMenu' => 'posts',
            'skins'      => \App\Libraries\SkinResolver::listAvailableSkins(),
        ];
        return view('admin/board_create', $data);
    }

    // 게시판 데이터 저장
    public function boardStore()
    {
        $model = new \App\Models\BoardConfigModel();

        $rules = [
            'code'  => 'required|alpha_dash|is_unique[board_configs.code]|min_length[2]',
            'title' => 'required|min_length[2]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $skin = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($this->request->getPost('skin') ?? 'default'));
        if ($skin === '') {
            $skin = 'default';
        }

        $data = [
            'code'        => $this->request->getPost('code'),
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'categories'  => $this->request->getPost('categories'),
            'skin'        => $skin,
            'is_active'   => $this->request->getPost('is_active') ?? 1,
        ];

        if ($model->save($data)) {
            return redirect()->to(base_url('admin/posts'))->with('message', '새 게시판이 생성되었습니다.');
        }

        return redirect()->back()->withInput();
    }

    // 특정 게시판의 게시글 목록 관리
    public function boardPosts($board_id = null)
    {
        if ($board_id === null) return redirect()->to(base_url('admin/posts'));

        $postModel = new \App\Models\PostModel();
        $boardModel = new \App\Models\BoardConfigModel();

        // 1. 해당 게시판 정보 가져오기
        $board = $boardModel->find($board_id);
        if (!$board) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // 2. 해당 board_id를 가진 게시글만 조회 (닉네임 조인 포함)
        $posts = $postModel->select('posts.*, users.nickname as writer_nickname')
            ->join('users', 'users.id = posts.user_id', 'left')
            ->where('posts.board_id', $board_id)
            ->orderBy('posts.id', 'DESC')
            ->findAll();

        $data = [
            'title'      => '[' . $board['title'] . '] 게시글 관리',
            'activeMenu' => 'posts',
            'board'      => $board,
            'posts'      => $posts,
            'model'      => $postModel
        ];

        return view('admin/board_posts', $data);
    }

    // 게시판 수정 폼
    public function boardEdit($id = null)
    {
        $model = new \App\Models\BoardConfigModel();
        $board = $model->find($id);

        if (!$board) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $ipBanModel = new \App\Models\BoardIpBanModel();

        $data = [
            'title'      => '게시판 설정 수정',
            'activeMenu' => 'posts',
            'board'      => $board,
            'skins'      => \App\Libraries\SkinResolver::listAvailableSkins(),
            'ipBans'     => $ipBanModel->getForBoard((int) $board['id']),
            'clientIp'   => $this->request->getIPAddress(),
        ];

        return view('admin/board_edit', $data);
    }

    // 게시판 업데이트 처리
    public function boardUpdate($id = null)
    {
        //dd($this->request->getPost());
        $model = new \App\Models\BoardConfigModel();

        $rules = [
            'title' => 'required|min_length[2]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $skin = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($this->request->getPost('skin') ?? 'default'));
        if ($skin === '') {
            $skin = 'default';
        }

        $updateData = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'categories'  => $this->request->getPost('categories'), // 카테고리 추가
            'skin'        => $skin,
            'is_active'   => $this->request->getPost('is_active') ?? 0,
        ];

        if ($model->update($id, $updateData)) {
            return redirect()->to(base_url('admin/posts'))->with('message', '게시판 설정이 변경되었습니다.');
        }

        return redirect()->back()->withInput();
    }

    // 게시판 삭제 처리
    public function boardDelete($id = null)
    {
        $model = new \App\Models\BoardConfigModel();

        // 실제 서비스에서는 해당 게시판에 글이 있으면 삭제를 막는 로직이 필요할 수 있습니다.
        if ($model->delete($id)) {
            $ipBanModel = new \App\Models\BoardIpBanModel();
            $ipBanModel->where('board_id', (int) $id)->delete();

            return redirect()->to(base_url('admin/posts'))->with('message', '게시판이 삭제되었습니다.');
        }

        return redirect()->back()->with('error', '삭제 중 오류가 발생했습니다.');
    }

    // 차단할 IP 등록 처리
    public function ipBanStore()
    {
        $boardId = (int) $this->request->getPost('board_id');
        $boardModel = new \App\Models\BoardConfigModel();

        if ($boardId <= 0 || !$boardModel->find($boardId)) {
            return redirect()->to(base_url('admin/posts'))->with('error', '게시판 정보를 찾을 수 없습니다.');
        }

        $rules = [
            'ip_address' => [
                'label' => 'IP 주소',
                'rules' => 'required|valid_ip|max_length[45]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('admin/boardEdit/' . $boardId))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $ip = trim((string) $this->request->getPost('ip_address'));
        $applyAll = (bool) $this->request->getPost('apply_all');
        $targetBoardId = $applyAll ? 0 : $boardId;

        $ipBanModel = new \App\Models\BoardIpBanModel();
        $exists = $ipBanModel->where('board_id', $targetBoardId)->where('ip_address', $ip)->first();

        if ($exists) {
            $message = $applyAll
                ? '이미 모든 게시판에 차단된 IP 주소입니다.'
                : '이미 이 게시판에 차단된 IP 주소입니다.';

            return redirect()->to(base_url('admin/boardEdit/' . $boardId))->with('error', $message);
        }

        if ($ipBanModel->insert(['board_id' => $targetBoardId, 'ip_address' => $ip])) {
            $message = $applyAll
                ? '모든 게시판에 적용할 IP 차단이 등록되었습니다.'
                : '해당 게시판에 IP 차단이 등록되었습니다.';

            return redirect()->to(base_url('admin/boardEdit/' . $boardId))->with('message', $message);
        }

        return redirect()->to(base_url('admin/boardEdit/' . $boardId))->with('error', 'IP 차단 등록 중 오류가 발생했습니다.');
    }

    // IP 차단 해제 처리
    public function ipBanDelete($id = null)
    {
        $returnBoardId = (int) $this->request->getPost('return_board_id');
        $ipBanModel = new \App\Models\BoardIpBanModel();

        $ban = $ipBanModel->find($id);
        if ($ban) {
            $ipBanModel->delete((int) $id);
            $message = 'IP 차단이 해제되었습니다.';
        } else {
            $message = null;
        }

        $redirectUrl = $returnBoardId > 0
            ? base_url('admin/boardEdit/' . $returnBoardId)
            : base_url('admin/posts');

        if ($message !== null) {
            return redirect()->to($redirectUrl)->with('message', $message);
        }

        return redirect()->to($redirectUrl)->with('error', '차단 정보를 찾을 수 없습니다.');
    }

    public function users()
    {
        $userModel = new \App\Models\UserModel();

        // 전체 회원 조회 (최신 가입순)
        $users = $userModel->orderBy('id', 'DESC')->findAll();

        $data = [
            'title'      => '회원 명단 관리',
            'activeMenu' => 'users',
            'users'      => $users,
            'model'      => $userModel // KST 변환 메서드 사용을 위해 모델 전달
        ];

        return view('admin/user_list', $data);
    }

    // 회원 수정 폼
    public function userEdit($id = null)
    {
        $model = new \App\Models\UserModel();
        $user = $model->find($id);

        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', '존재하지 않는 회원입니다.');
        }

        $data = [
            'title'      => '회원 정보 수정',
            'activeMenu' => 'users',
            'user'       => $user
        ];

        return view('admin/user_edit', $data);
    }

    // 회원 정보 업데이트
    public function userUpdate($id = null)
    {
        $model = new \App\Models\UserModel();

        // 비밀번호는 입력했을 때만 변경하도록 로직 구성
        $password = $this->request->getPost('password');

        $updateData = [
            'nickname' => $this->request->getPost('nickname'),
            'email'    => $this->request->getPost('email'),
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($model->update($id, $updateData)) {
            return redirect()->to(base_url('admin/users'))->with('message', '회원 정보가 성공적으로 수정되었습니다.');
        }

        return redirect()->back()->withInput()->with('error', '수정 중 오류가 발생했습니다.');
    }
}