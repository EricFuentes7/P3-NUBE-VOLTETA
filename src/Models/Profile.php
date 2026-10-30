<?php

namespace Models;

/**
 * Model de Perfil (Profile).
 * S'encarrega de les operacions a la base de dades relacionades amb el perfil de l'usuari,
 * com ara actualitzar la seva foto d'avatar.
 */
class Profile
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
     * Actualitza la imatge d'avatar d'un usuari concret.
     * Rep l'ID de l'usuari ($userId) i el nom del nou fitxer d'imatge ($newAvatar).
     */
    public function updateAvatar($userId, $newAvatar)
    {
        // Preparem la consulta SQL per canviar la columna 'avatar' de l'usuari
        $query = "UPDATE usuari SET avatar = :avatar WHERE id = :id";
        $stm = $this->sql->prepare($query);
        
        // Executem la consulta passant els paràmetres de forma segura
        return $stm->execute([
            ':avatar' => $newAvatar,
            ':id' => $userId
        ]);
    }
}