<?php

require_once __DIR__ . '/../Models/SignIn.php';

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    global $config;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userInput = $request->get(INPUT_POST, "usuari") ?? '';
        $password = $request->getRaw(INPUT_POST, "contrasenya") ?? '';

        $signInModel = new SignIn($config);
        $user = $signInModel->validationUser($userInput, $password);

        if ($user) {
            $response->setSession("user_id", $user['id']);
            $response->setSession("user_nom", $user['nom']);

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