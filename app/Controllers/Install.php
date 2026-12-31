<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Install extends Controller
{
    public function index()
    {
        // 이미 설치되었다면 접근 금지 (writable/.installed 파일 존재 여부로 판단)
        if (file_exists(WRITEPATH . '.installed')) {
            return "시스템이 이미 설치되어 있습니다. 다시 설치하려면 writable/.installed 파일을 삭제하세요.";
        }
        return view('install/index');
    }

    public function setup()
    {
        $dbData = [
            'DSN'      => '',
            'hostname' => $this->request->getPost('hostname'),
            'username' => $this->request->getPost('db_user'),
            'password' => $this->request->getPost('db_pass'),
            'database' => $this->request->getPost('db_name'),
            'DBDriver' => 'MySQLi', // 반드시 이 대소문자(MySQLi)여야 합니다.
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8mb4',
            'DBCollat' => 'utf8mb4_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => 3306,
        ];



        // 1. DB 연결 테스트
        try {
            $db = \Config\Database::connect($dbData, false);
            $db->connect();
        } catch (\Exception $e) {
            // 단순 리다이렉트 대신 에러 내용을 직접 확인
            die("상세 에러 내용: " . $e->getMessage());
            //return redirect()->back()->with('error', 'DB 연결 실패: ' . $e->getMessage());
        }

        // 2. .env 파일 생성 (설정 자동화)
        $envContent = <<<EOD
database.default.hostname = {$dbData['hostname']}
database.default.database = {$dbData['database']}
database.default.username = {$dbData['username']}
database.default.password = {$dbData['password']}
database.default.DBDriver = MySQLi
app.baseURL = 'http://{$_SERVER['HTTP_HOST']}/c4bbs/'
EOD;
        file_put_contents(ROOTPATH . '.env', $envContent);

        // 3. 테이블 생성 SQL 실행
        $this->createTables($db);

        // 4. 관리자 계정 생성
        $adminPass = password_hash($this->request->getPost('admin_pass'), PASSWORD_DEFAULT);
        $db->table('users')->insert([
            'username' => 'admin',
            'password' => $adminPass,
            'nickname' => '관리자',
            'email'    => $this->request->getPost('admin_email'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // 5. 설치 완료 표시 파일 생성
        file_put_contents(WRITEPATH . '.installed', date('Y-m-d H:i:s'));

        return "설치가 완료되었습니다! 이제 <a href='" . base_url('list') . "'>홈페이지</a>로 이동하세요.";
    }

    private function createTables($db)
    {
        // users 테이블
        $db->query("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            nickname VARCHAR(50),
            email VARCHAR(100),
            created_at DATETIME
        )");

        // board_configs 테이블
        $db->query("CREATE TABLE IF NOT EXISTS board_configs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) NOT NULL UNIQUE,
            title VARCHAR(50) NOT NULL,
            description TEXT,
            categories VARCHAR(255),
            skin VARCHAR(50) NOT NULL DEFAULT 'default',
            is_active TINYINT(1) DEFAULT 1,
            created_at DATETIME,
            updated_at DATETIME
        )");

        // posts 테이블
        $db->query("CREATE TABLE IF NOT EXISTS posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            board_id INT,
            category VARCHAR(50),
            user_id INT,
            writer VARCHAR(50),
            title VARCHAR(255),
            content TEXT,
            image VARCHAR(255),
            views INT DEFAULT 0,
            likes INT UNSIGNED DEFAULT 0,
            dislikes INT UNSIGNED DEFAULT 0,
            created_at DATETIME,
            updated_at DATETIME
        )");

        // post_votes 테이블
        $db->query("CREATE TABLE IF NOT EXISTS post_votes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            post_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NULL,
            voter_key VARCHAR(64) NOT NULL,
            vote_type VARCHAR(10) NOT NULL,
            created_at DATETIME NULL,
            UNIQUE KEY post_voter_unique (post_id, voter_key),
            KEY idx_post_id (post_id)
        )");

        // board_ip_bans 테이블 (board_id = 0 이면 모든 게시판에 적용)
        $db->query("CREATE TABLE IF NOT EXISTS board_ip_bans (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            board_id INT UNSIGNED NOT NULL DEFAULT 0,
            ip_address VARCHAR(45) NOT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            UNIQUE KEY board_ip_unique (board_id, ip_address),
            KEY idx_ip_address (ip_address)
        )");
    }
}
