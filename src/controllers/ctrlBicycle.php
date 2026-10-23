
<?php

function ctrlBicycle(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Obtenim totes les bicicletes de la base de dades
    $bicicletes = $container->Bicycles()->getAll();

    // Recollim els checkbox seleccionats
    $tipus = $_GET['tipus'] ?? [];
    $estats = $_GET['estat'] ?? [];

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

    // Carreguem la vista
    $response->setTemplate("bicycle.php");

    return $response;
}
