<?php

function ctrlAdminReservations(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Recollim el filtre d'estat i el text que s'ha escrit al cercador
    $estat = $request->getRaw(INPUT_GET, "estat") ?? "";
    $cerca = trim($request->getRaw(INPUT_GET, "cerca") ?? "");

    // Només acceptem els estats que existeixen
    if (!in_array($estat, ["confirmada", "pendent_cancelacio", "cancelada"])) {
        $estat = "";
    }

    // Busquem les reserves aplicant els filtres seleccionats
    $response->set("reserves", $container->Reservations()->getAll($estat, $cerca));
    $response->set("estat", $estat);
    $response->set("cerca", $cerca);

    // Recuperem el missatge de l'acció anterior
    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    // Carreguem la vista de gestió de reserves
    $response->setTemplate("adminReservations.php");

    return $response;
}