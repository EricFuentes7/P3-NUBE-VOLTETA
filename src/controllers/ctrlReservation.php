<?php

function ctrlReservation(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {

    $id = $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if (!$id)
    {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    $bici = $container->Bicycles()->getById($id);

    if (!$bici || $bici['disponibilitat'] !== 'disponible')
    {
        $response->redirect("Location: /public/?r=bicycle");
        return $response;
    }

    $response->set("bici", $bici);

    $response->set("rates", $container->Rates()->getAll());

    $response->set("error", $request->get("SESSION", "error"));
    $response->unsetSession("error");

    $response->setTemplate("reservation.php");

    return $response;
}