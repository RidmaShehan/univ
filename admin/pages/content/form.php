<?php
/**
 * Content Form Page (Create/Edit)
 */
$isEdit = isset($content) && $content !== null;
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Content' : 'Create Content' ?></h1>
            <p class="text-gray-600 mt-1"><?= $isEdit ? 'Update content information' : 'Add new content to the website' ?></p>
        </div>
        <a href="<?= BASE_URL ?>/content" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Content
        </a>
    </div>

    <!-- Form -->
    <div class="card">
        <form method="POST" action="<?= BASE_URL ?>/content<?= $isEdit ? '/' . $content['id'] : '' ?>" enctype="multipart/form-data">
            <?= \App\Services\Security::csrfField() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="form-label">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" required
                           value="<?= htmlspecialchars($content['title'] ?? '') ?>"
                           class="form-input">
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug"
                           value="<?= htmlspecialchars($content['slug'] ?? '') ?>"
                           class="form-input"
                           placeholder="Auto-generated from title if left empty">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to auto-generate from title</p>
                </div>

                <!-- Type and Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="form-label">Type <span class="text-red-500">*</span></label>
                        <select id="type" name="type" required class="form-select">
                            <option value="page" <?= ($content['type'] ?? 'page') === 'page' ? 'selected' : '' ?>>Page</option>
                            <option value="post" <?= ($content['type'] ?? '') === 'post' ? 'selected' : '' ?>>Post</option>
                            <option value="course" <?= ($content['type'] ?? '') === 'course' ? 'selected' : '' ?>>Course</option>
                            <option value="event" <?= ($content['type'] ?? '') === 'event' ? 'selected' : '' ?>>Event</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="form-label">Status <span class="text-red-500">*</span></label>
                        <select id="status" name="status" required class="form-select">
                            <option value="draft" <?= ($content['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($content['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= ($content['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                </div>

                <!-- Featured Image -->
                <div>
                    <label for="featured_image" class="form-label">Featured Image</label>
                    <div class="flex items-center gap-4">
                        <?php if ($isEdit && $content['featured_image']): ?>
                            <img id="imagePreview" src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($content['featured_image']) ?>" 
                                 alt="Featured" class="w-32 h-32 object-cover rounded">
                        <?php else: ?>
                            <img id="imagePreview" src="" alt="Featured" class="w-32 h-32 object-cover rounded hidden">
                        <?php endif; ?>
                        <div class="flex-1">
                            <input type="file" id="featured_image" name="featured_image" accept="image/*"
                                   onchange="previewImage(this, 'imagePreview')"
                                   class="form-input">
                            <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF, WebP (Max 5MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Excerpt -->
                <div>
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="form-textarea"><?= htmlspecialchars($content['excerpt'] ?? '') ?></textarea>
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" rows="15" class="form-textarea"><?= htmlspecialchars($content['content'] ?? '') ?></textarea>
                </div>

                <!-- SEO -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold mb-4">SEO Settings</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title"
                                   value="<?= htmlspecialchars($content['meta_title'] ?? '') ?>"
                                   class="form-input">
                        </div>
                        <div>
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" rows="3" class="form-textarea"><?= htmlspecialchars($content['meta_description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 mt-6 pt-6 border-t border-gray-200">
                <a href="<?= BASE_URL ?>/content" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> <?= $isEdit ? 'Update' : 'Create' ?> Content
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

