<?php
/**
 * Main Application Entry Point
 * Aplikasi Absensi Santri - MVC Architecture
 */

// Load configuration files
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

// Load Core classes
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/BaseController.php';
require_once __DIR__ . '/app/core/Router.php';

// Load Models
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Attendance.php';

// Start the application
session_start();

// Initialize and run router
$router = new Router();
$router->route();
