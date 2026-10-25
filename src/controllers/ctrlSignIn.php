<?php

<<<<<<< HEAD
require_once __DIR__ . '/../Models/SignIn.php';
=======
>>>>>>> c7008fae6631ac0ff05c62c47023e9d8ced970eb

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    global $config;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userInput = $_POST['usuari'] ?? '';
        $password = $_POST['contrasenya'] ?? '';

        $signInModel = new SignIn($config);
        $user = $signInModel->validationUser($userInput, $password);

        if ($user) {
            $response->setSession("user_id", $user['id']);
            $response->setSession("user_nom",$user['nom']);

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