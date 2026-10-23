<?php

function ctrlSignUp(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Recollir dades
        $nom = $_POST['nom'] ?? '';
        $cognoms = $_POST['cognoms'] ?? '';
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password_signUp'] ?? '';
        $password_confirm = $_POST['password_signUp_confirm'] ?? '';

        // Comprovar contrasenyes
        if($password !== $password_confirm){
            echo"<h1>Error: Les contrasenyes no coincideixen!</h1>";
            exit;
        }

        // Encriptar la contrasenya
        $passwordSegura = password_hash($password, PASSWORD_DEFAULT);

        // Gestionar la imatge (si l'usuari n'ha pujat una)
        $nomFitxerImatge = null; 

        if (isset($_FILES['img_profile_signUp']) && $_FILES['img_profile_signUp']['error'] === UPLOAD_ERR_OK) {
            
            $fitxerTemporal = $_FILES['img_profile_signUp']['tmp_name'];
            $nomOriginal = $_FILES['img_profile_signUp']['name'];
            
            // Creem un nom únic
            $extensio = pathinfo($nomOriginal, PATHINFO_EXTENSION);
            $nomFitxerImatge = uniqid() . '.' . $extensio;
            
            // Ruta on es guardarà la foto dins del projecte
            $rutaDesti = "../public/Images/profiles/" . $nomFitxerImatge;

            // Movem la foto de la carpeta temporal a la nostra carpeta
            move_uploaded_file($fitxerTemporal, $rutaDesti);
        }

        // Cridem model per guardar l'usuari

        $signUpModel = $container->SignUp();
        $creat = $signUpModel->createUser($nom, $cognoms, $username, $email, $passwordSegura, $nomFitxerImatge);

        if(!$creat){
            echo"<h1>Error: No s'ha pogut crear l'usuari (potser el nom d'usuari o el correu ja existeixen).</h1>";
            exit;
        }

        // Redirigir a l'inici
        header("Location: /public/?r=");
        exit;
    }

    $response->setTemplate("signUp.php");
    return $response;
}