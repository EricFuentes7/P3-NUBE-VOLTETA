<?php

function ctrlApiRepair(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    // per fer prova GET
    $id = $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $response->set("status", "ko");

    // per fer prova GET
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id) {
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

    header("Location: ?r=adminIncidences");
    exit;
}