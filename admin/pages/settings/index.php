<?php
/**
 * Settings Page
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
        <p class="text-gray-600 mt-1">Manage system settings</p>
    </div>

    <!-- Settings Form -->
    <div class="card">
        <form method="POST" action="<?= BASE_URL ?>/settings">
            <?= \App\Services\Security::csrfField() ?>

            <div class="space-y-6">
                <!-- General Settings -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">General Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" id="site_name" name="site_name"
                                   value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>"
                                   class="form-input">
                        </div>

                        <div>
                            <label for="site_email" class="form-label">Site Email</label>
                            <input type="email" id="site_email" name="site_email"
                                   value="<?= htmlspecialchars($settings['site_email'] ?? '') ?>"
                                   class="form-input">
                        </div>

                        <div class="md:col-span-2">
                            <label for="site_description" class="form-label">Site Description</label>
                            <textarea id="site_description" name="site_description" rows="3" class="form-textarea"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label for="items_per_page" class="form-label">Items Per Page</label>
                            <input type="number" id="items_per_page" name="items_per_page" min="5" max="100"
                                   value="<?= htmlspecialchars($settings['items_per_page'] ?? '10') ?>"
                                   class="form-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 mt-6 pt-6 border-t border-gray-200">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

