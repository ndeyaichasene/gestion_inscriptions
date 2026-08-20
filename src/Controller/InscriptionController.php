<?php

require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Service/InscriptionService.php";
require_once __DIR__ . "/controller.php";

class InscriptionController
{
    public function dashboard(): void
    {
        $page   = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $classe = !empty($_GET['classe']) ? trim((string) $_GET['classe']) : null;
        $statut = !empty($_GET['statut']) ? trim((string) $_GET['statut']) : null;
        $search = !empty($_GET['search']) ? trim((string) $_GET['search']) : null;
        $idAnne = AnneeScolaireRepository::getAnneeActive();

        if ($idAnne === null) {
            die("Aucune année scolaire active.");
        }

        SessionManager::setSession('idAnne', $idAnne);

        $data = InscriptionService::getPageInscriptions(
            idAnnee: $idAnne,
            page: $page,
            limit: 3,
            classe: $classe,
            statut: $statut,
            search: $search
        );

        renderView('Inscription/index', $data);
    }

    public function saveInscription(){
        renderView('Inscription/formulaire.html', []);

    }
}
