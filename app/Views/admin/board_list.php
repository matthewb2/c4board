<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-600 flex items-center gap-1.5">
        <i class="bi bi-layout-text-window-reverse text-blue-600"></i>
        <span>현재 생성된 게시판 목록입니다.</span>
    </p>
    <a href="<?= base_url('admin/boardCreate') ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm transition flex items-center gap-1.5">
        <i class="bi bi-plus-lg"></i>
        <span>새 게시판 생성</span>
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden border">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-hash"></i> ID
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-card-heading"></i> 게시판 이름
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-code-slash"></i> 코드
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-activity"></i> 상태
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-sliders"></i> 관리
                    </span>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm text-gray-700">
            <?php if (empty($boards)): ?>
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-400">
                        <div class="inline-flex flex-col items-center gap-2">
                            <i class="bi bi-inbox text-2xl"></i>
                            <span>등록된 게시판이 없습니다.</span>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($boards as $board): ?>
                    <tr class="hover:bg-blue-50/50 transition">
                        <td class="p-4 font-mono text-gray-500"><?= esc($board['id']) ?></td>
                        <td class="p-4">
                            <div class="font-bold text-gray-900 flex items-center gap-1.5">
                                <i class="bi bi-folder2-open text-blue-500"></i>
                                <span><?= esc($board['title']) ?></span>
                            </div>
                            <?php if (!empty($board['description'])): ?>
                                <div class="text-xs text-gray-400 mt-0.5 pl-5"><?= esc($board['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-mono">
                                <i class="bi bi-tag"></i> <?= esc($board['code']) ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <?php if ($board['is_active']): ?>
                                <span class="inline-flex items-center gap-1 text-green-600 bg-green-50 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <i class="bi bi-check-circle-fill"></i> Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full text-xs">
                                    <i class="bi bi-dash-circle"></i> Disabled
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-center space-x-3">
                            <a href="<?= base_url('admin/boardPosts/' . $board['id']) ?>" class="text-blue-600 hover:underline font-medium inline-flex items-center gap-1">
                                <i class="bi bi-file-earmark-text"></i> 게시글 보기
                            </a>
                            <a href="<?= base_url('admin/boardEdit/' . $board['id']) ?>" class="text-gray-600 hover:text-blue-600 font-bold inline-flex items-center gap-1">
                                <i class="bi bi-gear"></i> 설정
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>