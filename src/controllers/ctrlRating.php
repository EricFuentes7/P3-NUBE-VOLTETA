<?php
function ctrlRating(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container) : \Emeset\Response
{
    // Recuperem l'id de la reserva que volem valorar
    $reservaId = $request->get(INPUT_GET, "id");

    if(!$reservaId){
        header("Location: /?r=rentalHistory");
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        $puntuacio = $request->get(INPUT_POST, "puntuacio") ?? 5;
        $comentari = $request->get(INPUT_POST, "comentari") ?? '';

        // Guardem a la base de dades
        $ratingModel = $container->Rating();
        $ratingModel->saveRating($reservaId, $puntuacio, $comentari);

        // Tornem a l'historial
        header("Location: /?r=rentalHistory");
        exit;
    }

    // En cas de que no sigi POST, mostrarem la vista
    $response->set("reserva_id", $reservaId);
    $response->setTemplate("rating.php");
    return $response;
}