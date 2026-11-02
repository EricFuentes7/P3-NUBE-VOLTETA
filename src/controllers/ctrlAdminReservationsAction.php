<?php

function ctrlAdminReservationsAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Agafem el model de les reserves
    $model = $container->Reservations();

    // Recollim l'acció i l'id de la reserva que volem resoldre
    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $missatge = "";

    // Només es poden resoldre les reserves que estan pendents de cancel·lar
    if ($accio === "acceptar") {
        $model->changeStatus($id, "pendent_cancelacio", "cancelada");
        $missatge = "Cancel·lació acceptada.";
    } elseif ($accio === "rebutjar") {
        $model->changeStatus($id, "pendent_cancelacio", "confirmada");
        $missatge = "Cancel·lació rebutjada. La reserva continua confirmada.";
    }

    // Guardem el missatge i tornem al llistat de reserves
    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /?r=adminReservations");

    return $response;
}