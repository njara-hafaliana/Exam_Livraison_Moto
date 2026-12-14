<?php

namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class LivraisonModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function getAllLivreurs()
    {
        return $this->db->query('SELECT * FROM LIVREUR')->fetchAll();
    }

    public function getAllMotos()
    {
        return $this->db->query('SELECT * FROM MOTO')->fetchAll();
    }

    public function getAllTrajets()
    {
        return $this->db->query('SELECT * FROM TRAJET')->fetchAll();
    }

    public function getAllTournee()
    {
        return $this->db->query('SELECT * FROM TOURNEE')->fetchAll();
    }

    public function getMotoLivreurParJour(): array
    {
        return $this->db->query('SELECT DATE(T.DATE_DEBUT) AS JOUR,
        M.IMMATRICULATION,
        L.NOM,
        SUM(TR.KM) AS KM_EFFECTUES,
        SUM(T.M_RECETTE) AS M_RECETTE,
        SUM(T.M_CARBURANT) AS M_CARBURANT
        FROM TOURNEE T
        JOIN LIVREUR L ON T.ID_LIVREUR = L.ID
        JOIN MOTO M ON T.ID_MOTO = M.ID
        JOIN TRAJET TR ON T.ID_TRAJET = TR.ID
        GROUP BY JOUR, M.ID, L.ID
        ORDER BY JOUR')->fetchAll();
    }

    public function beneficeParMoto(): array
    {
        return $this->db->query('SELECT M.IMMATRICULATION,
        SUM(T.M_RECETTE - T.M_CARBURANT) AS BENEFICE
        FROM TOURNEE T
        JOIN MOTO M ON T.ID_MOTO = M.ID
        GROUP BY M.ID
        ORDER BY BENEFICE DESC')->fetchAll();
    }

    public function addTournee(string $idTrajet, int $idLivreur, int $idMoto, $dateDebut, $dateFin, $montantRecette, $montantCarburant)
    {
        $st = $this->db->prepare('INSERT INTO TOURNEE (ID_TRAJET, ID_LIVREUR, ID_MOTO, DATE_DEBUT, DATE_FIN, M_RECETTE, M_CARBURANT) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $st->execute([$idTrajet, $idLivreur, $idMoto, $dateDebut, $dateFin, $montantRecette, $montantCarburant]);
    }
    
}
