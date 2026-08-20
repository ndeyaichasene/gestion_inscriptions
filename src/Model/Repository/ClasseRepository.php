<?php

require_once dirname(__DIR__, 2) . "/Core/Debug.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Classe.php";

class ClasseRepository {
    public static function getAllClasse(): array {
        $sql = "SELECT c.id, c.nomClasse AS nom_classe, et.id AS etablissement_id, et.nom AS nom_etablissement, et.adresse 
                FROM classes c 
                LEFT JOIN etablissements et ON et.id = c.etablissement_id
                ORDER BY c.id ASC";
        $results = Database::executeQuery($sql, [], false);
        $classes = [];

        if (empty($results)) {
            return $classes;
        }

        foreach ($results as $classe) {
            $classes[] = Classe::toEntity($classe);
        }
        // Debug::dd($classes);

        return $classes;

    }
} 