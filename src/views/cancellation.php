<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/footer.css">
    <link rel="stylesheet" href="/public/css/cancellation.css">
    <title>Cancel·lar Reserva - Volteta</title>
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <div class="big-box">
        <div class="cancel-card">

            <div class="cancel-header">
                <span>⚠️</span>
                <h1>Cancelar reserva</h1>
            </div>

            <p class="cancel-text">Estàs segur que vols cancel·lar aquesta reserva?</p>

            <div class="bike-info">
                <img src="/public/Images/logo/logoReserva.png" alt="Bicicleta" class="bike-img">
                <div class="bike-details">
                    <!-- Treu l'ID i posa el nom -->
                    <h3><?php echo $reserva['nom_bicicleta']; ?></h3>
                    <p><strong>Data:</strong> <?php echo $reserva['data_inici']; ?> - <?php echo $reserva['data_final']; ?></p>
                    <p><strong>Preu total:</strong> <?php echo $reserva['preu_total']; ?> €</p>
                    <p class="motiu">Motiu de la cancel·lació: Sol·licitada per l'usuari</p>
                </div>
            </div>

            <div class="cancel-warning">
                La cancel·lació està subjecta a la validació de l'administrador
            </div>

            <div class="cancel-buttons">
                <a href="/public/?r=rentalHistory" class="btn-cancel">Tornar</a>

                <form action="/public/?r=cancellation&id=<?php echo $reserva['id']; ?>" method="POST" style="margin: 0;">
                    <button type="submit" class="btn-confirm">Sol·licitar cancel·lació</button>
                </form>
            </div>

        </div>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>

</html>