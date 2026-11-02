<?php

function ctrlcarbonFootprint(\Emeset\Request $request, \Emeset\Response $response,Container $container): \Emeset\Response {

    // Carreguem la pàgina de la petjada de carboni
    $response->setTemplate("carbonFootprint.php");

    return $response;
}