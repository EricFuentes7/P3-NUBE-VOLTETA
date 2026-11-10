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

    public function getPending(): array{
        // Seleccionamos los datos de la incidencia y los nombres de las otras tablas
        $query = "SELECT i.id, i.id_bici, i.id_usuari, i.descripcio, i.data_creacio, 
                         b.nom as nom_bici, 
                         u.nom as nom_usuari 
                  FROM incidencia i 
                  JOIN bicicleta b ON i.id_bici = b.id 
                  JOIN usuari u ON i.id_usuari = u.id 
                  WHERE i.estat = 'pendent'
                  ORDER BY i.data_creacio DESC"; // Las incidencias más nuevas primero
        
        $stm = $this->sql->prepare($query);
        $stm->execute();
        
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }
}