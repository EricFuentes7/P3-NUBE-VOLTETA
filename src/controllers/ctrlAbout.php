<?php

function ctrlAbout(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $values = [
        [
            "icon"  => "leaf.svg",
            "alt"   => "Icona d'una fulla",
            "title" => "Mobilitat sostenible",
            "text"  => "Reduïm les emissions de CO₂ amb cada trajecte que fas en bicicleta."
        ],
        [
            "icon"  => "heart.svg",
            "alt"   => "Icona d'un cor",
            "title" => "Salut i benestar",
            "text"  => "Pedalar és una manera fàcil de mantenir-se actiu i cuidar-se cada dia."
        ],
        [
            "icon"  => "community.svg",
            "alt"   => "Icona de persones",
            "title" => "Comunitat",
            "text"  => "Fem una ciutat més connectada, amb més espai per a les persones."
        ]
    ];

    $response->set("values", $values);
    $response->setTemplate("about.php");

    return $response;
}
