<?php

function ctrlIndex(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response{

    $images = [
        ["icon" => "clock.png", "text" => "Bicicletes disponibles", "alt" => "Rellotge de bicicletes disponibles"],
        ["icon" => "reservation.png", "text" => "Reserva fàcil i ràpida", "alt" => "Icona de reserva"],
        ["icon" => "ecologia.png", "text" => "Mobilitat sostenible", "alt" => "Icona de sostenibilitat"],
        ["icon" => "preu.png", "text" => "Preus econòmics", "alt" => "Icona de preus"]
    ];

    $response->set("images", $images);

    $response->setTemplate("index.php");

    return $response;
    
}
