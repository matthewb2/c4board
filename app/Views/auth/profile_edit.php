<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-slate-800 p-6">
            <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                <i class="bi bi-pencil-square"></i>
                <span>회원정보 수정</span>
            </h2>
            <p class="text-slate-300 text-sm mt-1">내 계정 정보를 수정합니다.</p>
        </div>

        <form action="<?= base_url('profile/update') ?>" method="post" class="p-8 space-y-6">
            <?= csrf_field() ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <p>• <?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <div>
                <label class="block text-sm font-semibold text-gray-500 mb-2">아이디 (변경 불가)</label>
                <input type="text" value="<?= esc($user['username'] ?? '') ?>" readonly
                       class="w-full px-4 py-2 bg-gray-50 border rounded-lg text-gray-500 outline-none cursor-not-allowed font-mono">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">닉네임</label>
                <input type="text" name="nickname" value="<?= old('nickname', $user['nickname'] ?? '') ?>" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">이메일</label>
                <input type="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="bg-amber-50 p-5 rounded-lg border border-amber-100 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-amber-800 mb-2">새 비밀번호 (필요 시에만 입력)</label>
                    <input type="password" name="password" placeholder="새 비밀번호 입력 시 변경됩니다"
                           class="w-full px-4 py-2 border border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-amber-800 mb-2">새 비밀번호 확인</label>
                    <input type="password" name="password_confirm" placeholder="새 비밀번호 다시 입력"
                           class="w-full px-4 py-2 border border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                </div>
                <p class="text-xs text-amber-600 italic">* 비밀번호를 비워두면 기존 비밀번호가 유지됩니다.</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="<?= base_url('profile') ?>" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">취소</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md transition font-bold">
                    <i class="bi bi-check-lg"></i>
                    <span>저장</span>
                </button>
            </div>
        </form>
    </div>
</div>
