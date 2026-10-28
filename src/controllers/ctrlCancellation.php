<?php

function ctrlCancellation(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Agafem ID de la resserva de la URL
    $reservaId = $request->get(INPUT_GET, "id");

    // Si no tenim ID tornem a l'historial
    if (!$reservaId) {
    header("Location: /public/?r=history");
    exit;
    }

    // Demanem el Model al contenidor
    $cancellationModel = $container->Cancellation();

    // Si l'usuari confirma que vol cancelar la reserva
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $cancellationModel->requestCancel($reservaId);
        header("Location: /public/?r=rentalHistory");
        exit;
    }

    // Busquem reserva a la bd
    $reserva = $cancellationModel->getReservationById($reservaId);

    // Si no existeix reserva error
    if(!$reserva){
        echo "Error: la reserva no existex.";
        exit;
    }

    // Dades a la vista
    $response->set("reserva", $reserva);
    $response->setTemplate("cancellation.php");

    return $response;
}
