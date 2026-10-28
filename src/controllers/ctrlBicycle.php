<?php

function ctrlBicycle(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Obtenim totes les bicicletes de la base de dades
    $bicicletes = $container->Bicycles()->getAll();

    // Recollim els checkbox seleccionats (arriben com a arrays: tipus[] i estat[])
    $tipus = $request->getRaw(INPUT_GET, "tipus", FILTER_REQUIRE_ARRAY);
    $estats = $request->getRaw(INPUT_GET, "estat", FILTER_REQUIRE_ARRAY);

    // Si no n'hi ha cap de marcat no retorna un array: ho convertim en una llista buida
    if (!is_array($tipus)) {
        $tipus = [];
    }
    if (!is_array($estats)) {
        $estats = [];
    }

    // Guardem només les bicicletes que compleixen els filtres
    $bicicletesFiltrades = [];

    foreach ($bicicletes as $bici) {

        // Les bicicletes avariades no es mostren mai
        if ($bici['disponibilitat'] === 'avariada') {
            continue;
        }

        // Comprovem el tipus
        if (!empty($tipus) && !in_array($bici['tipo'], $tipus)) {
            continue;
        }

        // Comprovem l'estat
        if (!empty($estats) && !in_array($bici['disponibilitat'], $estats)) {
            continue;
        }

        // Si compleix les condicions, la guardem
        $bicicletesFiltrades[] = $bici;
    }

    // Enviem les bicicletes filtrades a la vista
    $response->set("bicicletes", $bicicletesFiltrades);

    // La vista els necessita per deixar marcats els checkbox (abans els llegia de $_GET)
    $response->set("tipus", $tipus);
    $response->set("estats", $estats);

    // Carreguem la vista
    $response->setTemplate("bicycle.php");

    return $response;
}