<?php
namespace Models;

class Rating{

    public \PDO $sql;

    public function __construct(Db $db){
        $this->sql = $db->getDb();
    }

    public function saveRating($reservaId, $puntuacio, $comentari)
    {
        $query = "INSERT INTO valoracio (id_reserva, puntuacio, comentari, estat_comentari) 
                  VALUES (:id_reserva, :puntuacio, :comentari, 'pendent')";
                  
        $stm = $this->sql->prepare($query);
        return $stm->execute([
            ':id_reserva' => $reservaId,
            ':puntuacio' => $puntuacio,
            ':comentari' => $comentari
        ]);
    }

    // ---- Part d'administració ----

    // Valoracions que tenen comentari. Si $nomesPendents és true, només les pendents de moderar
    public function getComments($nomesPendents): array
    {
        $query = "SELECT v.id, v.puntuacio, v.comentari, v.estat_comentari, v.data_creacio,
                         u.nom AS usuari_nom, b.nom AS bici_nom
                  FROM valoracio v
                  JOIN reserva r ON r.id = v.id_reserva
                  JOIN usuari u ON u.id = r.id_usuari
                  JOIN bicicleta b ON b.id = r.id_bici
                  WHERE v.comentari IS NOT NULL AND v.comentari <> ''";

        if ($nomesPendents) {
            $query .= " AND v.estat_comentari = 'pendent'";
        }

        $query .= " ORDER BY v.data_creacio DESC";

        return $this->sql->query($query)->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Valida o rebutja un comentari
    public function setCommentStatus($id, $estat): bool
    {
        $stmt = $this->sql->prepare("UPDATE valoracio SET estat_comentari = :estat WHERE id = :id");

        return $stmt->execute([':estat' => $estat, ':id' => $id]);
    }
}
