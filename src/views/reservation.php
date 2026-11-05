<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservar bicicleta - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem a la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/reservation.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="reserva-main">

    <!-- Mostrem tota la informació de la bicicleta que volem reservar -->
    <div class="detall-bicicleta">

        <div class="foto-bicicleta">
            <img id="bici-img"
                 src="/Images/bicycle/<?= htmlspecialchars($bici['imatge']) ?>"
                 alt="<?= htmlspecialchars($bici['nom']) ?>">
        </div>

        <div class="info-bicicleta">
            <h1 id="bici-nom"><?= htmlspecialchars($bici['nom']) ?></h1>

            <p class="disponible">
                <?= htmlspecialchars(ucfirst($bici['disponibilitat'])) ?>
            </p>

            <h2 id="bici-preu"><?= number_format($bici['preu_hora'], 2, ',', '.') ?> € / h</h2>

            <p id="bici-descripcio"><?= htmlspecialchars($bici['descripcio']) ?></p>

            <!-- Desplegable amb les bicicletes disponibles (es carrega des de l'API) -->
            <label for="bici-select">Canvia de bicicleta</label>
            <select id="bici-select"></select>
        </div>

        <div class="dades-bicicleta">
            <p>Tipus: <strong id="bici-tipus"><?= htmlspecialchars($bici['tipo']) ?></strong></p>
            <p>Talla: <strong id="bici-talla"><?= htmlspecialchars($bici['talla']) ?></strong></p>
            <p>Color: <strong id="bici-color"><?= htmlspecialchars($bici['color']) ?></strong></p>
        </div>
    </div>

    <!-- Formulari per escollir el dia, l'hora i la tarifa de la reserva -->
    <div class="reserva-formulari">

        <h2>Reservar bicicleta</h2>

        <!-- Si hi ha algun error en fer la reserva, el mostrem -->
        <?php if (!empty($error)) { ?>
            <p class="reserva-error"><?= htmlspecialchars($error) ?></p>
        <?php } ?>

        <!-- Enviem les dades al controlador que guarda la reserva -->
        <form method="POST" action="/?r=saveReservation">

            <!-- Enviem l'ID de la bicicleta que volem reservar -->
            <input type="hidden" name="id_bici" id="id_bici"
                   value="<?= (int)$bici['id'] ?>">

            <div class="reserva-camps">

                <!-- Seleccionem el dia de la reserva, sense permetre dates anteriors a avui -->
                <div>
                    <label for="data">Data</label>
                    <input type="date" id="data" name="data" min="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- Seleccionem l'hora en què volem començar el lloguer -->
                <div>
                    <label for="hora">Hora</label>
                    <input type="time" id="hora" name="hora" required>
                </div>

                <!-- Mostrem les tarifes que ens passa el controlador -->
                <div>
                    <label for="id_tarifa">Tarifa</label>

                    <select id="id_tarifa" name="id_tarifa" required>

                        <!-- Creem una opció per cada tarifa amb el seu preu -->
                        <?php foreach ($rates as $rate) { ?>

                            <option value="<?= (int) $rate['id'] ?>">
                                <?= htmlspecialchars($rate['nom']) ?> - <?= number_format($rate['preu'], 2, ',', '.') ?> €
                            </option>

                        <?php } ?>

                    </select>
                </div>

            </div>

            <!-- Confirmem i enviem la reserva amb les dades seleccionades -->
            <button type="submit">Confirmar reserva</button>

        </form>

    </div>

</main>

<!-- Incloem el footer que utilitzem a tota la web -->
<?php include __DIR__ . '/components/footer.php'; ?>

<script src="/js/reservation.js"></script>

</body>
</html>
