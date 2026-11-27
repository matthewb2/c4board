<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <nav class="flex items-center text-sm text-gray-500 mb-2">
            <a href="<?= base_url('admin/posts') ?>" class="hover:text-blue-600 inline-flex items-center gap-1">
                <i class="bi bi-layout-text-window-reverse"></i>
                <span>게시판 관리</span>
            </a>
            <i class="bi bi-chevron-right mx-2 text-xs text-gray-400"></i>
            <span class="text-gray-800 font-semibold inline-flex items-center gap-1">
                <i class="bi bi-folder2-open text-blue-500"></i>
                <span><?= esc($board['title']) ?></span>
            </span>
        </nav>
        <p class="text-gray-600 text-sm flex items-center gap-1.5">
            <i class="bi bi-chat-left-text text-blue-600"></i>
            <span>이 게시판에 등록된 모든 게시글을 관리합니다.</span>
        </p>
    </div>
    <a href="<?= base_url('admin/posts') ?>" class="text-sm bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg transition inline-flex items-center gap-1.5">
        <i class="bi bi-arrow-left"></i>
        <span>뒤로 가기</span>
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden border">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase w-16">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-hash"></i> ID
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-file-earmark-text"></i> 제목
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center w-32">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-person"></i> 작성자
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center w-40">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-clock"></i> 작성일
                    </span>
                </th>
                <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center w-24">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-sliders"></i> 관리
                    </span>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            <?php if (empty($posts)): ?>
                <tr>
                    <td colspan="5" class="p-10 text-center text-gray-400">
                        <div class="inline-flex flex-col items-center gap-2">
                            <i class="bi bi-file-earmark-x text-2xl"></i>
                            <span class="italic">등록된 게시글이 없습니다.</span>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-mono text-gray-500"><?= esc($post['id']) ?></td>
                    <td class="p-4 font-medium">
                        <a href="<?= base_url('view/' . $post['id']) ?>" target="_blank" class="hover:text-blue-600 inline-flex items-center gap-1.5 group">
                            <span><?= esc($post['title']) ?></span>
                            <i class="bi bi-box-arrow-up-right text-xs text-gray-400 group-hover:text-blue-600"></i>
                        </a>
                    </td>
                    <td class="p-4 text-center">
                        <span class="inline-flex items-center gap-1 text-gray-700">
                            <i class="bi bi-person-circle text-gray-400"></i>
                            <span><?= esc($post['writer_nickname'] ?? '미확인') ?></span>
                        </span>
                    </td>
                    <td class="p-4 text-center text-gray-400 font-mono text-xs"><?= esc($model->convertToKST($post['created_at'])) ?></td>
                    <td class="p-4 text-center">
                        <a href="<?= base_url('delete/' . $post['id']) ?>"
                           onclick="return confirm('정말 삭제하시겠습니까?')"
                           class="text-rose-500 hover:text-rose-700 font-bold inline-flex items-center gap-1">
                            <i class="bi bi-trash"></i>
                            <span>삭제</span>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>