<?php
require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/UtilisateurRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/AnneeScolaireRepository.php";

class InscriptionService
{
    public static function getPageInscriptions(
        int $idAnnee ,
        int $page = 1,
        int $limit = 3,
        ?string $classe = null,
        ?string $statut = null,
        ?string $search = null
    ): array {
        $totalEleves = InscriptionRepository::countInscriptions($idAnnee, $classe, $statut, $search);
        $totalPages = max(1, (int)ceil($totalEleves / $limit));

        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $limit;

        $eleves = InscriptionRepository::getAllInscriptionsAndEleves($idAnnee, $limit, $offset, $classe, $statut, $search);
        //  Debug::dd($eleves);

        $utilisateur = UtilisateurRepository::getUtilisateurById(1);
        // Debug::dd($utilisateur);

        $classes = ClasseRepository::getAllClasse();
        // $idAnnee = AnneeScolaireRepository::getAnneeActive();
        

        return [
            'eleves'         => $eleves,
            'classes'        => $classes,
            'utilisateur'    => $utilisateur,
            'totalEleves'    => $totalEleves,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'limit'          => $limit,
            'selectedClasse' => $classe ?? '',
            'selectedStatut' => $statut ?? '',
            'searchQuery'    => $search ?? ''
        ];
    }
}
