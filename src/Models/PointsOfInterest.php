<?php

namespace Models;

class PointsOfInterest
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    // Obtenim tots els punts d'interès
    public function getAll(): array
    {
        $query = "SELECT * FROM punts_interes";

        $stmt = $this->sql->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
