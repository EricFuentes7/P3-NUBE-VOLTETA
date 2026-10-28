<?php

function ctrlLegal(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $response->setTemplate("legal.php");

    return $response;
}
