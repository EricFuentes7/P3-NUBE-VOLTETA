<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial de lloguers - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/rentalHistory.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="historial-main">

    <h1>El meu historial de lloguers</h1>
    <p>Consulta totes les teves reserves passades i futures</p>

    <!-- FILTRES -->
    <div class="filtres-historial">

        <a href="/public/?r=rentalHistory&filtre=totes"
           class="<?= $filtre == 'totes' ? 'actiu' : '' ?>">
            Totes
        </a>

        <a href="/public/?r=rentalHistory&filtre=futures"
           class="<?= $filtre == 'futures' ? 'actiu' : '' ?>">
            Futures
        </a>

        <a href="/public/?r=rentalHistory&filtre=passades"
           class="<?= $filtre == 'passades' ? 'actiu' : '' ?>">
            Passades
        </a>

    </div>

    <!-- RESERVES -->
    <section class="llista-reserves">

        <?php if (empty($reserves)) { ?>
            <p class="sense-reserves">
                No tens reserves en aquesta categoria.
            </p>
        <?php } ?>

        <?php foreach ($reserves as $reserva) { ?>

            <?php
                $inici = new DateTime($reserva['data_inici']);
                $final = new DateTime($reserva['data_final']);
                $ara = new DateTime();

                // Calculem l'estat segons la data
                if ($inici > $ara) {
                    $estat = "Futura";
                } elseif ($final <= $ara) {
                    $estat = "Passada";
                } else {
                    $estat = "En curs";
                }

                // Calculem la durada en hores
                $hores = ($final->getTimestamp() - $inici->getTimestamp()) / 3600;
            ?>

            <article class="reserva-card">

                <img src="/public/Images/bicycle/<?= htmlspecialchars($reserva['imatge']) ?>"
                     alt="<?= htmlspecialchars($reserva['nom']) ?>">

                <div class="reserva-info">

                    <h2><?= htmlspecialchars($reserva['nom']) ?></h2>

                    <p>
                        <?= $inici->format('d/m/Y') ?>
                        &nbsp;
                        <?= $inici->format('H:i') ?>
                        -
                        <?= $hores ?> h
                    </p>

                </div>

                <span class="estat-reserva <?= strtolower(str_replace(' ', '-', $estat)) ?>">
                    <?= $estat ?>
                </span>

                <details class="detalls-reserva">

                    <summary>Veure detalls &gt;</summary>

                    <div class="contingut-detalls">

                        <p>
                            <strong>Data inici:</strong>
                            <?= $inici->format('d/m/Y H:i') ?>
                        </p>

                        <p>
                            <strong>Data final:</strong>
                            <?= $final->format('d/m/Y H:i') ?>
                        </p>

                        <p>
                            <strong>Preu total:</strong>
                            <?= number_format($reserva['preu_total'], 2, ',', '.') ?> €
                        </p>

                        <p>
                            <strong>Estat:</strong>
                            <?= htmlspecialchars($reserva['estat']) ?>
                        </p>

                    </div>

                </details>

            </article>

        <?php } ?>

    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
