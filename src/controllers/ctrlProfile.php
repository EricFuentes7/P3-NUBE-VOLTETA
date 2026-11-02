<?php

function ctrlProfile(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    // Recuperem l'id de l'usuari connectat per saber quin perfil hem de modificar
    $userId = $_SESSION['user_id'];

    // Comprovem si s'ha enviat el formulari per canviar la foto
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $nomFitxerImatge = null; 

        // Comprovem que s'hagi seleccionat una imatge i que s'hagi pujat correctament
        if (isset($_FILES['nova_foto']) && $_FILES['nova_foto']['error'] === UPLOAD_ERR_OK) {
            
            // Agafem la ruta temporal on PHP ha guardat la imatge
            $fitxerTemporal = $_FILES['nova_foto']['tmp_name'];
            $nomOriginal = $_FILES['nova_foto']['name'];
            
            // Obtenim l'extensió de la imatge
            $extensio = pathinfo($nomOriginal, PATHINFO_EXTENSION);
            $nomFitxerImatge = uniqid() . '.' . $extensio;
            
            // Preparem la ruta on guardarem la nova imatge
            $rutaDesti = $_SERVER['DOCUMENT_ROOT'] . "/Images/profiles/" . $nomFitxerImatge;
            move_uploaded_file($fitxerTemporal, $rutaDesti);
        }
        
        // Si s'ha pujat una imatge, actualitzem la foto de perfil a la base de dades
        if ($nomFitxerImatge) {
            $profileModel = $container->Profile();
            $profileModel->updateAvatar($userId, $nomFitxerImatge);
            $response->setSession("user_avatar", $nomFitxerImatge);
        }

        header("Location: /?r=");
        exit;
    }

    $response->setTemplate("profile.php");
    return $response;
}