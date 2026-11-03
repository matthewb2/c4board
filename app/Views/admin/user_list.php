<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <p class="text-gray-600">가입된 전체 회원 목록입니다. 사용자 권한 및 계정 상태를 관리할 수 있습니다.</p>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden border">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase w-16">ID</th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">아이디</th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">닉네임</th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">이메일</th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center">가입일 (KST)</th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center w-32">관리</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm text-gray-700">
            <?php foreach ($users as $user): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 text-gray-500"><?= $user['id'] ?></td>
                    <td class="p-4 font-bold text-gray-900"><?= esc($user['username']) ?></td>
                    <td class="p-4"><?= esc($user['nickname']) ?></td>
                    <td class="p-4 text-gray-500"><?= esc($user['email'] ?: '-') ?></td>
                    <td class="p-4 text-center text-gray-400">
                        <?= $model->convertToKST($user['created_at']) ?>
                    </td>
                    <td class="p-4 text-center space-x-2">
                        <a href="<?= base_url('admin/userEdit/' . $user['id']) ?>"
                            class="text-blue-600 hover:text-blue-800 font-bold hover:underline">수정</a>
                        <button class="text-rose-500 hover:underline" onclick="alert('준비 중인 기능입니다.')">차단</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>