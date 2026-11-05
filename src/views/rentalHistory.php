<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial de lloguers - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem en aquesta pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/rentalHistory.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb les altres pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="historial-main">

    <h1>El meu historial de lloguers</h1>

    <p>Consulta totes les teves reserves passades i futures</p>

    <!-- Filtres per mostrar totes les reserves, les futures o les passades -->
    <div class="filtres-historial">

        <a href="/?r=rentalHistory&filtre=totes"
           class="<?= $filtre == 'totes' ? 'actiu' : '' ?>">
            Totes
        </a>

        <a href="/?r=rentalHistory&filtre=futures"
           class="<?= $filtre == 'futures' ? 'actiu' : '' ?>">
            Futures
        </a>

        <a href="/?r=rentalHistory&filtre=passades"
           class="<?= $filtre == 'passades' ? 'actiu' : '' ?>">
            Passades
        </a>

    </div>

    <!-- Llista on mostrem les reserves que ens ha passat el controlador -->
    <section class="llista-reserves">

        <!-- Si no tenim reserves amb el filtre seleccionat, mostrem un missatge -->
        <?php if (empty($reserves)) { ?>

            <p class="sense-reserves">
                No tens reserves en aquesta categoria.
            </p>

        <?php } ?>

        <!-- Recorrem totes les reserves de l'usuari -->
        <?php foreach ($reserves as $reserva) { ?>

            <?php
                // Convertim les dates de la reserva a objectes DateTime
                $inici = new DateTime($reserva['data_inici']);
                $final = new DateTime($reserva['data_final']);
                $ara = new DateTime();
                
                // Comprovo si avui és el dia de la reserva (zona incidencies)
                $esDiaReserva = (
                    $ara->format('Y-m-d') >= $inici->format('Y-m-d') &&
                    $ara->format('Y-m-d') <= $final->format('Y-m-d')
                );

                // Comparem les dates per saber si la reserva és futura, passada o en curs
                if ($inici > $ara) {
                    $estat = "Futura";
                } elseif ($final <= $ara) {
                    $estat = "Passada";
                } else {
                    $estat = "En curs";
                }

                // Calculem les hores que dura la reserva
                $hores = ($final->getTimestamp() -
                          $inici->getTimestamp()) / 3600;
            ?>

            <article class="reserva-card">

                <!-- Part superior de la targeta amb la informació principal -->
                <div class="reserva-resum">

                    <img
                        src="/Images/bicycle/<?= htmlspecialchars($reserva['imatge']) ?>"
                        alt="<?= htmlspecialchars($reserva['nom']) ?>"
                    >

                    <div class="reserva-info">

                        <h2><?= htmlspecialchars($reserva['nom']) ?></h2>

                        <!-- Mostrem la data, l'hora d'inici i la durada -->
                        <p>
                            <?= $inici->format('d/m/Y') ?>
                            &nbsp;
                            <?= $inici->format('H:i') ?>
                            -
                            <?= $hores ?> h
                        </p>

                    </div>

                    <!-- Mostrem si la reserva és futura, passada o en curs -->
                    <span class="estat-reserva <?= strtolower(str_replace(' ', '-', $estat)) ?>">
                        <?= $estat ?>
                    </span>

                </div>

                <!-- Apartat desplegable per consultar més informació de la reserva -->
                <details class="detalls-reserva">

                    <summary>Veure detalls</summary>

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
                            <strong>Estat de la reserva:</strong>
                            <?= htmlspecialchars($reserva['estat']) ?>
                        </p>

                        <!-- Botons per cancel·lar o valorar una reserva -->
                        <div class="botons-detalls">

                            <!-- Si la reserva és futura i està confirmada, permetem demanar la cancel·lació -->
                            <?php if (
                                $inici > $ara &&
                                $reserva['estat'] == 'confirmada'
                            ) { ?>

                                <a href="/?r=cancellation&id=<?= $reserva['id'] ?>">
                                    Cancel·lar reserva
                                </a>

                            <?php } ?>

                            <!-- Si la reserva ha acabat i no està cancel·lada, permetem valorar-la -->
                            <?php if (
                                $final <= $ara &&
                                $reserva['estat'] != 'cancelada'
                            ) { ?>

                                <a href="/?r=rating&id=<?= $reserva['id'] ?>">
                                    Valorar bicicleta
                                </a>

                            <?php } ?>

                         <!-- Ensenyem el botó d'incidències durant els dies de la reserva -->
                            <?php if (
                                $esDiaReserva &&
                                $reserva['estat'] == 'confirmada'
                            ) { ?>

                                <a href="/?r=reportIncidence&id_bici=<?= (int)$reserva['id_bici'] ?>">
                                    Comunicar incidència
                                </a>

                            <?php } ?>
                        </div>

                    </div>

                </details>

            </article>

        <?php } ?>

    </section>

</main>

<!-- Incloem el footer que utilitzem a tota la web -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
