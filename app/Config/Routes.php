<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/* ======================================================
   PUBLIC ROUTES (NO AUTH REQUIRED)
====================================================== */
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::index');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registration');
$routes->get('logout', 'Auth::logout');
$routes->get('api-test', 'ApiTest::index');

$routes->get('blocked', 'Home::unauthorized');
$routes->get('unauthorized', 'Home::unauthorized');

/* Static / Public Pages */
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');
$routes->get('menu', 'Menu::index');


/* ======================================================
   AUTHENTICATED USERS (ALL ROLES)
====================================================== */
$routes->group('', ['filter' => ['auth']], static function ($routes) {

    /* Dashboard (ALL LOGGED USERS) */
    $routes->get('dashboard', 'Home::index');

    /* Profile */
    $routes->get('profile', 'ProfileController::show');
    $routes->get('profile/edit', 'ProfileController::edit');
    $routes->post('profile/update', 'ProfileController::update');

    /* API TEST (ALL LOGGED USERS) */
    $routes->get('api-test', 'ApiTest::index');
});


/* ======================================================
   STUDENT ONLY ROUTES
====================================================== */
$routes->group('', ['filter' => ['auth', 'student']], static function ($routes) {

    $routes->get('student/dashboard', 'StudentController::dashboard');
});


/* ======================================================
   TEACHER + ADMIN ROUTES
====================================================== */
$routes->group('', ['filter' => ['auth', 'teacher']], static function ($routes) {

    /* Student Management */
    $routes->get('students', 'StudentInfo::index');
    $routes->post('student/store', 'StudentInfo::store');
    $routes->get('student/edit/(:num)', 'StudentInfo::edit/$1');
    $routes->post('student/update/(:num)', 'StudentInfo::update/$1');
    $routes->delete('student/delete/(:num)', 'StudentInfo::delete/$1');
    $routes->get('students/show/(:num)', 'StudentInfo::show/$1');
});


/* ======================================================
   ADMIN ONLY ROUTES
====================================================== */
$routes->group('admin', ['filter' => ['auth', 'admin']], static function ($routes) {

    /* Role Management */
    $routes->get('roles', 'Admin\RoleController::index');
    $routes->get('roles/create', 'Admin\RoleController::create');
    $routes->post('roles/store', 'Admin\RoleController::store');
    $routes->get('roles/edit/(:num)', 'Admin\RoleController::edit/$1');
    $routes->post('roles/update/(:num)', 'Admin\RoleController::update/$1');
    $routes->get('roles/delete/(:num)', 'Admin\RoleController::delete/$1');

    /* User Management */
    $routes->get('users', 'Admin\UserAdminController::index');
    $routes->post('users/assign-role/(:num)', 'Admin\UserAdminController::assignRole/$1');
});


/* ======================================================
   SETTINGS (KEEP AS IS - NO ROLE CHANGE)
====================================================== */
$routes->group('users', static function ($routes) {

    $routes->get('/', 'Settings::users');
    $routes->post('create-role', 'Settings::createRole');
    $routes->post('update-role', 'Settings::updateRole');
    $routes->delete('delete-role/(:num)', 'Settings::deleteRole/$1');

    $routes->get('role-access', 'Settings::roleAccess');
    $routes->post('create-user', 'Settings::createUser');
    $routes->post('update-user', 'Settings::updateUser');
    $routes->delete('delete-user/(:num)', 'Settings::deleteUser/$1');

    $routes->post('change-menu-permission', 'Settings::changeMenuPermission');
    $routes->post('change-menu-category-permission', 'Settings::changeMenuCategoryPermission');
    $routes->post('change-submenu-permission', 'Settings::changeSubMenuPermission');
});


$routes->group('menu-management', static function ($routes) {

    $routes->get('/', 'Settings::menuManagement');
    $routes->post('create-menu-category', 'Settings::createMenuCategory');
    $routes->post('create-menu', 'Settings::createMenu');
    $routes->post('create-submenu', 'Settings::createSubMenu');
});


/* ======================================================
   LEGACY / BLOCKED ROUTES
====================================================== */
$routes->get('student/users', 'Home::unauthorized');
$routes->get('student/menu-management', 'Home::unauthorized');