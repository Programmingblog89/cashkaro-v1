<?php
// routes/web.php

// Home
$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');

// Stores
$router->get('/stores', 'HomeController@stores');
$router->get('/store/{slug}', 'HomeController@storeDetail');

// Offers
$router->get('/offers', 'HomeController@offers');

// Categories
$router->get('/categories', 'HomeController@categories');
$router->get('/category/{slug}', 'HomeController@categoryDetail');

// Redirect
$router->get('/redirect', 'HomeController@handleRedirect');

// Authentication
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// User Dashboard
$router->get('/user/dashboard', 'UserController@dashboard');
$router->get('/user/transactions', 'UserController@transactions');
$router->get('/user/profile', 'UserController@profile');
$router->post('/user/profile', 'UserController@updateProfile');
$router->get('/user/withdrawal', 'UserController@withdrawal');
$router->post('/user/withdrawal', 'UserController@submitWithdrawal');
$router->get('/user/referral', 'UserController@referral');
$router->get('/user/click-history', 'UserController@clickHistory');

// Admin Authentication
$router->get('/admin/login', 'Admin\AuthController@showLogin');
$router->post('/admin/login', 'Admin\AuthController@login');
$router->get('/admin/logout', 'Admin\AuthController@logout');

// Admin Dashboard
$router->get('/admin/dashboard', 'Admin\DashboardController@index');
$router->get('/admin/users', 'Admin\DashboardController@users');
$router->get('/admin/stores', 'Admin\DashboardController@stores');
$router->get('/admin/offers', 'Admin\DashboardController@offers');
$router->get('/admin/categories', 'Admin\DashboardController@categories');
$router->get('/admin/transactions', 'Admin\DashboardController@transactions');
$router->get('/admin/withdrawals', 'Admin\DashboardController@withdrawals');
$router->get('/admin/settings', 'Admin\DashboardController@settings');

