<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table      = 'posts';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = true; // 삭제 시 데이터 유지

    protected $allowedFields = ['board_id', 'user_id', 'categories', 'title', 'content', 'writer', 'image', 'views', 'likes', 'dislikes'];

    // 자동 타임스탬프 설정
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * 뷰(View)에서 한국 시간으로 변환하여 출력하기 위한 헬퍼 메서드
     */
    // 이 메서드가 파일에 있는지 꼭 확인하세요!
    public function convertToKST(string $utcTime): string
    {
        if (empty($utcTime)) return '';

        $date = new \DateTime($utcTime, new \DateTimeZone('UTC'));
        $date->setTimezone(new \DateTimeZone('Asia/Seoul'));
        return $date->format('Y-m-d H:i:s');
    }
    public function getPostsWithNickname($boardId = null)
    {
        $builder = $this->select('posts.*, users.nickname as writer_nickname')
            ->join('users', 'users.id = posts.user_id', 'left');

        if ($boardId !== null) {
            $builder->where('posts.board_id', $boardId);
        }

        return $builder->orderBy('posts.id', 'DESC')->findAll();
    }

    public function getRecentPosts(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));

        return $this->select('posts.id, posts.board_id, posts.title, posts.created_at, posts.category, board_configs.code as board_code, board_configs.title as board_title')
            ->join('board_configs', 'board_configs.id = posts.board_id', 'left')
            ->where('posts.deleted_at', null)
            ->orderBy('posts.id', 'DESC')
            ->findAll($limit);
    }

    public function getRecentPostsByBoard(int $limitPerBoard = 5, bool $activeOnly = true): array
    {
        $limitPerBoard = max(1, min(20, $limitPerBoard));

        $boardModel = new \App\Models\BoardConfigModel();
        $boardQuery = $boardModel->orderBy('id', 'ASC');
        if ($activeOnly) {
            $boardQuery->where('is_active', 1);
        }
        $boards = $boardQuery->findAll();

        $result = [];
        foreach ($boards as $board) {
            $posts = $this->select('posts.id, posts.board_id, posts.title, posts.created_at, posts.category, posts.writer, users.nickname as writer_nickname')
                ->join('users', 'users.id = posts.user_id', 'left')
                ->where('posts.board_id', $board['id'])
                ->where('posts.deleted_at', null)
                ->orderBy('posts.id', 'DESC')
                ->findAll($limitPerBoard);

            $board['recent_posts'] = $posts;
            $result[] = $board;
        }

        return $result;
    }
}
