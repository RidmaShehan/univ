<?php
/**
 * Dashboard Page
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600 mt-1">Welcome back, <?= htmlspecialchars($_SESSION['user_full_name'] ?? $_SESSION['user_username']) ?>!</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($stats['total_users']) ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-600">Active: <?= number_format($stats['active_users']) ?></span>
            </div>
        </div>

        <!-- Total Content -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Content</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($stats['total_content']) ?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-alt text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-600">Published: <?= number_format($stats['published_content']) ?></span>
            </div>
        </div>

        <!-- Draft Content -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Draft Content</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($stats['draft_content']) ?></p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-edit text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Recent Activities</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?= count($recent_activities) ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-history text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Content and Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Content -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Content</h3>
            </div>
            <div class="space-y-4">
                <?php if (empty($recent_content)): ?>
                    <p class="text-gray-500 text-sm">No content yet.</p>
                <?php else: ?>
                    <?php foreach ($recent_content as $item): ?>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($item['title']) ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <?= ucfirst($item['type']) ?> • 
                                    <span class="badge badge-<?= $item['status'] === 'published' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($item['status']) ?>
                                    </span>
                                </p>
                            </div>
                            <a href="<?= BASE_URL ?>/content/<?= $item['id'] ?>/edit" class="text-primary hover:text-primary-hover">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/content" class="text-sm text-primary hover:text-primary-hover">
                    View all content <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Activities</h3>
            </div>
            <div class="space-y-4">
                <?php if (empty($recent_activities)): ?>
                    <p class="text-gray-500 text-sm">No activities yet.</p>
                <?php else: ?>
                    <?php foreach ($recent_activities as $activity): ?>
                        <div class="flex items-start py-2 border-b border-gray-100 last:border-0">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-<?= $activity['action'] === 'login' ? 'sign-in-alt' : ($activity['action'] === 'logout' ? 'sign-out-alt' : 'edit') ?> text-gray-600 text-xs"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm text-gray-900">
                                    <span class="font-medium"><?= htmlspecialchars($activity['username'] ?? 'System') ?></span>
                                    <?= htmlspecialchars($activity['description'] ?? $activity['action']) ?>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <?= date('M d, Y H:i', strtotime($activity['created_at'])) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

