<?php

namespace Models;

/**
 * Model de les bicicletes (taula `bicicleta`).
 * Aquesta classe s'encarrega de totes les operacions a la base de dades
 * relacionades amb les bicicletes (llegir, crear, modificar, esborrar).
 */
class Bicycles
{
    public \PDO $sql;

    /**
     * El constructor rep la connexió a la base de dades (a través del model Db)
     * i la guarda per fer-la servir a la resta de mètodes.
     */
    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    /**
     * Retorna un array amb TOTES les bicicletes de la base de dades.
     */
    public function getAll(): array
    {
        $query = 'select * from bicicleta';
        $result = [];

        // Recorrem els resultats i els guardem en un array
        foreach ($this->sql->query($query, \PDO::FETCH_ASSOC) as $bicycle) {
            $result[] = $bicycle;
        }
        return $result;
    }

    /**
     * Busca una bicicleta concreta pel seu ID.
     */
    public function getById($id)
    {
        $sql = "SELECT * FROM bicicleta WHERE id = ?";

        // Preparem la consulta per evitar atacs d'injecció SQL
        $stmt = $this->sql->prepare($sql);

        // Executem la consulta passant-li l'ID que hem rebut
        $stmt->execute([$id]);

        // Retornem una sola fila (només volem d'una bicicleta)
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Crea una bicicleta nova i retorna el seu ID (útil per si el necessitem després).
     */
    public function insert(array $d): int
    {
        // Preparem la consulta amb paràmetres (:nom, :marca...) per seguretat
        $stmt = $this->sql->prepare(
            "INSERT INTO bicicleta (nom, marca, tipo, descripcio, talla, color, preu_hora, imatge, disponibilitat)
             VALUES (:nom, :marca, :tipo, :descripcio, :talla, :color, :preu_hora, :imatge, :disponibilitat)"
        );

        // Executem la consulta amb les dades rebudes (utilitzant la funció privada params())
        $stmt->execute($this->params($d));

        // Retornem l'ID de la bicicleta que s'acaba de crear
        return (int) $this->sql->lastInsertId();
    }

    /**
     * Modifica totes les dades d'una bicicleta existent.
     */
    public function update($id, array $d): bool
    {
        $stmt = $this->sql->prepare(
            "UPDATE bicicleta
             SET nom = :nom, marca = :marca, tipo = :tipo, descripcio = :descripcio, talla = :talla,
                 color = :color, preu_hora = :preu_hora, imatge = :imatge, disponibilitat = :disponibilitat
             WHERE id = :id"
        );

        // Ajuntem les dades a actualitzar amb l'ID de la bicicleta
        return $stmt->execute($this->params($d) + [':id' => $id]);
    }

    /**
     * Canvia només l'estat (disponible, llogada, avariada) d'una bicicleta.
     * És una manera ràpida de canviar la disponibilitat sense haver d'actualitzar tota la fila.
     */
    public function setStatus($id, $status): bool
    {
        $stmt = $this->sql->prepare("UPDATE bicicleta SET disponibilitat = :estat WHERE id = :id");

        return $stmt->execute([':estat' => $status, ':id' => $id]);
    }

    /**
     * Esborra una bicicleta de la base de dades.
     */
    public function delete($id): bool
    {
        $stmt = $this->sql->prepare("DELETE FROM bicicleta WHERE id = :id");

        return $stmt->execute([':id' => $id]);
    }

    /**
     * Comprova si una bicicleta té reserves o reparacions associades.
     * Això és molt important: si té relacions, la base de dades no ens deixarà 
     * esborrar-la per no trencar la integritat de les dades.
     */
    public function hasRelations($id): bool
    {
        // Comptem si hi ha reserves o reparacions que facin referència a aquesta bici
        $stmt = $this->sql->prepare(
            "SELECT (SELECT COUNT(*) FROM reserva WHERE id_bici = :id1)
                  + (SELECT COUNT(*) FROM reparacio WHERE id_bici = :id2)"
        );
        $stmt->execute([':id1' => $id, ':id2' => $id]);

        // Si el resultat és més gran que 0, vol dir que sí que té relacions
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Llista tots els fitxers d'imatge que hi ha a la carpeta public/Images/bicycle.
     * Ens serveix per mostrar un desplegable d'imatges disponibles a l'administrador.
     */
    public function getImages(): array
    {
        $folder = $_SERVER['DOCUMENT_ROOT'] . "/Images/bicycle/";
        $images = [];

        if (!is_dir($folder)) {
            return $images;
        }

        // Llegeix els fitxers de la carpeta
        foreach (scandir($folder) as $file) {
            // Comprova que siguin imatges (png, jpg, jpeg o webp) i els afegeix a la llista
            if (preg_match('/\.(png|jpe?g|webp)$/i', $file)) {
                $images[] = $file;
            }
        }

        return $images;
    }


    /**
     * Funció auxiliar privada per mapejar l'array de dades ($d) 
     * als paràmetres que espera la consulta SQL.
     */
    private function params(array $d): array
    {
        return [
            ':nom'            => $d['nom'],
            ':marca'          => $d['marca'],
            ':tipo'           => $d['tipo'],
            ':descripcio'     => $d['descripcio'],
            ':talla'          => $d['talla'],
            ':color'          => $d['color'],
            ':preu_hora'      => $d['preu_hora'],
            ':imatge'         => $d['imatge'],
            ':disponibilitat' => $d['disponibilitat'],
        ];
    }

    

    //Retorna les bicicletes avariades.
    public function getBroken(): array
    {
        $query = "SELECT * FROM bicicleta
                WHERE disponibilitat = :estat";

        $stm = $this->sql->prepare($query);
        $stm->execute([':estat' => 'avariada']);

        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Retorna les bicicletes disponibles
     */
    public function getAvailable(): array
    {
        $query = "SELECT * FROM bicicleta WHERE disponibilitat = :estat";

        $stm = $this->sql->prepare($query);
        $stm->execute([':estat' => 'disponible']);

        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

        public function repair($id): bool
    {
        $query = "UPDATE bicicleta
              SET disponibilitat = 'disponible'
              WHERE id = :id
              AND disponibilitat = 'avariada'";

        $stm = $this->sql->prepare($query);
        $stm->execute([':id' => $id]);

        if ($stm->rowCount() > 0) {
            // Cerramos la incidencia pendiente de esta bici
            $queryInc = "UPDATE incidencia 
                         SET estat = 'resolta', data_resolucio = NOW() 
                         WHERE id_bici = :id AND estat = 'pendent'";
            $stmInc = $this->sql->prepare($queryInc);
            $stmInc->execute([':id' => $id]);
            
            return true;
        }
        
        return false;
    }
    

}

