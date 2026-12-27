<?php
$__customHeader = WRITEPATH . 'layout/custom_header.html';
if (is_file($__customHeader)) {
    echo file_get_contents($__customHeader);
    return;
}
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'C4 게시판' ?></title>
    <!-- 파비콘 연결 -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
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
                    <a href="<?= base_url('list') ?>" class="inline-flex items-center">
                        <!-- h-12 w-auto 클래스를 추가하여 헤더(h-16) 높이에 깔끔하게 맞춤 -->
                       <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
  <defs>
    <linearGradient id="c4-grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#FF512F" />
      <stop offset="100%" stop-color="#DD2476" />
    </linearGradient>
    <filter id="c4-shadow" x="-10%" y="-10%" width="120%" height="125%">
      <feDropShadow dx="0" dy="1" stdDeviation="1" flood-color="#000000" flood-opacity="0.08" />
    </filter>
  </defs>

  <rect width="36" height="36" rx="12" fill="url(#c4-grad)" filter="url(#c4-shadow)" />

  <text x="18" y="18" fill="#FFFFFF" font-family="ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &#39;Segoe UI&#39;, Roboto, sans-serif" font-size="14" font-weight="800" text-anchor="middle" dominant-baseline="central">C4</text>
</svg>
                            <defs>
                                <linearGradient id="c4-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#FF512F" />
                                    <stop offset="100%" stop-color="#DD2476" />
                                </linearGradient>
                            </defs>

                            <g transform="translate(4, 12)">
                                <rect x="0" y="0" width="56" height="56" rx="14" fill="url(#c4-grad)" />
                                <rect x="12" y="13" width="32" height="6" rx="3" fill="#FFFFFF" opacity="0.9" />
                                <path d="M 24 25 H 16 C 13.8 25 12 26.8 12 29 V 39 C 12 41.2 13.8 43 16 43 H 24" 
                                      fill="none" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" />
                                <path d="M 38 25 V 43 M 31 35 H 44 M 31 25 V 35" 
                                      fill="none" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" />
                            </g>

                            <g transform="translate(74, 51)">
                                <text font-family="'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" 
                                      font-size="34" font-weight="800" letter-spacing="-0.8">
                                    <tspan fill="#FF6B4A">c4board</tspan>
                                </text>
                            </g>
                        </svg>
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
                        <a href="<?= base_url('profile') ?>" class="inline-flex items-center gap-1 text-sm text-slate-400 py-1 hover:text-white transition-colors">
                            <i class="bi bi-person-check-fill text-slate-300"></i>
                            <span><b class="text-white"><?= session()->get('nickname') ?></b>님</span>
                        </a>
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