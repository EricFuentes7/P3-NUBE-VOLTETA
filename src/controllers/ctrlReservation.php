<?php

function ctrlReservation(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    // Recuperem l'id de la bicicleta que hem seleccionat
    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);

    // Si l'id no és vàlid, tornem al llistat de bicicletes
    if (!$id)
    {
        $response->redirect("Location: /?r=bicycle");
        return $response;
    }

    // Busquem la bicicleta per comprovar que existeix i que està disponible
    $bici = $container->Bicycles()->getById($id);

    if (!$bici || $bici['disponibilitat'] !== 'disponible')
    {
        $response->redirect("Location: /?r=bicycle");
        return $response;
    }

    $response->set("bici", $bici);

    $response->set("rates", $container->Rates()->getAll());

    $response->set("error", $request->get("SESSION", "error"));
    $response->unsetSession("error");

    $response->setTemplate("reservation.php");

    return $response;
}