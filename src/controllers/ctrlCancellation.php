<?php

function ctrlCancellation(\Emeset\Request $request, \Emeset\Response $response, Container $container): \Emeset\Response {

    // Usuari que ha iniciat sessió
    $idUsuari = $request->get("SESSION", "user_id");

    // Agafem l'ID de la reserva
    $idReserva = $_POST['id_reserva'] ?? $_GET['id'] ?? null;

    if (!$idUsuari || !$idReserva || !ctype_digit((string)$idReserva)) {
        $response->redirect("Location: /public/?r=rentalHistory");
        return $response;
    }

    // Busquem la reserva
    $reserva = $container->Cancellation()->getById($idReserva, $idUsuari);

    if (!$reserva) {
        $response->redirect("Location: /public/?r=rentalHistory");
        return $response;
    }

    $error = "";

    // Comprovem que encara es pugui cancel·lar
    if (strtotime($reserva['data_inici']) <= time()
        || $reserva['estat'] != 'confirmada') {
        $error = "Aquesta reserva no es pot cancel·lar.";
    }

    // Si l'usuari confirma la cancel·lació
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $error == "") {

        $motiu = trim($_POST['motiu'] ?? '');
        $token = $_POST['token'] ?? '';

        if ($token == '' || !hash_equals($_SESSION['cancel_token'] ?? '', $token)) {
            $error = "Formulari no vàlid.";
        } elseif ($motiu == '' || strlen($motiu) > 300) {
            $error = "Escriu un motiu de màxim 300 caràcters.";
        } else {

            try {
                $container->Cancellation()->guardar($idReserva, $motiu);

                // Tornem a l'historial
                unset($_SESSION['cancel_token']);

                $response->redirect("Location: /public/?r=rentalHistory");
                return $response;

            } catch (\PDOException $e) {
                $error = "No s'ha pogut guardar. Potser ja has fet aquesta sol·licitud.";
            }
        }
    }

    // Protegim el formulari
    if (empty($_SESSION['cancel_token'])) {
        $_SESSION['cancel_token'] = bin2hex(random_bytes(32));
    }

    // Enviem les dades a la vista
    $response->set("reserva", $reserva);
    $response->set("error", $error);
    $response->set("token", $_SESSION['cancel_token']);

    $response->setTemplate("cancellation.php");

    return $response;
}
