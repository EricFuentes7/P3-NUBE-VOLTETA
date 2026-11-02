<?php

function ctrlAdminBicyclesAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $model = $container->Bicycles();

    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT); // Guardem l'id perquè sapiguem quina bicicleta volem modificar o eliminar
    $estatsValids = ["disponible", "llogada", "avariada"];
    $missatge = "";

    if ($accio === "crear" || $accio === "editar") {

        // Recollim les dades del formulari i traiem els espais
        $dades = [
            "nom"            => trim($request->getRaw(INPUT_POST, "nom") ?? ""),
            "marca"          => trim($request->getRaw(INPUT_POST, "marca") ?? ""),
            "tipo"           => trim($request->getRaw(INPUT_POST, "tipo") ?? ""),
            "descripcio"     => trim($request->getRaw(INPUT_POST, "descripcio") ?? ""),
            "talla"          => trim($request->getRaw(INPUT_POST, "talla") ?? ""),
            "color"          => trim($request->getRaw(INPUT_POST, "color") ?? ""),
            "preu_hora"      => $request->get(INPUT_POST, "preu_hora", FILTER_VALIDATE_FLOAT),
            "imatge"         => $request->getRaw(INPUT_POST, "imatge") ?? "",
            "disponibilitat" => $request->getRaw(INPUT_POST, "disponibilitat") ?? "",
        ];

        // Comprovem que les dades siguin correctes abans de guardar-les
        if ($dades["nom"] === "" || $dades["marca"] === "" || $dades["tipo"] === "") {
            $missatge = "El nom, la marca i el tipus són obligatoris.";
        } elseif ($dades["preu_hora"] === false || $dades["preu_hora"] === null || $dades["preu_hora"] < 0) {
            $missatge = "El preu per hora ha de ser un número positiu.";
        } elseif (!in_array($dades["disponibilitat"], $estatsValids)) {
            $missatge = "L'estat de la bicicleta no és vàlid.";
        } elseif (!in_array($dades["imatge"], $model->getImages())) {
            $missatge = "Has d'escollir una imatge de la llista.";
        } elseif ($accio === "crear") {
            $model->insert($dades);
            $missatge = "Bicicleta creada correctament.";
        } else {
            $model->update($id, $dades);
            $missatge = "Bicicleta actualitzada correctament.";
        }

    } elseif ($accio === "estat") {

        $estat = $request->getRaw(INPUT_POST, "estat") ?? "";

        // Només canviem l'estat si és un dels que tenim permesos
        if (in_array($estat, $estatsValids)) {
            $model->setStatus($id, $estat);
            $missatge = "Estat de la bicicleta actualitzat.";
        }

    } elseif ($accio === "eliminar") {

        // Abans d'eliminar-la comprovem que no tingui reserves ni reparacions
        if ($model->hasRelations($id)) {
            $missatge = "No es pot eliminar: té reserves o reparacions. Marca-la com a avariada.";
        } else {
            $model->delete($id);
            $missatge = "Bicicleta eliminada.";
        }
    }

    // Guardem el missatge a la sessió per poder mostrar-lo després de redirigir
    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /?r=adminBicycles");

    return $response;
}
