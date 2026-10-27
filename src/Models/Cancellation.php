<?php

namespace Models;

class Cancellation {

    public \PDO $sql;

    public function __construct(Db $db) {
        $this->sql = $db->getDb();
    }

    // Busquem la reserva de l'usuari
    public function getReservationById($id)
    {
        // Fem un JOIN amb la taula bicicleta per agafar el nom
        $query = "SELECT r.*, b.nom AS nom_bicicleta 
                  FROM reserva r 
                  JOIN bicicleta b ON r.id_bici = b.id 
                  WHERE r.id = :id";
                  
        $stm = $this->sql->prepare($query);
        $stm->execute([':id' => $id]);
        return $stm->fetch(\PDO::FETCH_ASSOC);
    }
    // Actualitzar l'estat de la reserva
    public function requestCancel($id)
    {
        // Canviem l'estat a 'pendent_cancelacio'
        $query = "UPDATE reserva SET estat = 'pendent_cancelacio' WHERE id = :id";
        $stm = $this->sql->prepare($query);
        return $stm->execute([':id' => $id]);
    }
}