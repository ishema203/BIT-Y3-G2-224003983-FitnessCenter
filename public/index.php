<?php
require __DIR__ . '/../app/bootstrap.php';

$routes = [
    'GET auth/login'          => ['AuthController', 'loginForm'],
    'POST auth/login'         => ['AuthController', 'login'],
    'GET auth/register'       => ['AuthController', 'registerForm'],
    'POST auth/register'      => ['AuthController', 'register'],
    'POST auth/logout'        => ['AuthController', 'logout'],
    'GET dashboard'           => ['DashboardController', 'index'],
    'GET members'             => ['MemberController', 'index'],
    'GET members/form'        => ['MemberController', 'form'],
    'POST members/save'       => ['MemberController', 'save'],
    'POST members/delete'     => ['MemberController', 'delete'],
    'GET trainers'            => ['TrainerController', 'index'],
    'GET trainers/form'       => ['TrainerController', 'form'],
    'POST trainers/save'      => ['TrainerController', 'save'],
    'POST trainers/delete'    => ['TrainerController', 'delete'],
    'GET subscriptions'       => ['SubscriptionController', 'index'],
    'GET subscriptions/form'  => ['SubscriptionController', 'form'],
    'POST subscriptions/save' => ['SubscriptionController', 'save'],
    'POST subscriptions/delete' => ['SubscriptionController', 'delete'],
    'GET attendance'          => ['AttendanceController', 'index'],
    'GET attendance/form'     => ['AttendanceController', 'form'],
    'POST attendance/save'    => ['AttendanceController', 'save'],
    'POST attendance/delete'  => ['AttendanceController', 'delete'],
    'GET users'               => ['UserController', 'index'],
    'POST users/role'         => ['UserController', 'role'],
    'POST users/delete'       => ['UserController', 'delete'],
    'GET api/members'         => ['ApiController', 'members'],
];

$r = trim($_GET['r'] ?? '', '/') ?: (current_user() ? 'dashboard' : 'auth/login');
$key = $_SERVER['REQUEST_METHOD'] . ' ' . $r;
if (!isset($routes[$key])) not_found();
[$class, $method] = $routes[$key];
try {
    $class::$method();
} catch (PDOException $ex) {
    http_response_code(500);
    error_log($ex->getMessage());
    exit('Database error. Check app/config.php and that schema.sql was imported.');
}
