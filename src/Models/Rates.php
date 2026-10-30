<?php

namespace Models;

/**
 * Model de Tarifes (Rates).
 * S'encarrega de consultar la informació de les tarifes (preus de lloguer)
 * a la base de dades.
 */
class Rates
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
     * Obté TOTES les tarifes de la base de dades.
     * Les ordena per la seva durada (tempsUtilitat) de menor a major.
     */
    public function getAll(): array
    {
        // Seleccionem només les columnes que ens interessen
        $query = 'select id, nom, descripcio, preu, tempsUtilitat from tarifa order by tempsUtilitat';
        $result = [];
        
        // Executem la consulta i guardem cada fila a l'array de resultats
        foreach ($this->sql->query($query, \PDO::FETCH_ASSOC) as $rate) {
            $result[] = $rate;
        }
        return $result;
    }

    /**
     * Busca una tarifa concreta pel seu ID.
     * Ens servirà, per exemple, per calcular el preu total d'una reserva.
     */
    public function getById($id)
    {
        // Preparem la consulta amb un paràmetre (:id) per evitar injecció SQL
        $stmt = $this->sql->prepare('select id, nom, descripcio, preu, tempsUtilitat from tarifa where id = :id');
        
        // Executem la consulta amb l'ID rebut
        $stmt->execute([':id' => $id]);
        
        // Retornem una sola fila amb les dades de la tarifa
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}