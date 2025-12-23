<?php
/**
 * Testimonials Management
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Testimonials</h1>
            <p class="text-gray-600 mt-1">Manage testimonials displayed on the about page</p>
        </div>
        <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Testimonials Form -->
    <form method="POST" action="<?= BASE_URL ?>/frontend/testimonials" enctype="multipart/form-data" class="space-y-6">
        <?= \App\Services\Security::csrfField() ?>

        <div class="space-y-6">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="card">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Name</label>
                            <input type="text" name="testimonials[<?= $testimonial['id'] ?>][name]" 
                                   class="form-input" value="<?= htmlspecialchars($testimonial['name']) ?>" required>
                        </div>
                        <div>
                            <label class="form-label">Position</label>
                            <input type="text" name="testimonials[<?= $testimonial['id'] ?>][position]" 
                                   class="form-input" value="<?= htmlspecialchars($testimonial['position'] ?? '') ?>">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Testimonial Content</label>
                            <textarea name="testimonials[<?= $testimonial['id'] ?>][content]" 
                                      rows="3" class="form-textarea" required><?= htmlspecialchars($testimonial['content']) ?></textarea>
                        </div>
                        <div>
                            <label class="form-label">Avatar</label>
                            <input type="file" name="testimonials[<?= $testimonial['id'] ?>][avatar]" 
                                   accept="image/*" class="form-input">
                            <?php if ($testimonial['avatar']): ?>
                                <p class="text-sm text-gray-600 mt-2">Current: <?= htmlspecialchars($testimonial['avatar']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Rating (1-5)</label>
                            <input type="number" name="testimonials[<?= $testimonial['id'] ?>][rating]" 
                                   class="form-input" value="<?= htmlspecialchars($testimonial['rating'] ?? 5) ?>" 
                                   min="1" max="5">
                        </div>
                        <div>
                            <label class="form-label">Order</label>
                            <input type="number" name="testimonials[<?= $testimonial['id'] ?>][order]" 
                                   class="form-input" value="<?= htmlspecialchars($testimonial['order'] ?? 0) ?>">
                        </div>
                        <div class="md:col-span-2 flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="testimonials[<?= $testimonial['id'] ?>][is_active]" 
                                       value="1" <?= $testimonial['is_active'] ? 'checked' : '' ?> 
                                       class="rounded border-gray-300 text-primary focus:ring-primary">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                            <a href="<?= BASE_URL ?>/frontend/testimonials/<?= $testimonial['id'] ?>/delete" 
                               class="text-red-600 hover:text-red-800 text-sm" 
                               onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Add New Testimonial -->
            <div class="card border-2 border-dashed border-gray-300">
                <h3 class="text-lg font-semibold mb-4">Add New Testimonial</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" name="testimonials[new][name]" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Position</label>
                        <input type="text" name="testimonials[new][position]" class="form-input">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Testimonial Content</label>
                        <textarea name="testimonials[new][content]" rows="3" class="form-textarea"></textarea>
                    </div>
                    <div>
                        <label class="form-label">Avatar</label>
                        <input type="file" name="testimonials[new][avatar]" accept="image/*" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Rating</label>
                        <input type="number" name="testimonials[new][rating]" class="form-input" value="5" min="1" max="5">
                    </div>
                    <div>
                        <label class="form-label">Order</label>
                        <input type="number" name="testimonials[new][order]" class="form-input" value="0">
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i> Save Testimonials
            </button>
        </div>
    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

