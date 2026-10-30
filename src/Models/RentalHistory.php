<?php

namespace Models;

/**
 * Model de l'Historial de Lloguers (RentalHistory).
 * S'encarrega de consultar a la base de dades totes les reserves que ha fet un usuari,
 * per poder mostrar-les a la seva pàgina d'historial.
 */
class RentalHistory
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
     * Obté totes les reserves d'un usuari concret ($idUsuari).
     */
    public function getByUserId($idUsuari)
    {
        // Fem un JOIN amb la taula de bicicletes perquè volem el seu nom i la seva imatge
        // (no només l'ID que hi ha guardat a la reserva).
        $sql = "SELECT reserva.*, bicicleta.nom, bicicleta.imatge
                FROM reserva
                INNER JOIN bicicleta ON reserva.id_bici = bicicleta.id
                WHERE reserva.id_usuari = ?
                ORDER BY reserva.data_inici DESC"; // Les més recents primer

        // Preparem i executem la consulta passant l'ID de l'usuari
        $stmt = $this->sql->prepare($sql);
        $stmt->execute([$idUsuari]);

        // Utilitzem fetchAll perquè un usuari pot tenir MOLTES reserves.
        return $stmt->fetchAll(\PDO::FETCH_ASSOC); 
    }
}