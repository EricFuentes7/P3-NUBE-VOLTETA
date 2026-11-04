<?php

function ctrlIndex(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    // Icones dels avantatges que surten sota el banner
    $images = [
        ["icon" => "clock.png", "text" => "Bicicletes disponibles", "alt" => "Rellotge de bicicletes disponibles"],
        ["icon" => "reservation.png", "text" => "Reserva fàcil i ràpida", "alt" => "Icona de reserva"],
        ["icon" => "ecoBike.png", "text" => "Mobilitat sostenible", "alt" => "Icona de sostenibilitat"],
        ["icon" => "money.png", "text" => "Preus econòmics", "alt" => "Icona de preus"]
    ];

    $response->set("images", $images);

    // Imatges del slider de la pàgina principal
    $slider = [
        [
            "imatge" => "bicicleta.png",
            "alt" => "Mobilitat sostenible"
        ],
        [
            "imatge" => "frontPage/portada2.png",
            "alt" => "Bicicletes Volteta"
        ],
        [
            "imatge" => "frontPage/portada3.jpg",
            "alt" => "Bicicleta a la natura"
        ],
        [
            "imatge" => "frontPage/portada4.png",
            "alt" => "Bicicleta a la natura"
        ]
    ];

    $response->set("slider", $slider);

    // Agafem els punts d'interès de la base de dades
    $pointsModel = $container->PointsOfInterest();

    $points = $pointsModel->getAll();

    // Enviem les dades a la vista
    $response->set("points", $points);
    
    // Carreguem la pàgina principal
    $response->setTemplate("index.php");

    return $response;
}