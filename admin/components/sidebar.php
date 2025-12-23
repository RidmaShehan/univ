<?php
/**
 * Sidebar Component
 * 
 * Professional admin panel sidebar navigation
 */
$currentPath = $_SERVER['REQUEST_URI'] ?? '';
$currentPath = str_replace(BASE_URL, '', $currentPath);
$currentPath = trim($currentPath, '/');
if (empty($currentPath)) {
    $currentPath = 'dashboard';
}

$userFullName = $_SESSION['user_full_name'] ?? $_SESSION['user_username'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userAvatar = $_SESSION['user_avatar'] ?? null;
$userRole = $_SESSION['user_role'] ?? 'editor';
?>
<!-- Sidebar -->
<aside class="fixed left-0 top-0 z-40 h-screen w-72 transition-transform -translate-x-full lg:translate-x-0 shadow-2xl">
    <div class="h-full flex flex-col bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900">
        <!-- Logo Section -->
        <div class="px-6 py-6 border-b border-white/10">
            <a href="<?= BASE_URL ?>/dashboard" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white"><?= APP_NAME ?></h1>
                    <p class="text-xs text-gray-400">Admin Panel</p>
                </div>
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <!-- Dashboard -->
            <a href="<?= BASE_URL ?>/dashboard" 
               class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?= ($currentPath === 'dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3 <?= ($currentPath === 'dashboard') ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' ?> transition-colors">
                    <i class="fas fa-home text-base"></i>
                </div>
                <span class="flex-1">Dashboard</span>
                <?php if ($currentPath === 'dashboard'): ?>
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                <?php endif; ?>
            </a>

            <!-- Users (Admin only) -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="<?= BASE_URL ?>/users" 
               class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?= (strpos($currentPath, 'users') === 0) ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3 <?= (strpos($currentPath, 'users') === 0) ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' ?> transition-colors">
                    <i class="fas fa-users text-base"></i>
                </div>
                <span class="flex-1">Users</span>
                <?php if (strpos($currentPath, 'users') === 0): ?>
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <!-- Content -->
            <a href="<?= BASE_URL ?>/content" 
               class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?= (strpos($currentPath, 'content') === 0) ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3 <?= (strpos($currentPath, 'content') === 0) ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' ?> transition-colors">
                    <i class="fas fa-file-alt text-base"></i>
                </div>
                <span class="flex-1">Content</span>
                <?php if (strpos($currentPath, 'content') === 0): ?>
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                <?php endif; ?>
            </a>

            <!-- Frontend Content -->
            <a href="<?= BASE_URL ?>/frontend" 
               class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?= (strpos($currentPath, 'frontend') === 0) ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3 <?= (strpos($currentPath, 'frontend') === 0) ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' ?> transition-colors">
                    <i class="fas fa-globe text-base"></i>
                </div>
                <span class="flex-1">Frontend</span>
                <?php if (strpos($currentPath, 'frontend') === 0): ?>
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                <?php endif; ?>
            </a>

            <!-- Settings (Admin only) -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="<?= BASE_URL ?>/settings" 
               class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?= ($currentPath === 'settings') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3 <?= ($currentPath === 'settings') ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' ?> transition-colors">
                    <i class="fas fa-cog text-base"></i>
                </div>
                <span class="flex-1">Settings</span>
                <?php if ($currentPath === 'settings'): ?>
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                <?php endif; ?>
            </a>
            <?php endif; ?>
        </nav>

        <!-- User Profile Section -->
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center space-x-3 px-3 py-3 rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer group">
                <?php if ($userAvatar): ?>
                    <img class="w-10 h-10 rounded-full border-2 border-white/20 group-hover:border-white/40 transition-colors" 
                         src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($userAvatar) ?>" 
                         alt="User avatar">
                <?php else: ?>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center border-2 border-white/20 group-hover:border-white/40 transition-colors">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                <?php endif; ?>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($userFullName) ?></p>
                    <p class="text-xs text-gray-400 truncate"><?= htmlspecialchars($userEmail) ?></p>
                    <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded-md <?= $userRole === 'admin' ? 'bg-blue-500/20 text-blue-300' : 'bg-gray-500/20 text-gray-300' ?>">
                        <?= ucfirst($userRole) ?>
                    </span>
                </div>
            </div>

            <!-- Logout Button -->
            <a href="<?= BASE_URL ?>/logout" 
               class="mt-3 flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium text-gray-300 rounded-xl bg-red-500/10 hover:bg-red-500/20 hover:text-red-300 border border-red-500/20 hover:border-red-500/40 transition-all duration-200">
                <i class="fas fa-sign-out-alt mr-2"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</aside>
