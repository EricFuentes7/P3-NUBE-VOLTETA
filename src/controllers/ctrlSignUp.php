<?php

function ctrlSignUp(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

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

        // Redirigir al inici
        echo "<h1>Dades rebudes correctament!</h1>";
        echo "<p><strong>Nom:</strong> " . htmlspecialchars($nom) . "</p>";
        echo "<p><strong>Cognoms:</strong> " . htmlspecialchars($cognoms) . "</p>";
        echo "<p><strong>Usuari:</strong> " . htmlspecialchars($username) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        exit;
    }
    $response->setTemplate("signUp.php");

    return $response;
}