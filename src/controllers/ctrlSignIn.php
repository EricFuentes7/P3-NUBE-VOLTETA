<?php

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    global $config;

    // Comprovem si s'ha enviat el formulari d'inici de sessió
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userInput = $_POST['usuari'] ?? '';
        $password = $_POST['contrasenya'] ?? '';

        $signInModel = $container->SignIn(); // fem que el contenidor passi la bd directament
        $user = $signInModel->validationUser($userInput, $password);

        if ($user) {
            $response->setSession("user_id", $user['id']);
            $response->setSession("user_nom",$user['nom']);
            $response->setSession("user_avatar",$user['avatar']);
            $response->setSession("user_email",$user['correu']);
            $response->setSession("user_rol", $user['rol']);

            // Comprovo si ha marcat Recorda'm
            if (isset($_POST['recordar'])) {

                // Guardem l'usuari durant 30 dies
                setcookie("recordar_usuari", $userInput, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/",
                    "samesite" => "Lax"
                ]);

            } else {

                // Si no ha marcat Recorda'm, eliminem la cookie
                setcookie("recordar_usuari", "", [
                    "expires" => time() - 3600,
                    "path" => "/"
                ]);
            }

            header("Location: /?r=");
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