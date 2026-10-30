<?php

namespace Models;

/**
 * Model de Valoracions (Rating).
 * S'encarrega de gestionar els comentaris i les puntuacions que fan els usuaris
 * sobre les seves reserves, i permet a l'administrador moderar-los.
 */
class Rating {

    public \PDO $sql;

    /**
     * Constructor: rep la connexió a la base de dades i la guarda.
     */
    public function __construct(Db $db){
        $this->sql = $db->getDb();
    }

    /**
     * Guarda una nova valoració a la base de dades.
     * Quan l'usuari envia el formulari, el comentari es desa amb l'estat 
     * 'pendent', ja que l'administrador l'haurà de revisar abans de publicar-lo.
     */
    public function saveRating($reservaId, $puntuacio, $comentari)
    {
        $query = "INSERT INTO valoracio (id_reserva, puntuacio, comentari, estat_comentari) 
                  VALUES (:id_reserva, :puntuacio, :comentari, 'pendent')";
                  
        $stm = $this->sql->prepare($query);
        return $stm->execute([
            ':id_reserva' => $reservaId,
            ':puntuacio' => $puntuacio,
            ':comentari' => $comentari
        ]);
    }

    /**
     * Obté la llista de comentaris que estan pendents de moderar.
     * Fem JOINs perquè a la vista de l'administrador volem mostrar 
     * el nom de l'usuari i el de la bicicleta, no només els seus IDs.
     */
    public function getComments()
    {
        $query = "SELECT v.*, u.nom AS usuari_nom, b.nom AS bici_nom 
                  FROM valoracio v
                  JOIN reserva r ON v.id_reserva = r.id
                  JOIN usuari u ON r.id_usuari = u.id
                  JOIN bicicleta b ON r.id_bici = b.id
                  WHERE v.estat_comentari = 'pendent' 
                  ORDER BY v.data_creacio DESC";
        
        $stm = $this->sql->prepare($query);
        $stm->execute();
        
        // Utilitzem fetchAll perquè esperem rebre més d'un comentari
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Canvia l'estat d'un comentari. 
     * L'administrador farà servir aquesta funció per posar l'estat a 'validat' 
     * (per publicar-lo) o 'rebutjat' (per amagar-lo).
     */
    public function setCommentStatus($idValoracio, $nouEstat)
    {
        $query = "UPDATE valoracio SET estat_comentari = :estat WHERE id = :id";
        
        $stm = $this->sql->prepare($query);
        return $stm->execute([
            ':estat' => $nouEstat,
            ':id'    => $idValoracio
        ]);
    }
    
}