<?php

function ctrlcarbonFootprint(\Emeset\Request $request, \Emeset\Response $response,Container $container): \Emeset\Response {

    $response->setTemplate("carbonFootprint.php");

    return $response;
}
