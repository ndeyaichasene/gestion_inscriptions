<?php

class AnneeScolaireRepository {
    public static function getAnneeActive(): ?int
    {
        $sql = "SELECT id
                FROM anneeScolaires
                WHERE actif = 1
                LIMIT 1";

        $result = Database::query($sql);

        if (!$result) {
            return null;
        }

        return (int) $result->id;
    }
}