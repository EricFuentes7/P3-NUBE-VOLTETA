<?php

function ctrlBicycle(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Obtenim totes les bicicletes de la base de dades
    $bicicletes = $container->Bicycles()->getAll();

    // Recollim els checkbox seleccionats
    $tipus = $_GET['tipus'] ?? []; // agafar del request
    $estats = $_GET['estat'] ?? []; // agafar del request

    // Guardem les bicicletes que compleixen els filtres
    $bicicletesFiltrades = [];

    foreach ($bicicletes as $bici) {

        // Només mostrem bicicletes disponibles
        if ($bici['disponibilitat'] !== 'disponible') {
            continue;
        }

        // Filtre per tipus
        if (!empty($tipus) && !in_array($bici['tipo'], $tipus)) {
            continue;
        }

        // Filtre per estat
        if (!empty($estats) && !in_array($bici['disponibilitat'], $estats)) {
            continue;
        }

        $bicicletesFiltrades[] = $bici;
    }

    // Passem les dades a la vista
    $response->set("bicicletes", $bicicletesFiltrades);

    $response->setTemplate("bicycle.php");

    return $response;
}