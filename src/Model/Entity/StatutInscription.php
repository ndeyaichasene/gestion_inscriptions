<?php
// id SERIAL PRIMARY KEY,
// nom VARCHAR (50) NOT NULL
enum StatutInscription: string {
    case En_attente = 'En attente';
    case Inscrit = 'Inscrit';
    case Non_affecte = 'Non affecté';

    public static function fromDatabase(?string $status): self
    {
        return match ($status) {
            'Inscrit' => self::Inscrit,
            'Non_affecte', 'Non affecté' => self::Non_affecte,
            default => self::En_attente,
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::Inscrit => 'inscrit',
            self::En_attente => 'attente',
            self::Non_affecte => 'non',
        };
    }
}