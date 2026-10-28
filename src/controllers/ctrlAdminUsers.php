<?php

function ctrlAdminUsers(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $response->set("usuaris", $container->Users()->getAll());

    // L'admin no es pot canviar el rol ni eliminar a ell mateix
    $response->set("meuId", (int) $request->get("SESSION", "user_id"));

    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    $response->setTemplate("adminUsers.php");

    return $response;
}
