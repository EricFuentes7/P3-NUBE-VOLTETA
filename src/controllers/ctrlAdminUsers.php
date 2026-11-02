<?php

function ctrlAdminUsers(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Carreguem tots els usuaris per mostrar-los a la taula
    $response->set("usuaris", $container->Users()->getAll());

    // L'admin no es pot canviar el rol ni eliminar a ell mateix
    $response->set("meuId", (int) $request->get("SESSION", "user_id"));

    // Recuperem el missatge de l'acció anterior
    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    // Carreguem la vista de gestió d'usuaris
    $response->setTemplate("adminUsers.php");

    return $response;
}