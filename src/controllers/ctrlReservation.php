<?php

function ctrlReservation(\Emeset\Request $request,\Emeset\Response $response,Container $container): \Emeset\Response {

    // Recollim l'ID de la bicicleta seleccionada
    $id = $_GET['id'] ?? null;

    // Comprovem que sigui un ID vàlid
    if (!$id || !ctype_digit((string)$id)) {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    // Busquem la bicicleta a la base de dades
    $bici = $container->Bicycles()->getById($id);

    // Si no existeix o no està disponible, tornem al catàleg
    if (!$bici || $bici['disponibilitat'] !== 'disponible') {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    // Enviem les dades a la vista
    $response->set("bici", $bici);

    // Carreguem la pàgina de reserva
    $response->setTemplate("reservation.php");

    return $response;
}
