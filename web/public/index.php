<?php
// Dev server only: let PHP serve real files (css, js, images) directly
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isApiRequest = $requestPath === '/api' || strpos($requestPath, '/api/') === 0;
if (!$isApiRequest && session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../core/helpers.php';
require __DIR__ . '/../core/Router.php';
require __DIR__ . '/../core/Controller.php';
require __DIR__ . '/../core/Model.php';
require __DIR__ . '/../core/Auth.php';

$router = new Router();

$router->get('/login',  'AuthController@login');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->get('/',          'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');

// ---- Monitoring ----
$router->get('/monitoring', 'MonitoringController@index');

// ---- Entry/Exit Logs (read-only) ----
$router->get('/logs', 'LogController@index');

// ---- Parking Records (read-only) ----
$router->get('/records', 'RecordController@index');

// ---- Reports (read-only) ----
$router->get('/reports', 'ReportController@index');

// ---- Notifications (read-only) ----
$router->get('/notifications', 'NotificationController@index');

// ---- Devices ----
$router->get('/devices',              'DeviceController@index');
$router->get('/devices/create',       'DeviceController@create');
$router->post('/devices/store',       'DeviceController@store');
$router->get('/devices/edit/{id}',    'DeviceController@edit');
$router->post('/devices/update/{id}', 'DeviceController@update');
$router->post('/devices/delete/{id}', 'DeviceController@delete');

// ---- Vehicles ----
$router->get('/vehicles',               'VehicleController@index');
$router->get('/vehicles/create',        'VehicleController@create');
$router->post('/vehicles/store',        'VehicleController@store');
$router->get('/vehicles/edit/{id}',     'VehicleController@edit');
$router->post('/vehicles/update/{id}',  'VehicleController@update');
$router->post('/vehicles/delete/{id}',  'VehicleController@delete');

// ---- RFID Cards ----
$router->get('/rfid-cards',              'RfidCardController@index');
$router->get('/rfid-cards/create',       'RfidCardController@create');
$router->post('/rfid-cards/store',       'RfidCardController@store');
$router->get('/rfid-cards/edit/{id}',    'RfidCardController@edit');
$router->post('/rfid-cards/update/{id}', 'RfidCardController@update');
$router->post('/rfid-cards/delete/{id}', 'RfidCardController@delete');

// ---- Parking Slots ----
$router->get('/slots',              'SlotController@index');
$router->get('/slots/create',       'SlotController@create');
$router->post('/slots/store',       'SlotController@store');
$router->get('/slots/edit/{id}',    'SlotController@edit');
$router->post('/slots/update/{id}', 'SlotController@update');
$router->post('/slots/delete/{id}', 'SlotController@delete');

// ---- Users ----
$router->get('/users',              'UserController@index');
$router->get('/users/create',       'UserController@create');
$router->post('/users/store',       'UserController@store');
$router->get('/users/edit/{id}',    'UserController@edit');
$router->post('/users/update/{id}', 'UserController@update');
$router->post('/users/delete/{id}', 'UserController@delete');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);