<?php

function ctrlRates(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Agafem el model de tarifes i recuperem totes les tarifes
    $ratesModel = $container->Rates();
    $rates = $ratesModel->getAll();

    // Passem les tarifes a la vista
    $response->set("rates", $rates);
    $response->setTemplate("rates.php");

    return $response;
}