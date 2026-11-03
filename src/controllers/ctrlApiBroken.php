<?php

function ctrlApiBroken(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    $bicycleModel = $container->Bicycles();

    $bicycles = $bicycleModel->getBroken();

    $response->set("status", "ok");
    $response->set("bicycles", $bicycles);

    $response->setJson();

    return $response;
}
