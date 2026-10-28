<?php

namespace Models;

class Rates
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function getAll(): array
    {
        $query = 'select id, nom, descripcio, preu, tempsUtilitat from tarifa order by tempsUtilitat';
        $result = [];
        foreach ($this->sql->query($query, \PDO::FETCH_ASSOC) as $rate) {
            $result[] = $rate;
        }
        return $result;
    }

    public function getById($id)
    {
        $stmt = $this->sql->prepare('select id, nom, descripcio, preu, tempsUtilitat from tarifa where id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
