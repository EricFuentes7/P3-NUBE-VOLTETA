<?php

namespace Models;

/**
 * Model de Cancel·lacions (taula `reserva`).
 * S'encarrega de buscar les dades de la reserva per poder mostrar-les,
 * i de canviar l'estat de la reserva quan l'usuari en sol·licita la cancel·lació.
 */
class Cancellation {

    public \PDO $sql;

    /**
     * Constructor: rep la connexió a la base de dades i la guarda.
     */
    public function __construct(Db $db) {
        $this->sql = $db->getDb();
    }

    /**
     * Busca una reserva concreta pel seu ID.
     * Fem un JOIN amb la taula de bicicletes perquè a la vista de cancel·lació 
     * volem mostrar el nom de la bici, no només el seu ID numèric.
     */
    public function getReservationById($id)
    {
        $query = "SELECT r.*, b.nom AS nom_bicicleta 
                  FROM reserva r 
                  JOIN bicicleta b ON r.id_bici = b.id 
                  WHERE r.id = :id";
                  
        $stm = $this->sql->prepare($query);
        $stm->execute([':id' => $id]);
        
        // Retornem una única fila amb les dades de la reserva i el nom de la bici
        return $stm->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Actualitza l'estat de la reserva per sol·licitar la cancel·lació.
     * En lloc d'esborrar-la, canviem l'estat a 'pendent_cancelacio' perquè 
     * l'administrador l'hagi de validar abans de fer-la efectiva.
     */
    public function requestCancel($id)
    {
        $query = "UPDATE reserva SET estat = 'pendent_cancelacio' WHERE id = :id";
        $stm = $this->sql->prepare($query);
        
        // Retorna true si s'ha actualitzat correctament, o false si hi ha hagut un error
        return $stm->execute([':id' => $id]);
    }
}