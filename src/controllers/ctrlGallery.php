<?php

function ctrlGallery(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Imatges que es mostren a la galeria
    $images = [
        ["ambient" => "ambient1.jpg", "alt" => "Rellotge de bicicletes disponibles"],
        ["ambient" => "ambient5.jpg", "alt" => "Icona de reserva"],
        ["ambient" => "ambient2.jpg", "alt" => "Icona de sostenibilitat"],
        ["ambient" => "ambient4.jpg", "alt" => "Icona de preus"],
        ["ambient" => "ambient3.jpg", "alt" => "Icona de preus"],
        ["ambient" => "ambient6.jpg", "alt" => "Icona de preus"],
    ];

    // Les enviem a la vista i carreguem la plantilla
    $response->set("images", $images);

    $response->setTemplate("gallery.php");

    return $response;
}