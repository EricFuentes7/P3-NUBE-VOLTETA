<?php

namespace Models;

/**
 * Model de Reserves (Reservations).
 * S'encarrega de totes les operacions a la base de dades relacionades amb les reserves
 * de bicicletes, incloent-hi la comprovació de disponibilitat, la creació, 
 * la consulta i la modificació d'estats (tant per a usuaris com per a administradors).
 */
class Reservations
{
    public \PDO $sql;

    /**
     * Constructor: rep la connexió a la base de dades i la guarda.
     */
    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    /**
     * Comprova si una bicicleta està disponible en unes dates i hores concretes.
     * Retorna true si està lliure, o false si ja està reservada en aquest rang.
     */
    public function isBikeFree($bikeId, $start, $end): bool
    {
        // Comptem quantes reserves confirmades es creuen amb les dates demanades.
        // Si data_inici és abans del final demanat i data_final és després de l'inici,
        // vol dir que hi ha un solapament de dates.
        $stmt = $this->sql->prepare(
            "SELECT COUNT(*) FROM reserva
             WHERE id_bici = :bike AND estat = 'confirmada'
               AND data_inici < :end AND data_final > :start"
        );
        $stmt->execute([':bike' => $bikeId, ':start' => $start, ':end' => $end]);

        // Si el resultat és 0, no hi ha cap reserva que es creui, per tant, està lliure.
        return $stmt->fetchColumn() == 0;
    }

    /**
     * Crea una nova reserva a la base de dades.
     * Retorna l'ID de la reserva creada, o 0 si hi ha hagut algun error.
     */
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
            // Retornem l'ID de la fila acabada d'inserir
            return (int) $this->sql->lastInsertId();
        } catch (\PDOException $e) {
            // Si falla, guardem l'error al log i retornem 0
            error_log($e->getMessage());
            return 0;
        }
    }

    /**
     * Obté les dades completes d'una reserva pel seu ID.
     * Fem JOINs perquè necessitem el nom de la bicicleta, de la tarifa i de l'usuari.
     */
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

        // Retornem una sola fila amb tota la informació
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // ==========================================
    // PART D'ADMINISTRACIÓ
    // ==========================================

    /**
     * Obté TOTES les reserves (per al panell de l'administrador).
     * Permet aplicar filtres opcionals per estat (ex: 'pendent_cancelacio') 
     * i per nom d'usuari o correu.
     */
    public function getAll($estat = "", $cerca = ""): array
    {
        $query = "SELECT r.id, r.data_inici, r.data_final, r.preu_total, r.estat,
                         b.nom AS bici_nom, u.nom AS usuari_nom, u.nomUsuari
                  FROM reserva r
                  JOIN bicicleta b ON b.id = r.id_bici
                  JOIN usuari u ON u.id = r.id_usuari
                  WHERE 1 = 1"; // Comencem amb una condició vàlida per poder afegir "AND" fàcilment
        $params = [];

        // Filtre per estat
        if ($estat !== "") {
            $query .= " AND r.estat = :estat";
            $params[':estat'] = $estat;
        }

        // Filtre de cerca per text (busca al nom o al nom d'usuari)
        if ($cerca !== "") {
            $query .= " AND (u.nom LIKE :cerca1 OR u.nomUsuari LIKE :cerca2)";
            $params[':cerca1'] = "%" . $cerca . "%";
            $params[':cerca2'] = "%" . $cerca . "%";
        }

        // Ordenem per data d'inici (les més recents primer)
        $query .= " ORDER BY r.data_inici DESC";

        $stmt = $this->sql->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Canvia l'estat d'una reserva, però NOMÉS si actualment té l'estat "$antic".
     * Això és per seguretat: evita que l'administrador canviï una reserva 
     * que un usuari ha modificat al mateix temps.
     */
    public function changeStatus($id, $antic, $nou): bool
    {
        $stmt = $this->sql->prepare("UPDATE reserva SET estat = :nou WHERE id = :id AND estat = :antic");
        $stmt->execute([':nou' => $nou, ':id' => $id, ':antic' => $antic]);

        // Retorna true si s'ha modificat alguna fila, o false si no (perquè l'estat no era el que esperàvem)
        return $stmt->rowCount() > 0;
    }
}