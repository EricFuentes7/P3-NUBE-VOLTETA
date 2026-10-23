<?php

function ctrlBicycle(\Emeset\Request $request,\Emeset\Response $response,Container $container): \Emeset\Response {

    // Demanem les bicicletes al model
    $bicicletes = $container->Bicycles()->getAll();

    // Enviem les dades a la vista
    $response->set("bicicletes", $bicicletes);

    // Carreguem la vista
    $response->setTemplate("bicycle.php");

    return $response;
}