<?php

function ctrlAdminReservations(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $estat = $request->getRaw(INPUT_GET, "estat") ?? "";
    $cerca = trim($request->getRaw(INPUT_GET, "cerca") ?? "");

    // Només acceptem els estats que existeixen
    if (!in_array($estat, ["confirmada", "pendent_cancelacio", "cancelada"])) {
        $estat = "";
    }

    $response->set("reserves", $container->Reservations()->getAll($estat, $cerca));
    $response->set("estat", $estat);
    $response->set("cerca", $cerca);

    $response->set("missatge", $request->get("SESSION", "missatge"));
    $response->unsetSession("missatge");

    $response->setTemplate("adminReservations.php");

    return $response;
}
