<div class="space-y-6">

    <?php if (empty($boardRecentPosts)): ?>
        <div class="bg-white p-10 text-center text-gray-400 rounded-xl border border-gray-200">
            등록된 게시판이 없습니다.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($boardRecentPosts as $boardItem): ?>
                <section class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b bg-gray-50 flex items-center justify-between">
                        <div>
                            <a href="<?= base_url('list?id=' . urlencode($boardItem['code'] ?? '')) ?>" class="text-lg font-bold text-gray-800 hover:text-blue-600 transition-colors">
                                <?= esc($boardItem['title'] ?? '') ?>
                            </a>
                            <?php if (!empty($boardItem['description'])): ?>
                                <p class="text-xs text-gray-500 mt-1"><?= esc($boardItem['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('list?id=' . urlencode($boardItem['code'] ?? '')) ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center gap-1">
                            <span>더보기</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="p-5">
                        <?php if (!empty($boardItem['recent_posts'])): ?>
                            <ul class="space-y-3">
                                <?php foreach ($boardItem['recent_posts'] as $recent): ?>
                                    <li class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="<?= base_url('view/' . $recent['id']) ?>" class="text-gray-800 hover:text-blue-600 font-medium block truncate">
                                                <?= esc($recent['title'] ?? '') ?>
                                            </a>
                                            <div class="text-xs text-gray-400 mt-1 flex items-center gap-2">
                                                <span><?= esc($recent['writer_nickname'] ?? $recent['writer'] ?? '') ?></span>
                                                <?php if (!empty($recent['category'])): ?>
                                                    <span class="text-blue-500"><?= esc($recent['category']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <span class="text-xs text-gray-400 shrink-0"><?= !empty($recent['created_at']) ? date('m/d', strtotime($recent['created_at'])) : '' ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-sm text-gray-400 py-4 text-center">최근 게시물이 없습니다.</p>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
