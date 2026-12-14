<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

Flight::route('GET /addTournee', [LiraisonController::class, 'addTournee']);
Flight::route('GET /show_form_tournee', [LivraisonController::class, 'showFormTournee']);
Flight::route('GET /show_form_panne', [LivraisonController::class, 'showFormPanne']);
Flight::route('GET /listeMotos', [LivraisonController::class, 'listeMotoLivreurParJour']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
    Flight::route('GET /etudiant/update/@id:[0-9]+',   [EtudiantController::class, 'form_update']);
    Flight::route('POST /etudiant/update',   [EtudiantController::class, 'update']);
    Flight::route('GET /etudiant/delete/@id:[0-9]+',   [EtudiantController::class, 'delete']);
    Flight::route('GET /etudiant/form',   [EtudiantController::class, 'form']);
    Flight::route('POST /etudiant/add',   [EtudiantController::class, 'add']);
}, [new AuthMiddleware()]);



