<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'C4 게시판' ?></title>
    <!-- Bootstrap Icons CDN (헤더 레이아웃에 이미 있다면 생략 가능) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700&display=swap');

        body {
            font-family: 'Noto Sans KR', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">

    <nav class="bg-slate-800 text-white shadow-lg">
        <div class="max-w-5xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="<?= base_url('list') ?>" class="inline-flex items-center gap-2 text-xl font-bold tracking-tighter">
                   
                        <span>C4<span class="text-blue-400">Board</span></span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <?php if (session()->get('username') === 'admin'): ?>
                            <a href="<?= base_url('admin/posts') ?>"
                                class="inline-flex items-center gap-1 text-xs bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-full font-bold transition-all shadow-sm">
                                <i class="bi bi-gear-fill"></i>
                                <span>관리자 모드</span>
                            </a>
                        <?php endif; ?>
                        <span class="inline-flex items-center gap-1 text-sm text-slate-400 py-1">
                            <i class="bi bi-person-check-fill text-slate-300"></i>
                            <span><b class="text-white"><?= session()->get('nickname') ?></b>님</span>
                        </span>
                        <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-1 text-xs bg-slate-700 px-3 py-1.5 rounded hover:bg-slate-600 transition-colors">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>로그아웃</span>
                        </a>

                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="inline-flex items-center gap-1 text-sm hover:text-blue-400 transition-colors">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>로그인</span>
                        </a>
                        <a href="<?= base_url('signup') ?>" class="inline-flex items-center gap-1 text-sm hover:text-blue-400 transition-colors">
                            <i class="bi bi-person-plus"></i>
                            <span>회원가입</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-10">