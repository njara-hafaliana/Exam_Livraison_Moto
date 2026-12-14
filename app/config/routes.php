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




