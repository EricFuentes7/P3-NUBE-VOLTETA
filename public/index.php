<?php

 include "../src/config.php";
 include "../src/controllers/ctrlIndex.php";
 include "../src/controllers/ctrlJson.php";
 include "../src/controllers/ctrlAbout.php";
 include "../src/controllers/ctrlSignUp.php";
 include "../src/controllers/ctrlGallery.php";
 include "../src/controllers/ctrlPolicy.php";
 include "../src/controllers/ctrlRates.php";
 include "../src/controllers/ctrlSignIn.php";
 include "../src/controllers/ctrlLegal.php";
 include "../src/controllers/ctrlBicycle.php";
 include "../src/controllers/ctrlReservation.php";
 include "../src/controllers/ctrlSaveReservation.php";
 include "../src/controllers/ctrlLogout.php";
 include "../src/controllers/ctrlRentalHistory.php";
 include "../src/controllers/ctrlProfile.php";
 include "../src/controllers/ctrlCancellation.php";
 include "../src/controllers/ctrlRating.php";
 include "../src/controllers/ctrlAdminBicycles.php";
 include "../src/controllers/ctrlAdminBicyclesAction.php";
 include "../src/controllers/ctrlAdminReservations.php";
 include "../src/controllers/ctrlAdminReservationsAction.php";
 include "../src/controllers/ctrlAdminComments.php";
 include "../src/controllers/ctrlAdminCommentsAction.php";
 include "../src/controllers/ctrlAdminUsers.php";
 include "../src/controllers/ctrlAdminUsersAction.php";
 include "../src/controllers/ctrlCarbonFootprint.php";
 include "../src/controllers/ctrlApiBroken.php";
 include "../src/controllers/ctrlApiStock.php";
 include "../src/controllers/ctrlApiRepair.php";

 include "../src/controllers/ctrlReportIncidence.php";
 include "../src/controllers/ctrlAdminIncidences.php";


 // Models
 include "../src/Models/Db.php";
 include "../src/Models/Rates.php";
 include "../src/Models/Bicycles.php";
 include "../src/Models/SignIn.php";
 include "../src/Models/SignUp.php";
 include "../src/Models/Reservations.php";
 include "../src/Models/RentalHistory.php";
 include "../src/Models/Profile.php";
 include "../src/Models/Cancellation.php";
 include "../src/Models/Rating.php";
 include "../src/Models/Users.php";
 include "../src/Models/PointsOfInterest.php";
 include "../src/Models/Incidence.php";

 //Middleware
 include "../src/middleware/auth.php";
 include "../src/middleware/admin.php";


 include "../src/Emeset/Container.php";
 include "../src/Emeset/Request.php";
 include "../src/Emeset/Response.php";
 include "../src/Container.php";

 $request = new \Emeset\Request();
 $response = new \Emeset\Response();
 $container = new Container($config);

 $r = $request->get("INPUT_REQUEST", "r") ?? '';
 
if($r == "") $response = ctrlIndex($request, $response, $container);

elseif($r == "json") $response = ctrlJson($request, $response, $container);

elseif ($r == "about") $response = ctrlAbout($request, $response, $container);

elseif ($r == "signUp") $response = ctrlSignUp($request, $response, $container);

elseif ($r == "gallery") $response = ctrlGallery($request, $response, $container);

elseif ($r == "policy") $response = ctrlPolicy($request, $response, $container);

elseif ($r == "rates") $response = ctrlRates($request, $response, $container);

elseif ($r == "signIn") $response = ctrlSignIn($request, $response, $container);

elseif ($r == "legal") $response = ctrlLegal($request, $response, $container);

elseif ($r == "bicycle") $response = ctrlBicycle($request, $response, $container);

elseif ($r == "carbonFootprint") $response = ctrlcarbonFootprint($request, $response, $container);

elseif ($r == "reservation") {$response = auth($request, $response,$container,'ctrlReservation');}

elseif ($r == "saveReservation") $response = ctrlSaveReservation($request, $response, $container);

elseif($r == "logout") $response = ctrlLogout($request, $response, $container);

elseif ($r == "rentalHistory") {$response = auth($request, $response,$container,'ctrlRentalHistory');}

elseif($r == "profile") {$response = auth($request, $response, $container,'ctrlProfile');}

elseif($r == "cancellation") {$response = auth($request, $response, $container,'ctrlCancellation');}

elseif($r == "rating") {$response= auth($request, $response, $container, 'ctrlRating');}

elseif ($r == "adminBicycles") {$response = admin($request, $response, $container, 'ctrlAdminBicycles');}

elseif ($r == "adminBicyclesAction") {$response = admin($request, $response, $container, 'ctrlAdminBicyclesAction');}

elseif ($r == "adminReservations") {$response = admin($request, $response, $container, 'ctrlAdminReservations');}

elseif ($r == "adminReservationsAction") {$response = admin($request, $response, $container, 'ctrlAdminReservationsAction');}

elseif ($r == "adminComments") {$response = admin($request, $response, $container, 'ctrlAdminComments');}

elseif ($r == "adminCommentsAction") {$response = admin($request, $response, $container, 'ctrlAdminCommentsAction');}

elseif ($r == "adminUsers") {$response = admin($request, $response, $container, 'ctrlAdminUsers');}

elseif ($r == "adminIncident") {$response = admin($request, $response, $container, 'ctrlAdminIncident');}

elseif ($r == "adminUsersAction") {$response = admin($request, $response, $container, 'ctrlAdminUsersAction');}

elseif ($r == "api-broken") {$response = ctrlApiBroken($request, $response, $container);}

elseif ($r == "api-stock") $response = ctrlApiStock($request, $response, $container);

elseif ($r == "api-repair") $response = ctrlApiRepair($request, $response, $container);

elseif ($r == "reportIncidence"){
    $response = auth($request,$response,$container,'ctrlReportIncidence');
}

elseif ($r == "adminIncidences") { 
    $response = admin($request, $response, $container, 'ctrlAdminIncidences'); 
}


else echo "No existeix la ruta";

 // Enviem la resposta al client
 $response->execute();