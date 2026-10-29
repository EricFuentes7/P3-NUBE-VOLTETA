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

    // Crea una bicicleta nova i retorna el seu id
    public function insert(array $d): int
    {
        $stmt = $this->sql->prepare(
            "INSERT INTO bicicleta (nom, marca, tipo, descripcio, talla, color, preu_hora, imatge, disponibilitat)
             VALUES (:nom, :marca, :tipo, :descripcio, :talla, :color, :preu_hora, :imatge, :disponibilitat)"
        );
        $stmt->execute($this->params($d));

        return (int) $this->sql->lastInsertId();
    }

    // Modifica totes les dades d'una bicicleta
    public function update($id, array $d): bool
    {
        $stmt = $this->sql->prepare(
            "UPDATE bicicleta
             SET nom = :nom, marca = :marca, tipo = :tipo, descripcio = :descripcio, talla = :talla,
                 color = :color, preu_hora = :preu_hora, imatge = :imatge, disponibilitat = :disponibilitat
             WHERE id = :id"
        );

        return $stmt->execute($this->params($d) + [':id' => $id]);
    }

    // Canvia només l'estat
    public function setStatus($id, $status): bool
    {
        $stmt = $this->sql->prepare("UPDATE bicicleta SET disponibilitat = :estat WHERE id = :id");

        return $stmt->execute([':estat' => $status, ':id' => $id]);
    }

    public function delete($id): bool
    {
        $stmt = $this->sql->prepare("DELETE FROM bicicleta WHERE id = :id");

        return $stmt->execute([':id' => $id]);
    }

    // Si té reserves o reparacions, la base de dades no deixa eliminar-la
    public function hasRelations($id): bool
    {
        $stmt = $this->sql->prepare(
            "SELECT (SELECT COUNT(*) FROM reserva WHERE id_bici = :id1)
                  + (SELECT COUNT(*) FROM reparacio WHERE id_bici = :id2)"
        );
        $stmt->execute([':id1' => $id, ':id2' => $id]);

        return $stmt->fetchColumn() > 0;
    }

    // Llista els fitxers d'imatge que hi ha a public/Images/bicycle
    public function getImages(): array
    {
        $folder = __DIR__ . $_SERVER['DOCUMENT_ROOT'] . "/Images/profiles/";
        $images = [];

        foreach (scandir($folder) as $file) {
            if (preg_match('/\.(png|jpe?g|webp)$/i', $file)) {
                $images[] = $file;
            }
        }

        return $images;
    }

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
}

