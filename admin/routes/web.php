<?php
/**
 * Web Routes
 * 
 * Define all application routes
 */

use App\Core\Router;

$router = new Router(BASE_URL);

// Authentication Routes
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@processLogin');
$router->get('/logout', 'AuthController@logout');

// Dashboard Route
$router->get('/dashboard', 'DashboardController@index');
$router->get('/', 'DashboardController@index'); // Redirect root to dashboard

// User Routes (Admin only)
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users', 'UserController@store');
$router->get('/users/{id}/edit', 'UserController@edit');
$router->post('/users/{id}', 'UserController@update');
$router->post('/users/{id}/delete', 'UserController@delete');
$router->get('/users/{id}/delete', 'UserController@delete'); // Also allow GET for delete

// Content Routes
$router->get('/content', 'ContentController@index');
$router->get('/content/create', 'ContentController@create');
$router->post('/content', 'ContentController@store');
$router->get('/content/{id}/edit', 'ContentController@edit');
$router->post('/content/{id}', 'ContentController@update');
$router->post('/content/{id}/delete', 'ContentController@delete');
$router->get('/content/{id}/delete', 'ContentController@delete'); // Also allow GET for delete

// Settings Routes (Admin only)
$router->get('/settings', 'SettingsController@index');
$router->post('/settings', 'SettingsController@update');

// Frontend Content Routes
$router->get('/frontend', 'FrontendController@index');
$router->get('/frontend/edit/{page}', 'FrontendController@editPage');
$router->post('/frontend/edit/{page}', 'FrontendController@updatePage');
$router->get('/frontend/statistics', 'FrontendController@statistics');
$router->post('/frontend/statistics', 'FrontendController@saveStatistics');
$router->get('/frontend/testimonials', 'FrontendController@testimonials');
$router->post('/frontend/testimonials', 'FrontendController@saveTestimonials');
$router->post('/frontend/testimonials/{id}/delete', 'FrontendController@deleteTestimonial');

// Profile Route (placeholder - can be implemented later)
$router->get('/profile', function() {
    header("Location: " . BASE_URL . "/dashboard");
    exit;
});

return $router;

