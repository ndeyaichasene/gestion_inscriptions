<?php

require_once dirname(__DIR__, 2) . "/Core/Debug.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";

class InscriptionRepository
{
    public static function getAllInscriptionsAndEleves(
        int $idAnnee,
        ?int $limit = null,
        int $offset = 0,
        ?string $classe = null,
        ?string $statut = null,
        ?string $search = null
    ) {
        $sql = "SELECT i.id, 
                    e.id AS eleve_id,e.prenom,e.nom, 
                    e.matricule,e.dateNaissance AS date_naissance,
                    c.id AS classe_id,c.nomClasse AS nom_classe,
                    t.id AS tuteur_id,t.prenom AS tuteur_prenom,
                    t.nom AS tuteur_nom,CONCAT(t.prenom, ' ', t.nom) AS nom_complet_tuteur, 
                    t.telephone AS tuteur_telephone,t.email AS tuteur_email,
                    et.id AS etablissement_id,et.nom AS nom_etablissement,
                    et.adresse AS etablissement_adresse,i.statut,an.id AS annee_id,
                    an.nom AS annee_scolaire, u.id AS utilisateur_id,
                    u.nomComplet AS nom_complet_utilisateur,
                    u.email AS utilisateur_email,
                    u.password, ro.id AS role_id,ro.nomRole AS nom_role
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.eleve_id
                INNER JOIN tuteurs t ON t.id = e.tuteur_id
                INNER JOIN classes c ON c.id = i.classe_id
                INNER JOIN etablissements et ON et.id = c.etablissement_id
                INNER JOIN anneeScolaires an ON an.id = i.annee_id
                LEFT JOIN utilisateurs u ON u.id = i.utilisateur_id
                LEFT JOIN roles ro ON ro.id = u.role_id
                WHERE i.annee_id = :idAnnee";

      $params = ["idAnnee" => $idAnnee];
        self::applyFilters($sql, $params ,$classe,$statut,$search);


        $sql .= " ORDER BY i.id ASC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params["limit"] = $limit;
            $params["offset"] = $offset;
        }

        $resultats = Database::executeQuery(
            $sql,
            $params,
            false
        );

        $inscriptions = [];

        $inscriptions = array_map(
            fn(stdClass $resultat) => Inscription::toEntity($resultat),
            $resultats
        );

        return $inscriptions;
    }

public static function countInscriptions(
    int $idAnne,
    ?string $classe = null,
    ?string $statut = null,
    ?string $search = null
): int {

    $sql = "SELECT COUNT(*) AS total 
            FROM inscriptions i
            INNER JOIN eleves e ON e.id = i.eleve_id
            INNER JOIN tuteurs t ON t.id = e.tuteur_id
            INNER JOIN classes c ON c.id = i.classe_id
            WHERE i.annee_id = :idAnnee";

    $params = [
        "idAnnee" => $idAnne
    ];

    self::applyFilters(
        $sql,
        $params,
        $classe,
        $statut,
        $search
    );

    $result = Database::executeQuery(
        $sql,
        $params,
        true
    );

    if (is_object($result) && isset($result->total)) {
        return (int) $result->total;
    }

    if (is_array($result) && isset($result['total'])) {
        return (int) $result['total'];
    }

    return 0;
}

    private static function applyFilters(
    string &$sql,
    array &$params,
    ?string $classe = null,
    ?string $statut = null,
    ?string $search = null
): void {

    if (!empty($classe)) {
        $sql .= " AND c.nomClasse = :classe";
        $params["classe"] = $classe;
    }

    if (!empty($statut)) {
        $sql .= " AND (
            i.statut = :statut
            OR (:statut = 'Non affecté' AND i.statut = 'Non_affecte')
            OR (:statut = 'En attente' AND i.statut = 'En_attente')
        )";
        $params["statut"] = $statut;
    }

    if (!empty($search)) {
        $sql .= " AND (
            LOWER(CONCAT(e.prenom, ' ', e.nom)) LIKE :search
            OR LOWER(e.matricule) LIKE :search
            OR LOWER(CONCAT(t.prenom, ' ', t.nom)) LIKE :search
        )";
        $params["search"] = "%" . strtolower(trim($search)) . "%";
    }
}
}
