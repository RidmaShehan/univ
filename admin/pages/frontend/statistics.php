<?php
/**
 * Statistics Management
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Statistics</h1>
            <p class="text-gray-600 mt-1">Manage statistics displayed on the homepage</p>
        </div>
        <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Statistics Form -->
    <form method="POST" action="<?= BASE_URL ?>/frontend/statistics" class="space-y-6">
        <?= \App\Services\Security::csrfField() ?>

        <div class="card">
            <div class="space-y-6">
                <?php foreach ($statistics as $stat): ?>
                    <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">Label</label>
                                <input type="text" name="statistics[<?= $stat['id'] ?>][label]" 
                                       class="form-input" value="<?= htmlspecialchars($stat['label']) ?>" required>
                            </div>
                            <div>
                                <label class="form-label">Value</label>
                                <input type="number" name="statistics[<?= $stat['id'] ?>][value]" 
                                       class="form-input" value="<?= htmlspecialchars($stat['value']) ?>" required>
                            </div>
                            <div>
                                <label class="form-label">Icon (Font Awesome class)</label>
                                <input type="text" name="statistics[<?= $stat['id'] ?>][icon]" 
                                       class="form-input" value="<?= htmlspecialchars($stat['icon'] ?? '') ?>" 
                                       placeholder="fas fa-users">
                            </div>
                            <div>
                                <label class="form-label">Order</label>
                                <input type="number" name="statistics[<?= $stat['id'] ?>][order]" 
                                       class="form-input" value="<?= htmlspecialchars($stat['order']) ?>">
                            </div>
                            <div class="md:col-span-4 flex items-center">
                                <label class="flex items-center">
                                    <input type="checkbox" name="statistics[<?= $stat['id'] ?>][is_active]" 
                                           value="1" <?= $stat['is_active'] ? 'checked' : '' ?> 
                                           class="rounded border-gray-300 text-primary focus:ring-primary">
                                    <span class="ml-2 text-sm text-gray-700">Active</span>
                                </label>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Add New Statistic -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold mb-4">Add New Statistic</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="form-label">Label</label>
                            <input type="text" name="statistics[new][label]" class="form-input" placeholder="New Statistic">
                        </div>
                        <div>
                            <label class="form-label">Value</label>
                            <input type="number" name="statistics[new][value]" class="form-input" value="0">
                        </div>
                        <div>
                            <label class="form-label">Icon</label>
                            <input type="text" name="statistics[new][icon]" class="form-input" placeholder="fas fa-icon">
                        </div>
                        <div>
                            <label class="form-label">Order</label>
                            <input type="number" name="statistics[new][order]" class="form-input" value="0">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i> Save Statistics
            </button>
        </div>
    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

