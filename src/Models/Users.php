<?php

namespace Models;

/**
 * Model dels usuaris per a la part d'administració (taula `usuari`).
 */
class Users
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function getAll(): array
    {
        $query = "SELECT id, nom, cognoms, nomUsuari, correu, avatar, rol FROM usuari ORDER BY id";

        return $this->sql->query($query)->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function setRole($id, $rol): bool
    {
        $stmt = $this->sql->prepare("UPDATE usuari SET rol = :rol WHERE id = :id");

        return $stmt->execute([':rol' => $rol, ':id' => $id]);
    }

    public function hasReservations($id): bool
    {
        $stmt = $this->sql->prepare("SELECT COUNT(*) FROM reserva WHERE id_usuari = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->fetchColumn() > 0;
    }

    public function delete($id): bool
    {
        $stmt = $this->sql->prepare("DELETE FROM usuari WHERE id = :id");

        return $stmt->execute([':id' => $id]);
    }
}
