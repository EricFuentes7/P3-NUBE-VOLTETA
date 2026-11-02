<?php

function ctrlPolicy(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    // Carreguem la pàgina de política de privacitat
    $response->setTemplate("policy.php");

    return $response;
}