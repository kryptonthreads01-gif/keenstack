<?php
declare(strict_types=1);

/** @var \Core\Router $router */

// Public storefront
$router->get('/', 'HomeController@index');
$router->get('/products', 'ProductController@index');
$router->get('/product/{slug}', 'ProductController@show');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove', 'CartController@remove');
$router->get('/cart', 'CartController@view');
$router->post('/coupon/apply', 'CouponController@apply');
$router->get('/wishlist', 'WishlistController@view');
$router->post('/wishlist/add', 'WishlistController@add');
$router->post('/wishlist/remove', 'WishlistController@remove');

// Checkout + Paystack
$router->get('/checkout', 'CheckoutController@index');
$router->post('/checkout/initialize', 'CheckoutController@initialize');
$router->get('/checkout/callback', 'CheckoutController@callback');

// Orders
$router->get('/orders', 'OrderController@index');
$router->get('/orders/{reference}', 'OrderController@show');
$router->get('/track/{reference}', 'OrderController@track');

// Blog
$router->get('/blog', 'BlogController@index');
$router->get('/blog/{slug}', 'BlogController@show');
$router->post('/blog/{slug}/comment', 'BlogController@comment');

// Reviews
$router->post('/product/{slug}/review', 'ReviewController@store');

// Auth (basic placeholder)
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@doLogin');
$router->get('/logout', 'AuthController@logout');

// Admin routes (prefixed)
$router->get('/admin', 'Admin\\DashboardController@index');
$router->get('/admin/products', 'Admin\\ProductController@index');
$router->get('/admin/products/create', 'Admin\\ProductController@create');
$router->post('/admin/products', 'Admin\\ProductController@store');
$router->get('/admin/products/{id}/edit', 'Admin\\ProductController@edit');
$router->post('/admin/products/{id}', 'Admin\\ProductController@update');
$router->post('/admin/products/{id}/delete', 'Admin\\ProductController@destroy');

$router->get('/admin/categories', 'Admin\\CategoryController@index');
$router->post('/admin/categories', 'Admin\\CategoryController@store');

$router->get('/admin/orders', 'Admin\\OrderController@index');
$router->get('/admin/orders/{reference}', 'Admin\\OrderController@show');
$router->post('/admin/orders/{reference}/status', 'Admin\\OrderController@updateStatus');

$router->get('/admin/coupons', 'Admin\\CouponController@index');
$router->post('/admin/coupons', 'Admin\\CouponController@store');

$router->get('/admin/media', 'Admin\\MediaController@index');
$router->post('/admin/media/upload', 'Admin\\MediaController@upload');

$router->get('/admin/settings', 'Admin\\SettingController@index');
$router->post('/admin/settings', 'Admin\\SettingController@update');

$router->get('/admin/users', 'Admin\\UserController@index');
$router->post('/admin/users/{id}/role', 'Admin\\UserController@updateRole');

$router->get('/admin/reviews', 'Admin\\ReviewController@index');
$router->post('/admin/reviews/{id}/moderate', 'Admin\\ReviewController@moderate');

// Brands
$router->get('/admin/brands', 'Admin\\BrandController@index');
$router->post('/admin/brands', 'Admin\\BrandController@store');

// Shipping
$router->get('/admin/shipping', 'Admin\\ShippingController@index');
$router->post('/admin/shipping', 'Admin\\ShippingController@store');

// Admin earnings and notifications
$router->get('/admin/earnings', 'Admin\\EarningController@index');
$router->get('/admin/notifications', 'Admin\\NotificationController@index');

// Profile settings
$router->get('/profile', 'ProfileController@index');
$router->post('/profile', 'ProfileController@update');