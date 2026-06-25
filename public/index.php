<?php

/**
 * =====================================================
 * DEJAVU MILKSHAKE
 * FRONT CONTROLLER (MVC)
 * =====================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * =====================================================
 * LOAD CONFIG
 * =====================================================
 */
require_once dirname(__DIR__) . '/config/config.php';

/**
 * =====================================================
 * LOAD CORE
 * =====================================================
 */
require_once dirname(__DIR__) . '/app/core/Database.php';
require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';

/**
 * =====================================================
 * LOAD HELPER
 * =====================================================
 */
$helperFile = dirname(__DIR__) . '/app/helpers/auth.php';

if (file_exists($helperFile)) {
    require_once $helperFile;
}

/**
 * =====================================================
 * PARSE URL
 * =====================================================
 */
$url = [];

if (isset($_GET['url']) && !empty($_GET['url'])) {
    $url = explode(
        '/',
        filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)
    );
}

/**
 * =====================================================
 * CONTROLLER DEFAULT
 * =====================================================
 */
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'AuthController';

/**
 * =====================================================
 * FIX ROUTING (INI YANG PENTING)
 * =====================================================
 */
if ($controllerName === 'ProdukController') {
    $controllerName = 'ProductController';
}

/**
 * =====================================================
 * CONTROLLER FILE
 * =====================================================
 */
$controllerPath = dirname(__DIR__) . '/app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerPath)) {
    die("<h3>404 Controller Tidak Ditemukan</h3><p>$controllerName</p>");
}

require_once $controllerPath;

/**
 * =====================================================
 * CLASS CHECK
 * =====================================================
 */
if (!class_exists($controllerName)) {
    die("<h3>Class Controller Tidak Ditemukan</h3><p>$controllerName</p>");
}

$controller = new $controllerName();

/**
 * =====================================================
 * METHOD
 * =====================================================
 */
$method = $url[1] ?? 'index';

if (!method_exists($controller, $method)) {
    die("<h3>404 Method Tidak Ditemukan</h3><p>$method</p>");
}

/**
 * =====================================================
 * PARAMETERS
 * =====================================================
 */
$params = array_slice($url, 2);

/**
 * =====================================================
 * EXECUTE CONTROLLER
 * =====================================================
 */
try {
    call_user_func_array([$controller, $method], $params);
} catch (Throwable $e) {
    die("<h3>Application Error</h3><p>" . $e->getMessage() . "</p>");
}