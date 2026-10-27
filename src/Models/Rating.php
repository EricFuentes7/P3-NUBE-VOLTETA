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
}