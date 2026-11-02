<?php

function ctrlSaveReservation(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Agafem l'id de l'usuari connectat per associar-li la reserva
    $userId = (int) $request->get("SESSION", "user_id");

    // Agafem el model que s'encarrega de gestionar les reserves
    $reservationsModel = $container->Reservations();

    // Si arriba el formulari, vol dir que volem crear una reserva
    if ($request->has(INPUT_POST, "id_bici")) 
    {

        // Recollim les dades que ha introduït l'usuari
        $bikeId = (int) $request->get(INPUT_POST, "id_bici", FILTER_VALIDATE_INT);
        $rateId = (int) $request->get(INPUT_POST, "id_tarifa", FILTER_VALIDATE_INT);
        $date = $request->getRaw(INPUT_POST, "data") ?? "";
        $time = $request->getRaw(INPUT_POST, "hora") ?? "";

        // Recuperem la bicicleta i la tarifa seleccionades
        $bike = $container->Bicycles()->getById($bikeId);
        $rate = $container->Rates()->getById($rateId);

        // Ajuntem la data i l'hora per crear la data d'inici de la reserva
        $start = DateTime::createFromFormat("Y-m-d H:i", $date . " " . $time);

        // Inicialitzem el missatge d'error i l'id de la reserva
        $error = "";
        $reservationId = 0;

        // Comprovem que la bicicleta existeixi i estigui disponible
        if (!$bike || $bike["disponibilitat"] !== "disponible") 
        {
            $error = "La bicicleta no està disponible.";
        } 
        elseif (!$rate) 
        {
            $error = "Has d'escollir una tarifa vàlida.";
        } 
        elseif (!$start) 
        {
            $error = "La data o l'hora no són vàlides.";
        } 
        elseif ($start < new DateTime()) 
        {
            $error = "No pots fer una reserva en el passat.";
        }
        else {
            $end = clone $start;
            $end->modify("+" . (int) round($rate["tempsUtilitat"] * 60) . " minutes");

            $startText = $start->format("Y-m-d H:i:s");
            $endText = $end->format("Y-m-d H:i:s");

            if (!$reservationsModel->isBikeFree($bikeId, $startText, $endText))
            {
                $error = "La bicicleta ja està reservada en aquest horari.";
            }
            else 
            {
            
                $reservationId = $reservationsModel->add($userId, $bikeId, $rateId, $startText, $endText, $rate["preu"]);

                if ($reservationId === 0) 
                {
                    $error = "No s'ha pogut desar la reserva. Torna-ho a provar.";
                }
            }
        }

        // Si hi ha algun error, el guardem per mostrar-lo al formulari
        if ($error !== "") 
        {
            $response->setSession("error", $error);
            $response->redirect("Location: /?r=reservation&id=" . $bikeId);
        } 
        else 
        {
            $response->redirect("Location: /?r=saveReservation&id=" . $reservationId);
        }

        return $response;
    }


    $id = (int) $request->get(INPUT_GET, "id", FILTER_VALIDATE_INT);
    $reservation = $reservationsModel->getById($id);

    if (!$reservation || (int) $reservation["id_usuari"] !== $userId) 
    {
        $response->redirect("Location: /?r=bicycle");
        return $response;
    }

    $response->set("reservation", $reservation);
    $response->setTemplate("saveReservation.php");

    return $response;
}