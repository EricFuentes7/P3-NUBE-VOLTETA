<?php

class Rates
{
    private PDO $sql;

    public function __construct(string $dsn, string $user, string $password)
    {
        try {
            $this->sql = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            die("No s'ha pogut connectar a la base de dades.");
        }
    }

    public function getAll(): array
    {
        $query = $this->sql->query(
            'select id, nom, descripcio, preu, tempsUtilitat from tarifa order by tempsUtilitat'
        );
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
