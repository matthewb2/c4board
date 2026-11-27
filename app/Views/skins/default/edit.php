<div class="max-w-3xl mx-auto">
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800">게시글 수정</h2>
    </div>

    <form action="<?= base_url('update/' . $post['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-6 bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
        <?= csrf_field() ?>
        <?php if (session()->get('isLoggedIn')): ?>
            <div class="bg-blue-50 p-4 rounded-lg mb-6">
                <p class="text-sm text-blue-800">
                    작성자: <strong><?= session()->get('nickname') ?></strong> 님으로 게시글을 수정합니다
                </p>
            </div>
        <?php else: ?>

            <div>
                <label for="writer" class="block text-sm font-semibold text-gray-700 mb-2">작성자</label>
                <input type="text" name="writer" id="writer" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                    placeholder="이름을 입력하세요">
            </div>
        <?php endif; ?>
        <?php if (!empty($categories)): ?>
<div class="mb-6">
    <label class="block text-sm font-semibold text-gray-700 mb-2">카테고리</label>
    <select name="category" required 
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        <option value="">카테고리 선택</option>
        <?php foreach ($categories as $cat): ?>
            <?php $catValue = trim($cat); ?>
            <option value="<?= $catValue ?>" <?= ($post['category'] == $catValue) ? 'selected' : '' ?>>
                <?= $catValue ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
<?php endif; ?>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">제목</label>
            <input type="text" name="title" value="<?= esc($post['title']) ?>" required
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">내용</label>
            <textarea name="content" rows="10" required
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"><?= esc($post['content']) ?></textarea>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <label class="block text-sm font-semibold text-gray-700 mb-2">이미지 변경</label>

            <?php if ($post['image']): ?>
                <div class="mb-3 flex items-center space-x-3">
                    <img src="<?= base_url('uploads/' . $post['image']) ?>" class="w-20 h-20 object-cover rounded shadow">
                    <span class="text-xs text-gray-500">기존 파일: <?= $post['image'] ?></span>
                </div>
            <?php endif; ?>

            <input type="file" name="userfile" accept="image/*"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
        </div>

        <div class="flex items-center justify-end space-x-4 pt-4 border-t">
            <a href="<?= base_url('view/' . $post['id']) ?>" class="text-gray-500 hover:text-gray-700 font-medium">취소</a>
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition-all">
                수정 완료
            </button>
        </div>
    </form>
</div>