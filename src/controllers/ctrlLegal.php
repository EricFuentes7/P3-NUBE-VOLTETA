<?php

function ctrlLegal(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    // Carreguem la pàgina d'avís legal
    $response->setTemplate("legal.php");

    return $response;
}