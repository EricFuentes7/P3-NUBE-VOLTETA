<?php

function ctrlAdminBicycles(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $model = $container->Bicycles();

    // Si ve un id per la url, volem editar aquesta bicicleta
    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);
    $bike = $id ? $model->getById($id) : false;

    $response->set("bicycles", $model->getAll());
    $response->set("bike", $bike);
    $response->set("images", $model->getImages());

    // Missatge que ha deixat l'acció anterior
    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    $response->setTemplate("adminBicycles.php");

    return $response;
}
