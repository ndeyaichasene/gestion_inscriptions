<?php

require_once dirname(__DIR__, 2) . "/Core/Debug.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Utilisateur.php";
class UtilisateurRepository{

      public static function getUtilisateurById(int $id): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $utilisateur = Database::executeQuery( $sql, [':id' => $id]);

        return $utilisateur ? Utilisateur::toEntity($utilisateur) : null;
    }
}