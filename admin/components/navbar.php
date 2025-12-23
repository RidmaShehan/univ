<?php
/**
 * Navbar Component
 * 
 * Top navigation bar with user menu
 */
$userFullName = $_SESSION['user_full_name'] ?? $_SESSION['user_username'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userAvatar = $_SESSION['user_avatar'] ?? null;
$userRole = $_SESSION['user_role'] ?? 'editor';
?>
<!-- Navbar -->
<nav class="fixed top-0 right-0 z-50 w-full bg-white border-b border-gray-200 lg:left-72 shadow-sm backdrop-blur-sm bg-white/95">
    <div class="px-4 py-3 lg:px-6 lg:pl-4">
        <div class="flex items-center justify-between">
            <!-- Mobile menu button -->
            <button type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100" id="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Right side -->
            <div class="flex items-center space-x-4">
                <!-- Notifications -->
                <button type="button" class="p-2 text-gray-500 rounded-lg hover:bg-gray-100 relative">
                    <i class="fas fa-bell"></i>
                    <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500"></span>
                </button>

                <!-- User menu -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-3 text-sm focus:outline-none">
                        <?php if ($userAvatar): ?>
                            <img class="w-8 h-8 rounded-full" src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($userAvatar) ?>" alt="User avatar">
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                        <?php endif; ?>
                        <div class="text-left hidden md:block">
                            <div class="font-medium text-gray-900"><?= htmlspecialchars($userFullName) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($userEmail) ?></div>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <!-- Dropdown menu -->
                    <div x-show="open" @click.away="open = false" x-cloak
                         class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                        <a href="<?= BASE_URL ?>/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <a href="<?= BASE_URL ?>/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

