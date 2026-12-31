<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl space-y-6">
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm font-medium">
            <?= esc(session()->getFlashdata('message')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm font-medium">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p>&bull; <?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">게시판 설정 수정 (코드: <?= esc($board['code']) ?>)</h3>
            <a href="<?= base_url('admin/boardDelete/' . $board['id']) ?>"
               onclick="return confirm('정말 이 게시판을 삭제하시겠습니까? 해당 게시판의 설정이 영구 삭제됩니다.')"
               class="text-xs bg-rose-50 text-rose-600 px-3 py-1.5 rounded-lg hover:bg-rose-100 font-bold transition">
                게시판 삭제
            </a>
        </div>

        <form action="<?= base_url('admin/boardUpdate/' . $board['id']) ?>" method="post" class="p-8 space-y-6">
            <?= csrf_field() ?>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">게시판 이름</label>
                <input type="text" name="title" value="<?= esc($board['title']) ?>" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">게시판 설명</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all"><?= esc($board['description']) ?></textarea>
            </div>

            <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                <label class="block text-sm font-bold text-blue-800 mb-2">카테고리 설정</label>
                <input type="text" name="categories" value="<?= esc($board['categories']) ?>"
                       placeholder="예: 질문,답변,정보,공지"
                       class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                <p class="text-xs text-blue-600 mt-2 italic">
                    * 카테고리를 <strong>콤마(,)</strong>로 구분하여 입력하세요. 입력하지 않으면 카테고리를 사용하지 않습니다.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">스킨</label>
                <select name="skin" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all bg-white">
                    <?php $currentSkin = (string) ($board['skin'] ?? 'default'); ?>
                    <?php foreach (($skins ?? ['default']) as $skin): ?>
                        <?php $skinValue = (string) $skin; ?>
                        <option value="<?= esc($skinValue) ?>" <?= $currentSkin === $skinValue ? 'selected' : '' ?>><?= esc($skinValue) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-1">* 선택한 스킨의 <code>list/view/create/edit</code> 템플릿을 사용하며, 없으면 default로 폴백됩니다.</p>
            </div>

            <div class="flex items-center space-x-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" <?= $board['is_active'] ? 'checked' : '' ?>
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                <label for="is_active" class="text-sm font-medium text-gray-700 cursor-pointer">게시판 활성화 상태</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="<?= base_url('admin/posts') ?>" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">취소</a>
                <button type="submit" class="px-6 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 shadow-md transition font-bold">변경사항 저장</button>
            </div>
        </form>
    </div>

    <!-- IP 차단 설정 -->
    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <i class="bi bi-shield-lock text-rose-600"></i>
                <span>IP 차단 설정</span>
            </h3>
        </div>

        <form action="<?= base_url('admin/ipBanStore') ?>" method="post" class="p-8 space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="board_id" value="<?= (int) $board['id'] ?>">

            <div class="flex flex-wrap items-center justify-between gap-2 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm">
                <span class="text-gray-600">
                    현재 접속 중인 내 IP: <code class="font-bold text-gray-800"><?= esc($clientIp ?? '') ?></code>
                </span>
                <?php if (!empty($clientIp)): ?>
                    <button type="button" onclick="document.getElementById('ip_address_input').value='<?= esc($clientIp, 'js') ?>'"
                            class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline">
                        입력창에 넣기
                    </button>
                <?php endif; ?>
            </div>

            <div>
                <label for="ip_address_input" class="block text-sm font-semibold text-gray-700 mb-2">차단할 IP 주소</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="ip_address" id="ip_address_input" value="<?= esc(old('ip_address')) ?>"
                           placeholder="예: 192.168.0.100" required
                           class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-rose-500 outline-none transition-all">
                    <button type="submit" class="px-6 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 shadow-sm transition font-bold whitespace-nowrap">
                        차단하기
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">* IPv4 / IPv6 주소를 입력할 수 있습니다. 차단된 IP는 해당 범위의 게시판 이용(목록·보기·글쓰기·추천 등)이 제한됩니다.</p>
            </div>

            <div class="flex items-center space-x-3">
                <input type="checkbox" name="apply_all" id="apply_all" value="1" <?= old('apply_all') ? 'checked' : '' ?>
                       class="w-4 h-4 text-rose-600 border-gray-300 rounded focus:ring-rose-500 cursor-pointer">
                <label for="apply_all" class="text-sm font-medium text-gray-700 cursor-pointer">모든 게시판에 적용</label>
            </div>
            <p class="text-xs text-gray-400 -mt-3 pl-7">
                * 체크하면 모든 게시판과 메인 페이지에 적용되고, 체크하지 않으면 <strong><?= esc($board['title']) ?></strong> 게시판에만 적용됩니다. (관리자 페이지는 차단되지 않습니다.)
            </p>
        </form>

        <div class="border-t border-gray-100">
            <div class="px-8 py-4 bg-gray-50/60 border-b border-gray-100 flex justify-between items-center">
                <h4 class="text-sm font-bold text-gray-700">적용 중인 IP 차단 목록 (전체 적용 + 현재 게시판)</h4>
                <span class="text-xs text-gray-500"><?= count($ipBans ?? []) ?>건</span>
            </div>

            <?php if (!empty($ipBans)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 border-b text-xs text-gray-500 uppercase">
                            <tr>
                                <th class="px-8 py-3 font-bold">IP 주소</th>
                                <th class="px-4 py-3 font-bold">적용 범위</th>
                                <th class="px-4 py-3 font-bold">등록일</th>
                                <th class="px-8 py-3 font-bold text-right">관리</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($ipBans as $ban): ?>
                                <?php $isGlobal = (int) $ban['board_id'] === 0; ?>
                                <tr>
                                    <td class="px-8 py-3 font-mono font-semibold text-gray-800"><?= esc($ban['ip_address']) ?></td>
                                    <td class="px-4 py-3">
                                        <?php if ($isGlobal): ?>
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700">모든 게시판</span>
                                        <?php else: ?>
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-700">이 게시판만</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        <?= !empty($ban['created_at']) ? esc(date('Y-m-d H:i', strtotime((string) $ban['created_at']))) : '-' ?>
                                    </td>
                                    <td class="px-8 py-3 text-right">
                                        <form action="<?= base_url('admin/ipBanDelete/' . $ban['id']) ?>" method="post" class="inline-block"
                                              onsubmit="return confirm('이 IP의 차단을 해제하시겠습니까?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="return_board_id" value="<?= (int) $board['id'] ?>">
                                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                                차단 해제
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="px-8 py-8 text-center text-sm text-gray-400">현재 등록된 IP 차단이 없습니다.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
