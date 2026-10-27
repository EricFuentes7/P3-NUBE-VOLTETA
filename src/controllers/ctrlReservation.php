<?php

function ctrlReservation(\Emeset\Request $request,\Emeset\Response $response,Container $container): \Emeset\Response {

    // Recollim l'id de la bicicleta seleccionada
    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);

    // Comprovem que sigui un ID vàlid
    if (!$id)
    {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    // Busquem la bicicleta a la base de dades
    $bici = $container->Bicycles()->getById($id);

    // Si no existeix o no està disponible tornem al catàleg
    if (!$bici || $bici['disponibilitat'] !== 'disponible')
    {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    // Enviem les dades a la vista
    $response->set("bici", $bici);

    // Les tarifes serveixen per escollir la durada de la reserva
    $response->set("rates", $container->Rates()->getAll());

    // Si ve d'un intent fallit, ctrlSaveReservation ha deixat l'error a la sessió llavors el 
    // llegim i l'esborrem perquè nomes es vegi una vegada
    $response->set("error", $request->get("SESSION", "error"));
    $response->unsetSession("error");

    // Carreguem la pàgina de reserva
    $response->setTemplate("reservation.php");

    return $response;
}