<?php

function ctrlAdminUsersAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $model = $container->Users();

    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $meuId = (int) $request->get("SESSION", "user_id");
    $missatge = "";

    if ($id === $meuId) {
        $missatge = "No pots modificar el teu propi usuari.";
    } elseif ($accio === "rol") {

        $rol = $request->getRaw(INPUT_POST, "rol") ?? "";

        if (in_array($rol, ["usuari", "admin"])) {
            $model->setRole($id, $rol);
            $missatge = "Rol actualitzat.";
        }

    } elseif ($accio === "eliminar") {

        if ($model->hasReservations($id)) {
            $missatge = "No es pot eliminar: l'usuari té reserves.";
        } else {
            $model->delete($id);
            $missatge = "Usuari eliminat.";
        }
    }

    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /public/?r=adminUsers");

    return $response;
}