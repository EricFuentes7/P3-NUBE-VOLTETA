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

    public function getById($id)
    {
        $sql = "SELECT * FROM bicicleta WHERE id = ?";

        $stmt = $this->sql->prepare($sql); // Preparem la consulta sql abans de executar-l
        $stmt->execute([$id]); // Executa la consulta utilitzant l'id que hem rebut

        return $stmt->fetch(\PDO::FETCH_ASSOC); //Recuperem una sola fila de la base de dades (només volem d'una bicicleta)
    }
}
