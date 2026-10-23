<?php

namespace Models;

/**
 * Model de les bicicletes (taula `bicicleta`).
 */
class Bicycles
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function getAll(): array
    {
        $query = 'select * from bicicleta';
        $result = [];
        foreach ($this->sql->query($query, \PDO::FETCH_ASSOC) as $bicycle) 
        {
            $result[] = $bicycle;
        }
        return $result;
    }
}
