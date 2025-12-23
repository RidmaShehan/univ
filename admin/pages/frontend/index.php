<?php
/**
 * Frontend Content Management Index
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Frontend Content Management</h1>
        <p class="text-gray-600 mt-1">Manage all frontend site content and sections</p>
    </div>

    <!-- Management Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Home Page -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/edit/home'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-home text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Home Page</h3>
                    <p class="text-sm text-gray-600">Edit hero, about, sections</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/edit/home" class="text-sm text-primary hover:underline">
                    Manage → 
                </a>
            </div>
        </div>

        <!-- About Page -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/edit/about'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-info-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">About Page</h3>
                    <p class="text-sm text-gray-600">Edit about content</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/edit/about" class="text-sm text-primary hover:underline">
                    Manage →
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/edit/footer'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sitemap text-purple-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Footer</h3>
                    <p class="text-sm text-gray-600">Edit footer content & links</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/edit/footer" class="text-sm text-primary hover:underline">
                    Manage →
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/statistics'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-bar text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Statistics</h3>
                    <p class="text-sm text-gray-600">Manage counts & numbers</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/statistics" class="text-sm text-primary hover:underline">
                    Manage →
                </a>
            </div>
        </div>

        <!-- Testimonials -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/testimonials'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-quote-left text-pink-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Testimonials</h3>
                    <p class="text-sm text-gray-600">Manage testimonials</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/testimonials" class="text-sm text-primary hover:underline">
                    Manage →
                </a>
            </div>
        </div>

        <!-- Contact Page -->
        <div class="card hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location='<?= BASE_URL ?>/frontend/edit/contact'">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Contact Page</h3>
                    <p class="text-sm text-gray-600">Edit contact information</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/frontend/edit/contact" class="text-sm text-primary hover:underline">
                    Manage →
                </a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

