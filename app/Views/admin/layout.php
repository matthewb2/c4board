<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="max-w-5xl space-y-6">
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= esc(session()->getFlashdata('message')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b bg-gray-50 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">헤더 / 푸터 레이아웃 설정</h3>
                <p class="text-sm text-gray-500 mt-1">텍스트를 직접 수정하거나 HTML/PHP/TXT 파일을 업로드하여 레이아웃을 변경할 수 있습니다.</p>
            </div>
            <form action="<?= base_url('admin/layout/reset') ?>" method="post" onsubmit="return confirm('커스텀 헤더/푸터를 삭제하고 기본 레이아웃으로 복원하시겠습니까?');">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    기본값으로 복원
                </button>
            </form>
        </div>

        <form action="<?= base_url('admin/layout/update') ?>" method="post" enctype="multipart/form-data" class="p-8 space-y-8">
            <?= csrf_field() ?>

            <section class="space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <label for="header_html" class="block text-sm font-semibold text-gray-700">헤더 HTML</label>
                        <p class="text-xs text-gray-400 mt-1">상단 네비게이션/헤더 영역에 출력됩니다.</p>
                    </div>
                    <div class="text-xs">
                        <?php if (!empty($headerMeta['is_custom'])): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                                <i class="bi bi-pencil-square"></i> 커스텀 적용 중
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 font-medium">
                                <i class="bi bi-file-earmark-code"></i> 기본 템플릿
                            </span>
                        <?php endif; ?>
                        <span class="text-gray-400 ml-2">소스: <?= esc($headerMeta['source'] ?? '') ?></span>
                    </div>
                </div>
                <textarea id="header_html" name="header_html" rows="14"
                          class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono text-sm leading-6"><?= esc($headerHtml ?? '') ?></textarea>
                <div>
                    <label for="header_file" class="block text-sm font-medium text-gray-700 mb-2">헤더 파일 업로드 (선택)</label>
                    <input id="header_file" name="header_file" type="file" accept=".html,.htm,.php,.txt"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">파일을 선택하면 텍스트 입력보다 우선 적용됩니다. 허용 확장자: html, htm, php, txt (최대 512KB)</p>
                </div>
            </section>

            <hr class="border-gray-200">

            <section class="space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <label for="footer_html" class="block text-sm font-semibold text-gray-700">푸터 HTML</label>
                        <p class="text-xs text-gray-400 mt-1">하단 푸터 영역에 출력됩니다.</p>
                    </div>
                    <div class="text-xs">
                        <?php if (!empty($footerMeta['is_custom'])): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                                <i class="bi bi-pencil-square"></i> 커스텀 적용 중
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 font-medium">
                                <i class="bi bi-file-earmark-code"></i> 기본 템플릿
                            </span>
                        <?php endif; ?>
                        <span class="text-gray-400 ml-2">소스: <?= esc($footerMeta['source'] ?? '') ?></span>
                    </div>
                </div>
                <textarea id="footer_html" name="footer_html" rows="12"
                          class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono text-sm leading-6"><?= esc($footerHtml ?? '') ?></textarea>
                <div>
                    <label for="footer_file" class="block text-sm font-medium text-gray-700 mb-2">푸터 파일 업로드 (선택)</label>
                    <input id="footer_file" name="footer_file" type="file" accept=".html,.htm,.php,.txt"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">파일을 선택하면 텍스트 입력보다 우선 적용됩니다. 허용 확장자: html, htm, php, txt (최대 512KB)</p>
                </div>
            </section>

            <hr class="border-gray-200">

            <section class="space-y-4">
                <div>
                    <label for="default_skin" class="block text-sm font-semibold text-gray-700">기본 스킨 설정</label>
                    <p class="text-xs text-gray-400 mt-1">게시판에 스킨이 지정되지 않았거나 스킨 파일이 없을 때 사용할 기본 스킨입니다. 게시판별 스킨은 게시판 설정에서 변경할 수 있습니다.</p>
                </div>
                <div class="max-w-md">
                    <select id="default_skin" name="default_skin"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all bg-white">
                        <?php foreach (($availableSkins ?? ['default']) as $skin): ?>
                            <?php $skinValue = (string) $skin; ?>
                            <option value="<?= esc($skinValue) ?>" <?= ($defaultSkin ?? 'default') === $skinValue ? 'selected' : '' ?>>
                                <?= esc($skinValue) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="text-xs text-gray-500 bg-gray-50 border rounded-lg p-4">
                    <div class="font-medium text-gray-700 mb-1"><i class="bi bi-info-circle mr-1"></i>사용 가능한 스킨</div>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (($availableSkins ?? ['default']) as $skin): ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-white border text-gray-600"><?= esc((string) $skin) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <p class="mt-2 text-gray-400">스킨 파일은 <code>app/Views/skins/{스킨명}/</code> 아래에 <code>list.php</code>, <code>view.php</code>, <code>create.php</code>, <code>edit.php</code>를 두면 됩니다.</p>
                </div>
            </section>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="<?= base_url('admin/posts') ?>" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">취소</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md transition font-medium">
                    <i class="bi bi-save"></i>
                    설정 저장
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
