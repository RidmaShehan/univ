<?php
/**
 * Header Component
 * 
 * Admin panel header with meta tags and CSS includes
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= htmlspecialchars($title ?? 'Admin Panel') ?> - <?= APP_NAME ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/favicon.png">
    
    <!-- Tailwind CSS via Play CDN (Primary) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#3056D3',
                            dark: '#1e40af',
                            light: '#4f7df5',
                            hover: '#2563eb',
                        },
                        sidebar: {
                            bg: '#1e293b',
                            hover: '#334155',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Fallback: Tailwind CSS via alternative CDN -->
    <script>
        // Fallback if Play CDN fails
        if (typeof tailwind === 'undefined') {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/tailwindcss@^3/dist/tailwind.min.css';
            document.head.appendChild(link);
        }
    </script>
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- TailAdmin CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/admin.css?v=<?= time() ?>">
    <!-- Tailwind Fix CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/tailwind-fix.css?v=<?= time() ?>">
    
    <!-- Additional head content -->
    <?php if (isset($additional_head)): ?>
        <?= $additional_head ?>
    <?php endif; ?>
</head>
<body class="bg-gray-50">

