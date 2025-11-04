<?php
// File: index.php
// Ini adalah router utama (Single Point of Entry)

// Memulai session untuk autentikasi
session_start();

// Memanggil file koneksi database
require_once 'config/database.php';

// Memanggil semua file Model
require_once 'models/User.php';
require_once 'models/Prodi.php';
require_once 'models/Mahasiswa.php';

// Menentukan controller dan action default
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'HomeController';
$actionName = isset($_GET['action']) ? $_GET['action'] : 'index';

// Memeriksa apakah file controller ada
$controllerFile = 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // Membuat instance controller
    // Kita melempar koneksi $db ke constructor controller
    $controller = new $controllerName($db);

    // Memeriksa apakah method (action) ada di controller
    if (method_exists($controller, $actionName)) {
        // Memanggil action
        $controller->$actionName();
    } else {
        // Action tidak ditemukan
        echo "Error: Action '$actionName' not found.";
    }
} else {
    // Controller tidak ditemukan
    echo "Error: Controller '$controllerName' not found.";
}
?>