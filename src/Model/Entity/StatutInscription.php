<?php
// id SERIAL PRIMARY KEY,
// nom VARCHAR (50) NOT NULL
enum StatutInscription:string{
   case En_attente = 'En Attente';
   case Inscrit = 'Inscrit';
   case Non_affecte = 'Non affecte';
    
}