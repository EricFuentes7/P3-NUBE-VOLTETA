<?php


function ctrlSignUp(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

global $config;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Recollir dades i les guardarem en variables
        $nom = $_POST['nom'] ?? '';
        $cognoms = $_POST['cognoms'] ?? '';
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password_signUp'] ?? '';
        $password_confirm = $_POST['password_signUp_confirm'] ?? '';

        // Comprovar les contrasenyes que han de coincidir
        if($password !== $password_confirm){
            echo"<h1>Error: Les contrasenyes no coincideixen!</h1>";
            exit;
        }

        // Codi per guardar a base de dades
        
        // Encriptar contrasenya
        $passwordSafe = password_hash($password, PASSWORD_DEFAULT);

        // connexió a base de dades
        $db = new PDO(
            $config["db"]["dsn"], 
            $config["db"]["user"], 
            $config["db"]["password"]
        );

        // preparar consulta
        $sql = "INSERT INTO usuari (nom, cognoms, nomUsuari, correu, contrasenya)
                VALUES (:nom, :cognoms, :nomUsuari, :correu, :contrasenya)";

        $stmt = $db->prepare($sql);

        // executar
        $stmt->execute([
            ':nom' => $nom,
            ':cognoms' => $cognoms,
            ':nomUsuari' => $username,
            ':correu' => $email,
            ':contrasenya' => $passwordSafe
        ]);
    }
    $response->setTemplate("signUp.php");

    return $response;
}