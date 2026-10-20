<?php

function ctrlSignUp(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    global $config;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        // 1. Recollir dades
        $nom = $_POST['nom'] ?? '';
        $cognoms = $_POST['cognoms'] ?? '';
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password_signUp'] ?? '';
        $password_confirm = $_POST['password_signUp_confirm'] ?? '';

        // 2. Comprovar contrasenyes
        if($password !== $password_confirm){
            echo"<h1>Error: Les contrasenyes no coincideixen!</h1>";
            exit;
        }

        // 3. Encriptar la contrasenya
        $passwordSegura = password_hash($password, PASSWORD_DEFAULT);

        // 4. Gestionar la imatge (si l'usuari n'ha pujat una)
        $nomFitxerImatge = null; 

        if (isset($_FILES['img_profile_signUp']) && $_FILES['img_profile_signUp']['error'] === UPLOAD_ERR_OK) {
            
            $fitxerTemporal = $_FILES['img_profile_signUp']['tmp_name'];
            $nomOriginal = $_FILES['img_profile_signUp']['name'];
            
            // Creem un nom únic (ex: 65b2f1a4.jpg)
            $extensio = pathinfo($nomOriginal, PATHINFO_EXTENSION);
            $nomFitxerImatge = uniqid() . '.' . $extensio;
            
            // Ruta on es guardarà la foto dins del projecte
            $rutaDesti = "../public/Images/profiles/" . $nomFitxerImatge;

            // Movem la foto de la carpeta temporal a la nostra carpeta
            move_uploaded_file($fitxerTemporal, $rutaDesti);
        }

        // 5. Connectar a la base de dades
        $db = new PDO(
            $config["db"]["dsn"], 
            $config["db"]["user"], 
            $config["db"]["password"]
        ); 

        // 6. Guardar a la base de dades
        $sql = "INSERT INTO usuari (nom, cognoms, nomUsuari, correu, contrasenya, avatar) 
                VALUES (:nom, :cognoms, :nomUsuari, :correu, :contrasenya, :avatar)";
        
        $stmt = $db->prepare($sql);
        
        $stmt->execute([
            ':nom'        => $nom,
            ':cognoms'    => $cognoms,
            ':nomUsuari'  => $username,
            ':correu'     => $email,
            ':contrasenya'=> $passwordSegura,
            ':avatar'     => $nomFitxerImatge // AQUÍ ES GUARDA EL NOM A LA BD
        ]);

        // 7. Redirigir a l'inici
        header("Location: /public/?r=");
        exit;
    }

    $response->setTemplate("signUp.php");
    return $response;
}