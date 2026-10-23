<?php

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response{
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        $userInput = $_POST['usuari'] ?? '';
        $password = $_POST['contrasenya'] ?? '';
        
        $signInModel = $container->SignIn();
        $user = $signInModel->validationUser($userInput, $password);

        if($user){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            header("Location: /public/?r=");
            exit;
        }
        else{
            $response->set("error","L'usuari o la contrasenya són incorrectes.");
            $response->setTemplate("signIn.php");
            return $response;
        }
    }

    $response->setTemplate("signIn.php");

    return $response;
}