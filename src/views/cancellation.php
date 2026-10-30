<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <link rel="stylesheet" href="/css/cancellation.css">

    <title>Cancel·lar Reserva - Volteta</title>
</head>

<body>

    <!-- Incloem el header que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <div class="big-box">
        <div class="cancel-card">

            <!-- Mostrem el títol i la icona d'avís de cancel·lació -->
            <div class="cancel-header">
                <span>⚠️</span>
                <h1>Cancelar reserva</h1>
            </div>

            <p class="cancel-text">Estàs segur que vols cancel·lar aquesta reserva?</p>

            <!-- Mostrem les dades de la reserva que l'usuari vol cancel·lar -->
            <div class="bike-info">

                <img src="/Images/logo/logoReserva.png" alt="Bicicleta" class="bike-img">

                <div class="bike-details">

                    <!-- Mostrem el nom de la bicicleta en lloc del seu ID -->
                    <h3><?php echo $reserva['nom_bicicleta']; ?></h3>

                    <!-- Mostrem les dates i el preu total de la reserva -->
                    <p><strong>Data:</strong> <?php echo $reserva['data_inici']; ?> - <?php echo $reserva['data_final']; ?></p>
                    <p><strong>Preu total:</strong> <?php echo $reserva['preu_total']; ?> €</p>

                    <p class="motiu">Motiu de la cancel·lació: Sol·licitada per l'usuari</p>
                </div>
            </div>

            <!-- Avisem que la cancel·lació necessita l'aprovació de l'administrador -->
            <div class="cancel-warning">
                La cancel·lació està subjecta a la validació de l'administrador
            </div>

            <div class="cancel-buttons">

                <!-- Tornem a l'historial sense sol·licitar la cancel·lació -->
                <a href="/?r=rentalHistory" class="btn-cancel">Tornar</a>

                <!-- Enviem la sol·licitud de cancel·lació amb POST -->
                <form action="/?r=cancellation&id=<?php echo $reserva['id']; ?>" method="POST" style="margin: 0;">

                    <button type="submit" class="btn-confirm">
                        Sol·licitar cancel·lació
                    </button>

                </form>

            </div>

        </div>
    </div>

    <!-- Incloem el footer que utilitzem a tota la web -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
