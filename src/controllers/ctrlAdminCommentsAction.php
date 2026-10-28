<?php

function ctrlAdminCommentsAction(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{
    $model = $container->Rating();

    $accio = $request->getRaw(INPUT_POST, "accio");
    $id = (int) $request->get(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $missatge = "";

    if ($accio === "validar") {
        $model->setCommentStatus($id, "validat");
        $missatge = "Comentari validat.";
    } elseif ($accio === "rebutjar") {
        $model->setCommentStatus($id, "rebutjat");
        $missatge = "Comentari rebutjat.";
    }

    $response->setSession("missatge", $missatge);
    $response->redirect("Location: /public/?r=adminComments");

    return $response;
}
