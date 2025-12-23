<?php
/**
 * User Form Page (Create/Edit)
 */
$isEdit = isset($user) && $user !== null;
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit User' : 'Create User' ?></h1>
            <p class="text-gray-600 mt-1"><?= $isEdit ? 'Update user information' : 'Add a new user to the system' ?></p>
        </div>
        <a href="<?= BASE_URL ?>/users" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <!-- Form -->
    <div class="card">
        <form method="POST" action="<?= BASE_URL ?>/users<?= $isEdit ? '/' . $user['id'] : '' ?>" enctype="multipart/form-data">
            <?= \App\Services\Security::csrfField() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Username -->
                <div>
                    <label for="username" class="form-label">Username <span class="text-red-500">*</span></label>
                    <input type="text" id="username" name="username" required
                           value="<?= htmlspecialchars($user['username'] ?? '') ?>"
                           class="form-input">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                           class="form-input">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="form-label">
                        Password <?= $isEdit ? '' : '<span class="text-red-500">*</span>' ?>
                    </label>
                    <input type="password" id="password" name="password"
                           <?= $isEdit ? '' : 'required' ?>
                           class="form-input"
                           placeholder="<?= $isEdit ? 'Leave blank to keep current password' : '' ?>">
                    <?php if ($isEdit): ?>
                        <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password</p>
                    <?php endif; ?>
                </div>

                <!-- Full Name -->
                <div>
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" id="full_name" name="full_name"
                           value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                           class="form-input">
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="form-label">Role <span class="text-red-500">*</span></label>
                    <select id="role" name="role" required class="form-select">
                        <option value="editor" <?= ($user['role'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor</option>
                        <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="form-label">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required class="form-select">
                        <option value="active" <?= ($user['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($user['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <!-- Avatar -->
                <div class="md:col-span-2">
                    <label for="avatar" class="form-label">Avatar</label>
                    <div class="flex items-center gap-4">
                        <?php if ($isEdit && $user['avatar']): ?>
                            <img id="avatarPreview" src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($user['avatar']) ?>" 
                                 alt="Avatar" class="w-20 h-20 rounded-full object-cover">
                        <?php else: ?>
                            <img id="avatarPreview" src="" alt="Avatar" class="w-20 h-20 rounded-full object-cover hidden">
                        <?php endif; ?>
                        <div class="flex-1">
                            <input type="file" id="avatar" name="avatar" accept="image/*"
                                   onchange="previewImage(this, 'avatarPreview')"
                                   class="form-input">
                            <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF, WebP (Max 5MB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 mt-6 pt-6 border-t border-gray-200">
                <a href="<?= BASE_URL ?>/users" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> <?= $isEdit ? 'Update' : 'Create' ?> User
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

