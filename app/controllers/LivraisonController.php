<?php

namespace App\Controllers;

use App\Models\LivraisonModel;
use Flight;

class LivraisonController
{

    // public function index(): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     Flight::render('liste', ['etudiants' => $model->findAll()]);
    // }

    // // Flight transmet les paramètres d'URL sous forme de chaîne
    // public function show(string $id): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     $etudiant = $model->find((int) $id);
    //     if ($etudiant === null) {
    //         Flight::notFound();
    //         return;
    //     }
    //     Flight::render('fiche', ['e' => $etudiant]);
    // }

    // public function form(){
    //     Flight::render('form');
    // }

    // public function form_update(string $id): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     $etudiant = $model->find((int) $id);
    //     if ($etudiant === null) {
    //         Flight::notFound();
    //         return;
    //     }
    //     Flight::render('form', ['e' => $etudiant]);
    // }

    public function showFormTournee()
    {
        $model = new LivraisonModel(Flight::db());
        $motos = $model->getAllMotos();
        $livreurs = $model->getAllLivreurs();
        $trajets = $model->getAllTrajets();
        Flight::render('show_form_tournee', [
            'motos'    => $motos,
            'livreurs' => $livreurs,
            'trajets'  => $trajets,
        ]);


    }

    public function addTournee()
    {
        $model = new LivraisonModel(Flight::db());
        $data = Flight::request()->data;
        $idTrajet = $data->trajet;
        $idMoto = $data->moto;
        $idLivreur = $data->livreur;
        $dateDebut = $data->date_debut;
        $dateFin = $data->date_fin;
        $mRecette = $data->m_recette;
        $mCarburant = $data->m_carburant;
        $model->addTournee($idTrajet, $idLivreur, $idMoto, $dateDebut, $dateFin, $$mRecette, $mCarburant);
        Flight::redirect('/');
    }
    public function listeMotoLivreurParJour(){
        $model = new LivraisonModel(Flight::db());
        $listeMotos = $model->getMotoLivreurParJour();
    }
}
