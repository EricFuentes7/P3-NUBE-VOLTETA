<?php

function ctrlAdminComments(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Per defecte només mostrem els comentaris pendents de moderar
    $filtre = $request->getRaw(INPUT_GET, "filtre") ?? "pendents";

    if ($filtre !== "totes") {
        $filtre = "pendents";
    }

    $response->set("comentaris", $container->Rating()->getComments($filtre === "pendents"));
    $response->set("filtre", $filtre);

    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    $response->setTemplate("adminComments.php");

    return $response;
}
