<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reserva confirmada - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/saveReservation.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="done-main">

    <section class="done-card" id="reserva"
             data-id="<?= (int) $reservation['id'] ?>"
             data-usuari="<?= htmlspecialchars($reservation['usuari_nom'] . ' ' . $reservation['usuari_cognoms']) ?>"
             data-bici="<?= htmlspecialchars($reservation['bici_nom']) ?>"
             data-inici="<?= htmlspecialchars($reservation['data_inici']) ?>"
             data-final="<?= htmlspecialchars($reservation['data_final']) ?>"
             data-tarifa="<?= htmlspecialchars($reservation['tarifa_nom']) ?>"
             data-preu="<?= htmlspecialchars($reservation['preu_total']) ?>">

        <p class="done-icon" aria-hidden="true">&#10003;</p>

        <h1>Reserva confirmada!</h1>
        <p>La teva bicicleta ha estat reservada correctament.</p>

        <dl class="done-data">
            <dt>Bicicleta</dt>
            <dd><?= htmlspecialchars($reservation['bici_nom']) ?></dd>

            <dt>Data</dt>
            <dd><?= date('d/m/Y', strtotime($reservation['data_inici'])) ?></dd>

            <dt>Hora</dt>
            <dd><?= date('H:i', strtotime($reservation['data_inici'])) ?></dd>

            <dt>Durada</dt>
            <dd><?= htmlspecialchars($reservation['tarifa_nom']) ?></dd>

            <dt>Import</dt>
            <dd><?= number_format($reservation['preu_total'], 2, ',', '.') ?> €</dd>
        </dl>

        <div class="done-actions">
            <button type="button" id="btnPdf" class="done-btn">Descarregar PDF</button>
            <button type="button" id="btnIcs" class="done-btn done-btn-outline">Afegir al calendari (ICS)</button>
        </div>

        <a href="/public/?r=bicycle" class="done-link">Tornar a les bicicletes</a>

    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="/public/js/saveReservation.js"></script>

</body>
</html>
