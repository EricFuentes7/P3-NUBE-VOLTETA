<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reserva confirmada - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/saveReservation.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="done-main">

    <section class="done-card">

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
            <button
                type="button"
                class="done-btn boton-pdf"
                data-id="<?= (int) $reservation['id'] ?>"
                data-usuari="<?= htmlspecialchars($reservation['usuari_nom'] . ' ' . $reservation['usuari_cognoms']) ?>"
                data-bicicleta="<?= htmlspecialchars($reservation['bici_nom']) ?>"
                data-inici="<?= date('d/m/Y H:i', strtotime($reservation['data_inici'])) ?>"
                data-final="<?= date('d/m/Y H:i', strtotime($reservation['data_final'])) ?>"
                data-tarifa="<?= htmlspecialchars($reservation['tarifa_nom']) ?>"
                data-total="<?= number_format($reservation['preu_total'], 2, ',', '.') ?>"
            >
                Descarregar PDF
            </button>
        </div>

        <a href="/?r=bicycle" class="done-link">Tornar a les bicicletes</a>

    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="/js/saveReservation.js"></script>

</body>
</html>