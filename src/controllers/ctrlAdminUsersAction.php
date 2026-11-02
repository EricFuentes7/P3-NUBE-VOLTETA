<?php

function ctrlAdminUsersAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Agafem el model dels usuaris
    $model = $container->Users();

    // Recollim l'acció, l'usuari que volem modificar i el nostre id
    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $meuId = (int) $request->get("SESSION", "user_id");
    $missatge = "";

    // Evitem que l'administrador es pugui modificar o eliminar a ell mateix
    if ($id === $meuId) {
        $missatge = "No pots modificar el teu propi usuari.";
    } elseif ($accio === "rol") {

        // Comprovem que el rol sigui un dels dos permesos
        $rol = $request->getRaw(INPUT_POST, "rol") ?? "";

        if (in_array($rol, ["usuari", "admin"])) {
            // Actualitzem el rol a la base de dades
            $model->setRole($id, $rol);
            $missatge = "Rol actualitzat.";
        }

    } elseif ($accio === "eliminar") {

        // Abans d'eliminar l'usuari, comprovem que no tingui reserves
        if ($model->hasReservations($id)) {
            $missatge = "No es pot eliminar: l'usuari té reserves.";
        } else {
            // Si no en té, ja el podem eliminar
            $model->delete($id);
            $missatge = "Usuari eliminat.";
        }
    }

    // Guardem el missatge i tornem al llistat d'usuaris
    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /?r=adminUsers");

    return $response;
}