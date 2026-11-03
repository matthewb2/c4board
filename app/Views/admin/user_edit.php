<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl bg-white shadow rounded-xl overflow-hidden border">
    <div class="p-6 border-b bg-gray-50">
        <h3 class="text-lg font-bold text-gray-800">회원 세부 정보 수정</h3>
    </div>
    
    <form action="<?= base_url('admin/userUpdate/' . $user['id']) ?>" method="post" class="p-8 space-y-6">
        <?= csrf_field() ?>

        <div>
            <label class="block text-sm font-semibold text-gray-400 mb-2">아이디 (변경 불가)</label>
            <input type="text" value="<?= esc($user['username']) ?>" readonly
                   class="w-full px-4 py-2 bg-gray-50 border rounded-lg text-gray-500 outline-none cursor-not-allowed font-mono">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">닉네임</label>
            <input type="text" name="nickname" value="<?= esc($user['nickname']) ?>" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">이메일 주소</label>
            <input type="email" name="email" value="<?= esc($user['email']) ?>" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        </div>

        <div class="bg-amber-50 p-4 rounded-lg border border-amber-100">
            <label class="block text-sm font-semibold text-amber-800 mb-2">비밀번호 변경 (필요 시에만 입력)</label>
            <input type="password" name="password" placeholder="새 비밀번호 입력 시 변경됨"
                   class="w-full px-4 py-2 border border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition-all">
            <p class="text-xs text-amber-600 mt-2 italic">* 값을 비워두면 기존 비밀번호가 유지됩니다.</p>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="<?= base_url('admin/users') ?>" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">취소</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md transition font-bold">회원정보 업데이트</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>