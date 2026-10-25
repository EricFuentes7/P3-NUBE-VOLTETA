<?php

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    global $config;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userInput = $_POST['usuari'] ?? '';
        $password = $_POST['contrasenya'] ?? '';

        $signInModel = $container->SignIn(); // fem que el contenidor passi la bd directament
        $user = $signInModel->validationUser($userInput, $password);

        if ($user) {
            $response->setSession("user_id", $user['id']);
            $response->setSession("user_nom",$user['nom']);
            $response->setSession("user_avatar",$user['avatar']);

            header("Location: /public/?r=");
            exit;
        } else {
            $response->set("error", "L'usuari o la contrasenya són incorrectes.");
            $response->setTemplate("signIn.php");
            return $response;
        }
    }

    $response->setTemplate("signIn.php");

    return $response;
}