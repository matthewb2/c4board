<?php if (session()->getFlashdata('message')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 flex items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill text-green-600"></i>
        <span><?= session()->getFlashdata('message') ?></span>
    </div>
<?php endif; ?>
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 py-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="bi bi-list-ul text-blue-600"></i>
                <span><?= esc($board['title'] ?? '게시글 목록') ?></span>
            </h2>
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('create' . (!empty($board['id']) ? '?board_id=' . $board['id'] : '')) ?>" class="inline-flex items-center gap-1.5 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm text-sm font-bold hover:bg-blue-700 transition">
                    <i class="bi bi-pencil-square"></i>
                    <span>글쓰기</span>
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($posts)): ?>
            <div class="bg-white p-10 text-center text-gray-400 rounded-xl border border-gray-200 flex flex-col items-center gap-2">
                <i class="bi bi-inbox text-3xl text-gray-300"></i>
                <span>등록된 게시글이 없습니다.</span>
            </div>
        <?php else: ?>
            <?php $totalPosts = count($posts); ?>

            <div class="space-y-3 md:hidden">
                <?php foreach ($posts as $i => $post): ?>
                    <?php $seq = $totalPosts - $i; ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 active:bg-gray-50 transition-colors">
                        <a href="<?= base_url('view/' . $post['id']) ?>" class="block p-4">
                            <div class="mb-2">
                                <?php if (!empty($post['category'])): ?>
                                    <span class="inline-block text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded mr-1.5 uppercase">
                                        <?= esc($post['category']) ?>
                                    </span>
                                <?php endif; ?>
                                <span class="text-[16px] font-semibold text-gray-900 leading-snug">
                                    <?= esc($post['title']) ?>
                                </span>
                            </div>
                            <div class="flex items-center text-[12px] text-gray-500 space-x-2">
                                <span class="inline-flex items-center gap-1 text-gray-700 font-medium">
                                    <i class="bi bi-person text-gray-400"></i>
                                    <?= esc($post['writer_nickname'] ?? $post['writer']) ?>
                                </span>
                                <span class="text-gray-300">·</span>
                                <span class="inline-flex items-center gap-1">
                                    <i class="bi bi-clock text-gray-400"></i>
                                    <?= date('m/d', strtotime($post['created_at'])) ?>
                                </span>
                                <span class="text-gray-300">·</span>
                                <span class="inline-flex items-center gap-1">
                                    <i class="bi bi-eye text-gray-400"></i>
                                    <?= number_format($post['views']) ?>
                                </span>
                                <span class="text-gray-300">·</span>
                                <span class="inline-flex items-center gap-1 text-blue-600">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    <?= (int) ($post['likes'] ?? 0) ?>
                                </span>
                                <span class="inline-flex items-center gap-1 text-rose-500">
                                    <i class="bi bi-hand-thumbs-down"></i>
                                    <?= (int) ($post['dislikes'] ?? 0) ?>
                                </span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-20 text-center">번호</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500">제목</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-32 text-center">
                                <span class="inline-flex items-center justify-center gap-1">
                                    <i class="bi bi-person"></i>
                                    <span>작성자</span>
                                </span>
                            </th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-24 text-center">
                                <span class="inline-flex items-center justify-center gap-1">
                                    <i class="bi bi-calendar3"></i>
                                    <span>날짜</span>
                                </span>
                            </th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-20 text-center">
                                <span class="inline-flex items-center justify-center gap-1">
                                    <i class="bi bi-eye"></i>
                                    <span>조회</span>
                                </span>
                            </th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-24 text-center">
                                <span class="inline-flex items-center justify-center gap-1">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    <span>추천</span>
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($posts as $i => $post): ?>
                            <?php $seq = $totalPosts - $i; ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-400 text-center"><?= $seq ?></td>
                                <td class="px-6 py-4">
                                    <a href="<?= base_url('view/' . $post['id']) ?>" class="text-gray-900 hover:text-blue-600 font-medium">
                                        <?php if (!empty($post['category'])): ?>
                                            <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-0.5 rounded-md mr-2">
                                                <?= esc($post['category']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?= esc($post['title']) ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 text-center"><?= esc($post['writer_nickname'] ?? $post['writer']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-400 text-center"><?= date('Y.m.d', strtotime($post['created_at'])) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-400 text-center"><?= number_format($post['views']) ?></td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <span class="inline-flex items-center gap-2 justify-center">
                                        <span class="text-blue-600 font-medium"><i class="bi bi-hand-thumbs-up"></i> <?= (int) ($post['likes'] ?? 0) ?></span>
                                        <span class="text-rose-500 font-medium"><i class="bi bi-hand-thumbs-down"></i> <?= (int) ($post['dislikes'] ?? 0) ?></span>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </div>
</div>