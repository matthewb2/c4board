<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-slate-800 p-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center text-white text-2xl font-bold">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white"><?= esc($user['nickname'] ?? '') ?></h2>
                    <p class="text-slate-300 text-sm mt-1">@<?= esc($user['username'] ?? '') ?></p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <?php if (session()->getFlashdata('message')): ?>
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    <?= esc(session()->getFlashdata('message')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="bi bi-person-vcard text-blue-600"></i>
                    <span>회원 정보</span>
                </h3>
                <a href="<?= base_url('profile/edit') ?>" class="inline-flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-700 font-medium">
                    <i class="bi bi-pencil-square"></i>
                    <span>수정</span>
                </a>
            </div>

            <dl class="divide-y divide-gray-100 border border-gray-100 rounded-xl overflow-hidden">
                <div class="px-5 py-4 grid grid-cols-3 gap-4">
                    <dt class="text-sm font-medium text-gray-500">아이디</dt>
                    <dd class="text-sm text-gray-900 col-span-2"><?= esc($user['username'] ?? '') ?></dd>
                </div>
                <div class="px-5 py-4 grid grid-cols-3 gap-4">
                    <dt class="text-sm font-medium text-gray-500">닉네임</dt>
                    <dd class="text-sm text-gray-900 col-span-2"><?= esc($user['nickname'] ?? '') ?></dd>
                </div>
                <div class="px-5 py-4 grid grid-cols-3 gap-4">
                    <dt class="text-sm font-medium text-gray-500">이메일</dt>
                    <dd class="text-sm text-gray-900 col-span-2">
                        <?= !empty($user['email']) ? esc($user['email']) : '<span class="text-gray-400">등록된 이메일이 없습니다.</span>' ?>
                    </dd>
                </div>
                <div class="px-5 py-4 grid grid-cols-3 gap-4">
                    <dt class="text-sm font-medium text-gray-500">가입일</dt>
                    <dd class="text-sm text-gray-900 col-span-2">
                        <?= esc(isset($model) && !empty($user['created_at']) ? $model->convertToKST($user['created_at']) : ($user['created_at'] ?? '')) ?>
                    </dd>
                </div>
            </dl>

            <div class="mt-8 flex items-center justify-between">
                <a href="<?= base_url('list') ?>" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium transition-colors">
                    <i class="bi bi-arrow-left"></i>
                    <span>목록으로</span>
                </a>
                <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm font-medium">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>로그아웃</span>
                </a>
            </div>
        </div>
    </div>
</div>
