<?php

function ctrlRates(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    $ratesModel = $container->Rates();
    $rates = $ratesModel->getAll();

    $response->set("rates", $rates);
    $response->setTemplate("rates.php");

    return $response;
}