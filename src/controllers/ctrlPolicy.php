<?php

function ctrlPolicy(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $response->setTemplate("policy.php");

    return $response;
}
