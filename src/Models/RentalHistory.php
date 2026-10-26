<?php

namespace Models;

class RentalHistory
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function getByUserId($idUsuari)
    {
        // Busquem les reserves de l'usuari i les bicicletes
        $sql = "SELECT reserva.*, bicicleta.nom, bicicleta.imatge
                FROM reserva
                INNER JOIN bicicleta ON reserva.id_bici = bicicleta.id
                WHERE reserva.id_usuari = ?
                ORDER BY reserva.data_inici DESC";

        $stmt = $this->sql->prepare($sql);
        $stmt->execute([$idUsuari]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC); //fetchAll serveix per agafar més d'una reserva de l'usuari. 
    }
}
