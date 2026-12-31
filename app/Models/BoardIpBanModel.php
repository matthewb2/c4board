<?php

namespace App\Models;

use CodeIgniter\Model;

class BoardIpBanModel extends Model
{
    protected $table         = 'board_ip_bans';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['board_id', 'ip_address'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';

    /**
     * 특정 IP가 차단되어 있는지 확인 (board_id = 0 은 전체 게시판 적용)
     */
    public function isBlocked(string $ip, ?int $boardId = null): bool
    {
        if ($ip === '') {
            return false;
        }

        $this->where('ip_address', $ip);
        if ($boardId !== null && $boardId > 0) {
            $this->whereIn('board_id', [0, $boardId]);
        } else {
            $this->where('board_id', 0);
        }

        return $this->countAllResults() > 0;
    }

    /**
     * 게시판 설정 화면에 표시할 차단 목록 (전체 적용 + 해당 게시판 적용)
     */
    public function getForBoard(int $boardId): array
    {
        return $this->groupStart()
            ->where('board_id', 0)
            ->orWhere('board_id', $boardId)
            ->groupEnd()
            ->orderBy('board_id', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
