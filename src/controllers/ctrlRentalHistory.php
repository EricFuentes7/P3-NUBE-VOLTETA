<?php

function ctrlRentalHistory(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Agafem l'usuari que ha iniciat sessió
    $idUsuari = $request->get("SESSION", "user_id");

    // Recuperem les seves reserves
    $reserves = $container->RentalHistory()->getByUserId($idUsuari);

    // Recollim el filtre seleccionat
    $filtre = $_GET['filtre'] ?? 'totes';

    // Guardem les reserves que compleixen el filtre
    $reservesFiltrades = [];

    $ara = new DateTime();

    foreach ($reserves as $reserva) {

        $inici = new DateTime($reserva['data_inici']);
        $final = new DateTime($reserva['data_final']);

        // Si volem les futures
        if ($filtre == 'futures' && $inici <= $ara) {
            continue;
        }

        // Si volem les passades
        if ($filtre == 'passades' && $final > $ara) {
            continue;
        }

        $reservesFiltrades[] = $reserva;
    }

    // Passem les dades a la vista
    $response->set("reserves", $reservesFiltrades);
    $response->set("filtre", $filtre);

    // Mostrem la pàgina
    $response->setTemplate("rentalHistory.php");

    return $response;
}