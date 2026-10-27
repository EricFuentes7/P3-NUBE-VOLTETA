<?php

namespace Models;

class Profile
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function updateAvatar($userId, $newAvatar)
    {
        $query = "UPDATE usuari SET avatar = :avatar WHERE id = :id";
        $stm = $this->sql->prepare($query);
        return $stm->execute([
            ':avatar' => $newAvatar,
            ':id' => $userId
        ]);
    }
}