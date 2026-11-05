<?php

namespace Models;

class Incidence
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function create($idBici, $idUsuari, $descripcio): bool
    {
        $query = "INSERT INTO incidencia (id_bici, id_usuari, descripcio) 
                  VALUES (:id_bici, :id_usuari, :descripcio)";
        
        $stm = $this->sql->prepare($query);
        
        return $stm->execute([
            ':id_bici' => $idBici,
            ':id_usuari' => $idUsuari,
            ':descripcio' => $descripcio
        ]);
    }
}