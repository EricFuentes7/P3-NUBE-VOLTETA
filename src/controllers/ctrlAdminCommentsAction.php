<?php

function ctrlAdminCommentsAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    // Agafem el model per poder modificar l'estat dels comentaris
    $model = $container->Rating();

    // Recollim l'acció i l'id del comentari que volem modificar
    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $missatge = "";

    // Si l'administrador valida el comentari, el marquem com a validat
    if ($accio === "validar") {
        $model->setCommentStatus($id, "validat");
        $missatge = "Comentari validat.";
    // Si el rebutja, el marquem com a rebutjat
    } elseif ($accio === "rebutjar") {
        $model->setCommentStatus($id, "rebutjat");
        $missatge = "Comentari rebutjat.";
    }

    // Guardem el missatge per mostrar-lo després de tornar a la pàgina
    $response->setSession("missatge", $missatge);
    // Tornem al llistat de comentaris
    $response->redirect("Location: /?r=adminComments");

    return $response;
}