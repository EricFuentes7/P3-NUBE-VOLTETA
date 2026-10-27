<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservar bicicleta - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/reservation.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="reserva-main">

    <!-- INFORMACIÓ DE LA BICICLETA -->
    <div class="detall-bicicleta">

        <div class="foto-bicicleta">
            <img
                src="/public/Images/bicycle/<?= htmlspecialchars($bici['imatge']) ?>"
                alt="<?= htmlspecialchars($bici['nom']) ?>"> <!-- ho utilitzem per seguretat, i aixi ens assegurem que el contingut q es motra es tracti com a text i no html-->
        </div>

        <div class="info-bicicleta">

            <h1><?= htmlspecialchars($bici['nom']) ?></h1>

            <p class="disponible">
                <?= htmlspecialchars(ucfirst($bici['disponibilitat'])) ?>
            </p>

            <h2><?= number_format($bici['preu_hora'], 2, ',', '.') ?> € / h</h2>

            <p><?= htmlspecialchars($bici['descripcio']) ?></p>

        </div>

        <div class="dades-bicicleta">

            <p>Tipus: <strong><?= htmlspecialchars($bici['tipo']) ?></strong></p>

            <p>Talla: <strong><?= htmlspecialchars($bici['talla']) ?></strong></p>

            <p>Color: <strong><?= htmlspecialchars($bici['color']) ?></strong></p>

        </div>

    </div>

    <!-- FORMULARI DE RESERVA -->
    <div class="reserva-formulari">

        <h2>Reservar bicicleta</h2>

        <?php if (!empty($error)) { ?>
            <p class="reserva-error"><?= htmlspecialchars($error) ?></p>
        <?php } ?>

        <form method="POST" action="/public/?r=saveReservation">

            <input type="hidden" name="id_bici"
                   value="<?= (int)$bici['id'] ?>"> <!--formulari ocult per quan enviem la id de la bici -->

            <div class="reserva-camps">

                <div>
                    <label for="data">Data</label>
                    <input type="date" id="data" name="data" min="<?= date('Y-m-d') ?>" required>
                </div>

                <div>
                    <label for="hora">Hora</label>
                    <input type="time" id="hora" name="hora" required>
                </div>

                <div>
                    <label for="id_tarifa">Tarifa</label>
                    <select id="id_tarifa" name="id_tarifa" required>
                        <?php foreach ($rates as $rate) { ?>
                            <option value="<?= (int) $rate['id'] ?>">
                                <?= htmlspecialchars($rate['nom']) ?> - <?= number_format($rate['preu'], 2, ',', '.') ?> €
                            </option>
                        <?php } ?>
                    </select>
                </div>

            </div>

            <button type="submit">Confirmar reserva</button>

        </form>

    </div>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>