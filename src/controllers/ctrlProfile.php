<?php

function ctrlProfile(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    $userId = $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $nomFitxerImatge = null; 

        if (isset($_FILES['nova_foto']) && $_FILES['nova_foto']['error'] === UPLOAD_ERR_OK) {
            
            $fitxerTemporal = $_FILES['nova_foto']['tmp_name'];
            $nomOriginal = $_FILES['nova_foto']['name'];
            
            $extensio = pathinfo($nomOriginal, PATHINFO_EXTENSION);
            $nomFitxerImatge = uniqid() . '.' . $extensio;
            
            $rutaDesti = $_SERVER['DOCUMENT_ROOT'] . "/Images/profiles/" . $nomFitxerImatge;
            move_uploaded_file($fitxerTemporal, $rutaDesti);
        }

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