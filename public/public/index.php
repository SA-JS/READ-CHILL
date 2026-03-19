<?php

session_start();

//routeur principal de l'application
$controller = $_GET['controller'] ?? 'home';

//routeur simple basé sur le nom du contrôleur
switch ($controller) {
    case 'home':
        require_once __DIR__ . '/../controllers/homeController.php';
        break;

    case 'auth':
        require_once __DIR__ . '/../controllers/authController.php';
        break;

    case 'book':
        require_once __DIR__ . '/../controllers/bookController.php';
        break;

    case 'document':
        require_once __DIR__ . '/../controllers/documentController.php';
        break;

    case 'session':
        require_once __DIR__ . '/../controllers/sessionController.php';
        break;

    case 'session_attendance':
        require_once __DIR__ . '/../controllers/sessionAttendanceController.php';
        break;

    case 'user':
        require_once __DIR__ . '/../controllers/userController.php';
        break;

    case 'progress':
        require_once __DIR__ . '/../controllers/progressController.php';
        break;

    default:
        echo "Contrôleur introuvable";
        break;
}