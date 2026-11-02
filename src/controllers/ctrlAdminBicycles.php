<?php

function ctrlAdminBicycles(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Agafem el model de les bicicletes
    $model = $container->Bicycles();

    // Si ve un id per la url, volem editar aquesta bicicleta
    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);
    $bike = $id ? $model->getById($id) : false;

    // Passem a la vista les bicicletes, la que s'edita i les imatges
    $response->set("bicycles", $model->getAll());
    $response->set("bike", $bike);
    $response->set("images", $model->getImages());

    // Missatge que ha deixat l'acció anterior
    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    // Carreguem la vista de gestió de bicicletes
    $response->setTemplate("adminBicycles.php");

    return $response;
}