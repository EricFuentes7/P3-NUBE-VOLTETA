<?php

function ctrlReportIncidence(\Emeset\Request $request, \Emeset\Response $response, \Container $container): \Emeset\Response
{
    $idBici = $request->get(INPUT_POST, "id_bici", FILTER_VALIDATE_INT) ?? $request->get(INPUT_GET, "id_bici", FILTER_VALIDATE_INT);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $tipus = $request->get(INPUT_POST, "tipus");
        $descripcio = $request->get(INPUT_POST, "descripcio");
        
        // Coger el usuario de la sesión (asegúrate de que el login lo guarda aquí)
        $idUsuari = $_SESSION['user_id'] ?? 1;

        if ($idBici && !empty($descripcio) && !empty($tipus)) {
            
            $descripcioFinal = "[" . $tipus . "] " . $descripcio;
            
            $incidenceModel = $container->Incidence(); 
            $guardado = $incidenceModel->create($idBici, $idUsuari, $descripcioFinal);

            if ($guardado) {
                // Si guarda bien, cambiamos el estado de la bici y redirigimos
                $bicycleModel = $container->Bicycles();
                $bicycleModel->setStatus($idBici, 'avariada');

                header("Location: ?r=rentalHistory&success=incidence_reported");
                exit;
            } else {
                // Si falla el INSERT (porque no existe la bici o el usuario)
                $response->set("error", "No s'ha pogut guardar. Comprova que la bicicleta i l'usuari existeixin.");
            }
        } else {
            $response->set("error", "Falten dades al formulari.");
        }
    }

    // Buscar el nombre de la bici para mostrarlo en la vista
    if ($idBici) {
        $bicycleModel = $container->Bicycles();
        $biciData = $bicycleModel->getById($idBici);
        if ($biciData) {
            $response->set("bicycleName", $biciData['nom']);
        }
    }

    $response->setTemplate("reportIncident.php");
    return $response;
}