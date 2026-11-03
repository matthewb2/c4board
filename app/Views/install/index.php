<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>C4Board 시스템 설치</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">C4BBS 설치 마법사</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-4 text-sm"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="/c4bbs/setup" method="post" class="space-y-4">
            <div class="space-y-2">
                <p class="font-bold border-b pb-1 text-gray-700">Database 설정</p>
                <input type="text" name="hostname" placeholder="DB 호스트 (예: localhost)" value="localhost" class="w-full p-2 border rounded" required>
                <input type="text" name="db_name" placeholder="데이터베이스 명" class="w-full p-2 border rounded" required>
                <input type="text" name="db_user" placeholder="DB 사용자명" class="w-full p-2 border rounded" required>
                <input type="password" name="db_pass" placeholder="DB 비밀번호" class="w-full p-2 border rounded">
            </div>

            <div class="space-y-2 pt-4">
                <p class="font-bold border-b pb-1 text-gray-700">Admin 계정 설정</p>
                <input type="text" value="admin" class="w-full p-2 border rounded bg-gray-50 text-gray-400" readonly>
                <input type="email" name="admin_email" placeholder="관리자 이메일" class="w-full p-2 border rounded" required>
                <input type="password" name="admin_pass" placeholder="관리자 비밀번호" class="w-full p-2 border rounded" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg font-bold mt-4 hover:bg-blue-700 transition">설정 완료 및 시스템 초기화</button>
        </form>
    </div>
</body>

</html>