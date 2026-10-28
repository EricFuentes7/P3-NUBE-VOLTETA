<?php
namespace Models;

class Rating{

    public \PDO $sql;

    public function __construct(Db $db){
        $this->sql = $db->getDb();
    }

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

        public function getComments()
    {
        // Fem JOIN amb reserva, usuari i bicicleta per obtenir els noms
        $query = "SELECT v.*, u.nom AS usuari_nom, b.nom AS bici_nom 
                  FROM valoracio v
                  JOIN reserva r ON v.id_reserva = r.id
                  JOIN usuari u ON r.id_usuari = u.id
                  JOIN bicicleta b ON r.id_bici = b.id
                  WHERE v.estat_comentari = 'pendent' 
                  ORDER BY v.data_creacio DESC";
        
        $stm = $this->sql->prepare($query);
        $stm->execute();
        
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

        public function setCommentStatus($idValoracio, $nouEstat)
    {
        // Actualitzem la columna estat_comentari a la taula valoracio
        $query = "UPDATE valoracio SET estat_comentari = :estat WHERE id = :id";
        
        $stm = $this->sql->prepare($query);
        return $stm->execute([
            ':estat' => $nouEstat,
            ':id'    => $idValoracio
        ]);
    }
}