<?php
/**
 * Edit Frontend Page Sections
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit <?= ucfirst($page) ?> Page</h1>
            <p class="text-gray-600 mt-1">Manage all content sections for the <?= $page ?> page</p>
        </div>
        <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Edit Form -->
    <form method="POST" action="<?= BASE_URL ?>/frontend/edit/<?= $page ?>" enctype="multipart/form-data" class="space-y-6">
        <?= \App\Services\Security::csrfField() ?>

        <?php if ($page === 'home'): ?>
            <!-- Hero Section -->
            <div class="card">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-star mr-2 text-primary"></i> Hero Section
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="section_hero_title" class="form-label">Hero Title</label>
                        <textarea id="section_hero_title" name="section_hero_title" rows="2" class="form-input"><?= htmlspecialchars($sections['hero_title']['content'] ?? 'Learning Today,<br>Leading Tomorrow') ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Use &lt;br&gt; for line breaks</p>
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_hero_subtitle" class="form-label">Hero Subtitle</label>
                        <textarea id="section_hero_subtitle" name="section_hero_subtitle" rows="2" class="form-input"><?= htmlspecialchars($sections['hero_subtitle']['content'] ?? 'We are team of talented designers making websites with Bootstrap') ?></textarea>
                    </div>
                    <div>
                        <label for="section_hero_button_text" class="form-label">Button Text</label>
                        <input type="text" id="section_hero_button_text" name="section_hero_button_text" class="form-input" value="<?= htmlspecialchars($sections['hero_button_text']['content'] ?? 'Get Started') ?>">
                    </div>
                    <div>
                        <label for="section_hero_button_link" class="form-label">Button Link</label>
                        <input type="text" id="section_hero_button_link" name="section_hero_button_link" class="form-input" value="<?= htmlspecialchars($sections['hero_button_link']['content'] ?? 'courses.php') ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="image_hero_bg" class="form-label">Hero Background Image</label>
                        <input type="file" id="image_hero_bg" name="image_hero_bg" accept="image/*" class="form-input">
                        <?php if (isset($sections['hero_bg']) && $sections['hero_bg']['image']): ?>
                            <p class="text-sm text-gray-600 mt-2">Current: <?= htmlspecialchars($sections['hero_bg']['image']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- About Section -->
            <div class="card">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-primary"></i> About Section
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="section_about_title" class="form-label">About Title</label>
                        <input type="text" id="section_about_title" name="section_about_title" class="form-input" value="<?= htmlspecialchars($sections['about_title']['content'] ?? 'Voluptatem dignissimos provident quasi corporis') ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_about_subtitle" class="form-label">About Description</label>
                        <textarea id="section_about_subtitle" name="section_about_subtitle" rows="3" class="form-textarea"><?= htmlspecialchars($sections['about_subtitle']['content'] ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_about_points" class="form-label">About Points (one per line)</label>
                        <textarea id="section_about_points" name="section_about_points" rows="4" class="form-textarea"><?php
                            $points = $sections['about_points']['content'] ?? '';
                            if ($points) {
                                $pointsArray = json_decode($points, true) ?: [];
                                echo htmlspecialchars(implode("\n", $pointsArray));
                            } else {
                                echo "Ullamco laboris nisi ut aliquip ex ea commodo consequat.\nDuis aute irure dolor in reprehenderit in voluptate velit.\nUllamco laboris nisi ut aliquip ex ea commodo consequat.";
                            }
                        ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Each line will be a bullet point</p>
                    </div>
                    <div class="md:col-span-2">
                        <label for="image_about_image" class="form-label">About Image</label>
                        <input type="file" id="image_about_image" name="image_about_image" accept="image/*" class="form-input">
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'footer'): ?>
            <!-- Footer Content -->
            <div class="card">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-sitemap mr-2 text-primary"></i> Footer Content
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="section_description" class="form-label">Footer Description</label>
                        <textarea id="section_description" name="section_description" rows="2" class="form-textarea"><?= htmlspecialchars($sections['description']['content'] ?? 'Education Bootstrap Template') ?></textarea>
                    </div>
                    <div>
                        <label for="section_address" class="form-label">Address</label>
                        <textarea id="section_address" name="section_address" rows="2" class="form-textarea"><?= htmlspecialchars($sections['address']['content'] ?? 'A108 Adam Street, New York, NY 535022') ?></textarea>
                    </div>
                    <div>
                        <label for="section_phone" class="form-label">Phone</label>
                        <input type="text" id="section_phone" name="section_phone" class="form-input" value="<?= htmlspecialchars($sections['phone']['content'] ?? '+1 5589 55488 55') ?>">
                    </div>
                    <div>
                        <label for="section_email" class="form-label">Email</label>
                        <input type="email" id="section_email" name="section_email" class="form-input" value="<?= htmlspecialchars($sections['email']['content'] ?? 'info@example.com') ?>">
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'contact'): ?>
            <!-- Contact Page Content -->
            <div class="card">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-envelope mr-2 text-primary"></i> Contact Page Content
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="section_contact_title" class="form-label">Page Title</label>
                        <input type="text" id="section_contact_title" name="section_contact_title" class="form-input" value="<?= htmlspecialchars($sections['contact_title']['content'] ?? 'Contact') ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_contact_description" class="form-label">Description</label>
                        <textarea id="section_contact_description" name="section_contact_description" rows="2" class="form-textarea"><?= htmlspecialchars($sections['contact_description']['content'] ?? 'Get in touch with us') ?></textarea>
                    </div>
                    <div>
                        <label for="section_address" class="form-label">Address</label>
                        <textarea id="section_address" name="section_address" rows="2" class="form-textarea"><?= htmlspecialchars($sections['address']['content'] ?? 'A108 Adam Street, New York, NY 535022') ?></textarea>
                    </div>
                    <div>
                        <label for="section_phone" class="form-label">Phone</label>
                        <input type="text" id="section_phone" name="section_phone" class="form-input" value="<?= htmlspecialchars($sections['phone']['content'] ?? '+1 5589 55488 55') ?>">
                    </div>
                    <div>
                        <label for="section_email" class="form-label">Email</label>
                        <input type="email" id="section_email" name="section_email" class="form-input" value="<?= htmlspecialchars($sections['email']['content'] ?? 'info@example.com') ?>">
                    </div>
                    <div>
                        <label for="section_map_url" class="form-label">Google Maps Embed URL</label>
                        <input type="text" id="section_map_url" name="section_map_url" class="form-input" value="<?= htmlspecialchars($sections['map_url']['content'] ?? '') ?>">
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'about'): ?>
            <!-- About Page Content -->
            <div class="card">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-primary"></i> About Page Content
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="section_page_title" class="form-label">Page Title</label>
                        <input type="text" id="section_page_title" name="section_page_title" class="form-input" value="<?= htmlspecialchars($sections['page_title']['content'] ?? 'About Us') ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_page_description" class="form-label">Page Description</label>
                        <textarea id="section_page_description" name="section_page_description" rows="2" class="form-textarea"><?= htmlspecialchars($sections['page_description']['content'] ?? 'Learn more about us') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label for="section_content" class="form-label">About Content</label>
                        <textarea id="section_content" name="section_content" rows="6" class="form-textarea"><?= htmlspecialchars($sections['content']['content'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="<?= BASE_URL ?>/frontend" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

