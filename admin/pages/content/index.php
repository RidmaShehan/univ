<?php
/**
 * Content List Page
 */
ob_start();
?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Content</h1>
            <p class="text-gray-600 mt-1">Manage website content</p>
        </div>
        <a href="<?= BASE_URL ?>/content/create" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Add Content
        </a>
    </div>

    <!-- Filters -->
    <div class="card">
        <form method="GET" action="<?= BASE_URL ?>/content" class="flex items-center gap-4 flex-wrap">
            <div>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="page" <?= ($type ?? '') === 'page' ? 'selected' : '' ?>>Page</option>
                    <option value="post" <?= ($type ?? '') === 'post' ? 'selected' : '' ?>>Post</option>
                    <option value="course" <?= ($type ?? '') === 'course' ? 'selected' : '' ?>>Course</option>
                    <option value="event" <?= ($type ?? '') === 'event' ? 'selected' : '' ?>>Event</option>
                </select>
            </div>
            <div>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="archived" <?= ($status ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            <?php if (!empty($type) || !empty($status)): ?>
                <a href="<?= BASE_URL ?>/content" class="btn btn-secondary">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Content Table -->
    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($content)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500">No content found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($content as $item): ?>
                            <tr>
                                <td><?= $item['id'] ?></td>
                                <td>
                                    <?php if ($item['featured_image']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($item['featured_image']) ?>" 
                                             alt="Featured" class="w-16 h-16 object-cover rounded">
                                    <?php else: ?>
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="font-medium"><?= htmlspecialchars($item['title']) ?></div>
                                    <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($item['slug']) ?></div>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?= ucfirst($item['type']) ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $item['status'] === 'published' ? 'success' : ($item['status'] === 'draft' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($item['status']) ?>
                                    </span>
                                </td>
                                <td class="text-sm text-gray-500">
                                    <?= date('M d, Y', strtotime($item['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <a href="<?= BASE_URL ?>/content/<?= $item['id'] ?>/edit" 
                                           class="text-primary hover:text-primary-hover" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="confirmDelete('<?= BASE_URL ?>/content/<?= $item['id'] ?>/delete')" 
                                                class="text-red-600 hover:text-red-800" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?= $pagination['current_page'] - 1 ?><?= !empty($type) ? '&type=' . urlencode($type) : '' ?><?= !empty($status) ? '&status=' . urlencode($status) : '' ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <?php if ($i == $pagination['current_page']): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?><?= !empty($type) ? '&type=' . urlencode($type) : '' ?><?= !empty($status) ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?= $pagination['current_page'] + 1 ?><?= !empty($type) ? '&type=' . urlencode($type) : '' ?><?= !empty($status) ? '&status=' . urlencode($status) : '' ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

