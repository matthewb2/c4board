<?php if (session()->getFlashdata('message')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <?= session()->getFlashdata('message') ?>
    </div>
<?php endif; ?>
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 py-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-800">게시글 목록</h2>
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('create') ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm text-sm font-bold hover:bg-blue-700 transition">
                    글쓰기
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($posts)): ?>
            <div class="bg-white p-10 text-center text-gray-400 rounded-xl border border-gray-200">
                등록된 게시글이 없습니다.
            </div>
        <?php else: ?>

            <div class="space-y-3 md:hidden">
                <?php foreach ($posts as $post): ?>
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
                                <span class="text-gray-700 font-medium"><?= esc($post['writer_nickname'] ?? $post['writer']) ?></span>
                                <span class="text-gray-300">·</span>
                                <span><?= date('m/d', strtotime($post['created_at'])) ?></span>
                                <span class="text-gray-300">·</span>
                                <span>조회 <?= number_format($post['views']) ?></span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-16 text-center">ID</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500">제목</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-32 text-center">작성자</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-24 text-center">날짜</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-500 w-20 text-center">조회</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($posts as $post): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-400 text-center"><?= $post['id'] ?></td>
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
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </div>
</div>