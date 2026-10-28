<?php

function ctrlAdminReservationsAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $model = $container->Reservations();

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

    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /public/?r=adminReservations");

    return $response;
}
