<?php

function ctrlAdminComments(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Per defecte només mostrem els comentaris pendents de moderar
    $filtre = $request->getRaw(INPUT_GET, "filtre") ?? "pendents";

    // Si arriba un filtre que no coneixem, tornem al filtre de pendents
    if ($filtre !== "totes") {
        $filtre = "pendents";
    }

    // Carreguem els comentaris segons el filtre seleccionat
    $response->set("comentaris", $container->Rating()->getComments($filtre === "pendents"));
    $response->set("filtre", $filtre);

    // Recuperem el missatge de l'acció anterior i l'esborrem de la sessió
    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    // Carreguem la vista de moderació de comentaris
    $response->setTemplate("adminComments.php");

    return $response;
}