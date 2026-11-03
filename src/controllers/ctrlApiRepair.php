<?php

function ctrlApiRepair(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    // Busca en GET
    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);

    $response->set("status", "ko");

    // Exige que sea GET
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !$id) {
        $response->set("error", "ID o petició incorrecta");
    } else {
        $bicycleModel = $container->Bicycles();
        
        $repaired = $bicycleModel->repair($id);

        if ($repaired) {
            $response->set("status", "ok");
        } else {
            $response->set("error", "La bicicleta no existeix o no està avariada");
        }
    }

    $response->setJson();

    return $response;
}