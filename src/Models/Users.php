<?php

namespace Models;

/**
 * Model de Gestió d'Usuaris (Users) per a l'administrador (taula `usuari`).
 * Permet llistar tots els usuaris, canviar el seu rol i esborrar-los.
 */
class Users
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
     * Obté la llista completa de TOTS els usuaris registrats.
     * L'administrador ho farà servir per mostrar la taula d'usuaris.
     */
    public function getAll(): array
    {
        $query = "SELECT id, nom, cognoms, nomUsuari, correu, avatar, rol FROM usuari ORDER BY id";

        // Executem la consulta directament i retornem tots els resultats en un array
        return $this->sql->query($query)->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Canvia el rol d'un usuari (per exemple, de 'usuari' a 'admin' o viceversa).
     */
    public function setRole($id, $rol): bool
    {
        $stmt = $this->sql->prepare("UPDATE usuari SET rol = :rol WHERE id = :id");

        return $stmt->execute([':rol' => $rol, ':id' => $id]);
    }

    /**
     * Comprova si un usuari té reserves fetes.
     * Serveix per evitar esborrar un usuari si encara té lloguers actius o historial,
     * ja que trencaria la integritat de la base de dades (Foreign Keys).
     */
    public function hasReservations($id): bool
    {
        $stmt = $this->sql->prepare("SELECT COUNT(*) FROM reserva WHERE id_usuari = :id");
        $stmt->execute([':id' => $id]);

        // Si el recompte és més gran que 0, significa que l'usuari té reserves
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Elimina un usuari de la base de dades.
     * Abans de cridar aquesta funció, s'ha de comprovar amb `hasReservations()` 
     * que realment es pot esborrar.
     */
    public function delete($id): bool
    {
        $stmt = $this->sql->prepare("DELETE FROM usuari WHERE id = :id");

        return $stmt->execute([':id' => $id]);
    }
}