<?php

namespace Models;

class Reservations
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function isBikeFree($bikeId, $start, $end): bool
    {
        $stmt = $this->sql->prepare(
            "SELECT COUNT(*) FROM reserva
             WHERE id_bici = :bike AND estat = 'confirmada'
               AND data_inici < :end AND data_final > :start"
        );
        $stmt->execute([':bike' => $bikeId, ':start' => $start, ':end' => $end]);

        return $stmt->fetchColumn() == 0;
    }

    public function add($userId, $bikeId, $rateId, $start, $end, $total): int
    {
        $stmt = $this->sql->prepare(
            "INSERT INTO reserva (id_usuari, id_bici, id_tarifa, data_inici, data_final, preu_total)
             VALUES (:user, :bike, :rate, :start, :end, :total)"
        );

        try {
            $stmt->execute([
                ':user'  => $userId,
                ':bike'  => $bikeId,
                ':rate'  => $rateId,
                ':start' => $start,
                ':end'   => $end,
                ':total' => $total,
            ]);
            return (int) $this->sql->lastInsertId();
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            return 0;
        }
    }

    public function getById($id)
    {
        $stmt = $this->sql->prepare(
            "SELECT r.id, r.id_usuari, r.data_inici, r.data_final, r.preu_total, r.estat,
                    b.nom AS bici_nom,
                    t.nom AS tarifa_nom,
                    u.nom AS usuari_nom, u.cognoms AS usuari_cognoms
             FROM reserva r
             JOIN bicicleta b ON b.id = r.id_bici
             JOIN tarifa t ON t.id = r.id_tarifa
             JOIN usuari u ON u.id = r.id_usuari
             WHERE r.id = :id"
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Part d'administració

    // Totes les reserves, amb filtre opcional per estat i per nom d'usuari
    public function getAll($estat = "", $cerca = ""): array
    {
        $query = "SELECT r.id, r.data_inici, r.data_final, r.preu_total, r.estat,
                         b.nom AS bici_nom, u.nom AS usuari_nom, u.nomUsuari
                  FROM reserva r
                  JOIN bicicleta b ON b.id = r.id_bici
                  JOIN usuari u ON u.id = r.id_usuari
                  WHERE 1 = 1";
        $params = [];

        if ($estat !== "") {
            $query .= " AND r.estat = :estat";
            $params[':estat'] = $estat;
        }

        if ($cerca !== "") {
            $query .= " AND (u.nom LIKE :cerca1 OR u.nomUsuari LIKE :cerca2)";
            $params[':cerca1'] = "%" . $cerca . "%";
            $params[':cerca2'] = "%" . $cerca . "%";
        }

        $query .= " ORDER BY r.data_inici DESC";

        $stmt = $this->sql->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Canvia l'estat d'una reserva, només si ara té l'estat "$antic"
    public function changeStatus($id, $antic, $nou): bool
    {
        $stmt = $this->sql->prepare("UPDATE reserva SET estat = :nou WHERE id = :id AND estat = :antic");
        $stmt->execute([':nou' => $nou, ':id' => $id, ':antic' => $antic]);

        return $stmt->rowCount() > 0;
    }
}