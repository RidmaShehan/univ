<?php
/**
 * Main Layout
 * 
 * Main layout template for admin pages
 */
?>
<?php require __DIR__ . '/../../components/header.php'; ?>

<div class="flex h-screen bg-gray-50 overflow-hidden">
    <!-- Sidebar -->
    <?php require __DIR__ . '/../../components/sidebar.php'; ?>

    <!-- Main content wrapper -->
    <div class="flex-1 flex flex-col lg:ml-72 min-w-0">
        <!-- Navbar -->
        <?php require __DIR__ . '/../../components/navbar.php'; ?>

        <!-- Page content -->
        <main class="flex-1 p-4 lg:p-6 mt-16 overflow-y-auto bg-gray-50">
            <!-- Flash messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span><?= htmlspecialchars($_SESSION['success']) ?></span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span><?= htmlspecialchars($_SESSION['error']) ?></span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Page content -->
            <?= $content ?? '' ?>
        </main>

        <!-- Footer -->
        <?php require __DIR__ . '/../../components/footer.php'; ?>
    </div>
</div>

<!-- Modals -->
<?php require __DIR__ . '/../../components/modals.php'; ?>

<!-- Alpine.js for dropdowns -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Custom JS -->
<script src="<?= ASSETS_URL ?>/js/admin.js"></script>

</body>
</html>

