<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Bicicletes - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/bicycle.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que utilitzem a tota la web -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="bicicletes-main">

    <h1>Bicicletes disponibles</h1>
    <p>Troba la bicicleta perfecta per a tu</p>

    <div class="bicicletes-layout">

        <!-- Formulari per filtrar les bicicletes segons el tipus -->
        <aside class="filtres">
            <form method="GET" action="/">

                <!-- Indiquem que volem continuar a la pàgina de bicicletes -->
                <input type="hidden" name="r" value="bicycle">

                <h2>Tipus</h2>

                <!-- Mantenim marcats els filtres que ha seleccionat l'usuari -->
                <label>
                    <input type="checkbox" name="tipus[]" value="Ciutat"
                        <?= in_array('Ciutat', $_GET['tipus'] ?? []) ? 'checked' : '' ?>>
                    Ciutat
                </label>

                <label>
                    <input type="checkbox" name="tipus[]" value="Muntanya"
                        <?= in_array('Muntanya', $_GET['tipus'] ?? []) ? 'checked' : '' ?>>
                    Muntanya
                </label>

                <label>
                    <input type="checkbox" name="tipus[]" value="Elèctrica"
                        <?= in_array('Elèctrica', $_GET['tipus'] ?? []) ? 'checked' : '' ?>>
                    Elèctrica
                </label>

                <button type="submit">Filtrar</button>
            </form>
        </aside>

        <!-- Targetes on mostrem les bicicletes -->
        <section class="bicicletes-grid">

            <!-- Si no hi ha bicicletes amb els filtres seleccionats, mostrem un missatge -->
            <?php if (empty($bicicletes)) { ?>
                <p>No s'han trobat bicicletes amb aquests filtres.</p>
            <?php } ?>

            <!-- Recorrem les bicicletes que ens ha passat el controlador -->
            <?php foreach ($bicicletes as $bici) { ?>

                <article class="bici-card">

                    <!-- Mostrem la imatge de la bicicleta o una per defecte si no en té -->
                    <img
                        src="/Images/bicycle/<?= htmlspecialchars($bici['imatge'] ?: 'default.png') ?>"
                        alt="<?= htmlspecialchars($bici['nom']) ?>"
                    >

                    <h2>
                        <?= htmlspecialchars($bici['nom']) ?>
                    </h2>

                    <!-- Mostrem l'estat i el tipus de bicicleta -->
                    <p class="bici-estat">
                        <?= htmlspecialchars(ucfirst($bici['disponibilitat'])) ?>
                        -
                        <?= htmlspecialchars($bici['tipo']) ?>
                    </p>

                    <!-- Mostrem el preu per hora amb dos decimals -->
                    <p class="bici-preu">
                        <?= number_format($bici['preu_hora'], 2, ',', '.') ?> €/h
                    </p>

                    <!-- Si està disponible, deixem reservar-la -->
                    <?php if ($bici['disponibilitat'] === 'disponible') { ?>
                        <a href="/?r=reservation&id=<?= $bici['id'] ?>" class="btn-reservar">
                            Reservar
                        </a>

                    <!-- Si està llogada o no disponible, no mostrem el botó de reserva -->
                    <?php } else { ?>
                        <span class="btn-no-disponible">
                            No disponible
                        </span>
                    <?php } ?>

                </article>

            <?php } ?>

        </section>
    </div>

</main>

<!-- Incloem el footer que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
