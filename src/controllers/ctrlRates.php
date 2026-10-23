<?php

function ctrlRates(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $db = $container->config["db"];

    $ratesModel = new Rates($db["dsn"], $db["user"], $db["password"]);
    $rates = $ratesModel->getAll();

    $response->set("rates", $rates);
    $response->setTemplate("rates.php");

    return $response;
}
