<?php

/**
 * Front Controller — point d'entrée unique de l'application
 *
 * Toutes les requêtes passent ici. Le paramètre GET "action"
 * détermine quelle méthode du contrôleur est appelée.
 *
 * Utilisation :
 *   php -S localhost:8000        (serveur intégré PHP)
 *   puis ouvrir http://localhost:8000
 */

declare(strict_types=1);

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/controllers/BoissonController.php';

// ------------------------------------------------------------------ Routing

/** Actions accessibles uniquement via POST */
const POST_ONLY = ['store', 'update', 'delete'];

/** Toutes les actions valides */
const ALLOWED_ACTIONS = ['index', 'create', 'store', 'edit', 'update', 'delete'];

$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

// Sécurité : on n'accepte que les actions connues
if (!in_array($action, ALLOWED_ACTIONS, true)) {
    $action = 'index';
}

// Les actions POST-only ne peuvent pas être appelées via GET
if (in_array($action, POST_ONLY, true) && $method !== 'POST') {
    header('Location: index.php?action=index');
    exit;
}

// ------------------------------------------------------------------ Dispatch

$controller = new BoissonController();
$controller->$action();
