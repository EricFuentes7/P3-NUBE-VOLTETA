<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reserva confirmada - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/saveReservation.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb les altres pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="done-main">

    <!-- Targeta que mostrem quan la reserva s'ha fet correctament -->
    <section class="done-card">

        <!-- Icona de confirmació -->
        <p class="done-icon" aria-hidden="true">&#10003;</p>

        <h1>Reserva confirmada!</h1>
        <p>La teva bicicleta ha estat reservada correctament.</p>

        <!-- Mostrem les dades de la reserva que ens ha passat el controlador -->
        <dl class="done-data">

            <dt>Bicicleta</dt>
            <dd><?= htmlspecialchars($reservation['bici_nom']) ?></dd>

            <!-- Donem format a la data i hora de la reserva -->
            <dt>Data</dt>
            <dd><?= date('d/m/Y', strtotime($reservation['data_inici'])) ?></dd>

            <dt>Hora</dt>
            <dd><?= date('H:i', strtotime($reservation['data_inici'])) ?></dd>

            <dt>Durada</dt>
            <dd><?= htmlspecialchars($reservation['tarifa_nom']) ?></dd>

            <!-- Mostrem el preu total amb dos decimals -->
            <dt>Import</dt>
            <dd><?= number_format($reservation['preu_total'], 2, ',', '.') ?> €</dd>

        </dl>

        <div class="done-actions">

            <!-- Guardem les dades de la reserva al botó per poder generar el PDF -->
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

        <!-- Enllaç per tornar al catàleg de bicicletes -->
        <a href="/?r=bicycle" class="done-link">Tornar a les bicicletes</a>

    </section>

</main>

<!-- Incloem el footer que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/footer.php'; ?>

<!-- Carreguem la llibreria jsPDF per poder generar el PDF de la reserva -->
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>

<!-- Carreguem el nostre JavaScript que gestiona el botó de descarregar PDF -->
<script src="/js/saveReservation.js"></script>

</body>
</html>
