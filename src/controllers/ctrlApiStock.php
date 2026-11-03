<?php

function ctrlApiStock(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    $bicycleModel = $container->Bicycles();

    $bicycles = $bicycleModel->getAvailable();

    $response->set("status", "ok");
    $response->set("stock", count($bicycles));
    $response->set("bicycles", $bicycles);

    $response->setJson();

    return $response;
}