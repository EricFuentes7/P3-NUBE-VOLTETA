<?php

namespace Models;

class Cancellation {

    public \PDO $sql;

    public function __construct(Db $db) {
        $this->sql = $db->getDb();
    }

    // Busquem la reserva de l'usuari
    public function getById($idReserva, $idUsuari) {

        $sql = "SELECT reserva.*, bicicleta.nom, bicicleta.imatge
                FROM reserva
                INNER JOIN bicicleta ON reserva.id_bici = bicicleta.id
                WHERE reserva.id = ? AND reserva.id_usuari = ?";

        $stmt = $this->sql->prepare($sql);
        $stmt->execute([$idReserva, $idUsuari]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Guardem la sol·licitud de cancel·lació
    public function guardar($idReserva, $motiu) {

        $sql = "INSERT INTO solicitud_cancelacio
                (id_reserva, motiu, estat)
                VALUES (?, ?, 'pendent')";

        $stmt = $this->sql->prepare($sql);

        return $stmt->execute([$idReserva, $motiu]);
    }
}
