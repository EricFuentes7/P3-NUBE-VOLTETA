<?php

function ctrlRates(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    $rates = [
        [
            "duration" => "1 hora",
            "price" => 5,
            "description" => "Ideal per a un recorregut curt",
            "icon" => "ecoBike.png",
            "alt" => "Icona de bicicleta per al lloguer d'1 hora",
            "featured" => false
        ],
        [
            "duration" => "1 dia",
            "price" => 15,
            "description" => "La millor opció per gaudir del dia",
            "icon" => "ecoBike.png",
            "alt" => "Icona de bicicleta per al lloguer d'1 dia",
            "featured" => true
        ],
        [
            "duration" => "1 setmana",
            "price" => 75,
            "description" => "Perfecte per a llargues aventures",
            "icon" => "ecoBike.png",
            "alt" => "Icona de bicicleta per al lloguer d'1 setmana",
            "featured" => false
        ]
    ];

    $response->set("rates", $rates);
    $response->setTemplate("rates.php");

    return $response;
}