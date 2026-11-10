<?php

function ctrlAdminIncidences(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    $incidenceModel = $container->Incidence();
    $incidencies = $incidenceModel->getPending();

    $response->set("incidencies", $incidencies);
    $response->setTemplate("adminIncidences.php");
    
    return $response;
}