<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Bicicletes - Volteta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/bicycle.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
<?php include __DIR__ . '/components/header.php'; ?>

<main class="bicicletes-main">

    <h1>Bicicletes disponibles</h1>
    <p>Troba la bicicleta perfecta per a tu</p>

    <div class="bicicletes-layout">

        <aside class="filtres">
            <form method="GET" action="/public/">
                <input type="hidden" name="r" value="bicycle">

                <h2>Tipus</h2>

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

                <h2>Estat</h2>

                <label>
                    <input type="checkbox" name="estat[]" value="disponible"
                        <?= in_array('disponible', $_GET['estat'] ?? []) ? 'checked' : '' ?>>
                    Disponibles
                </label>

                <label>
                    <input type="checkbox" name="estat[]" value="llogada"
                        <?= in_array('llogada', $_GET['estat'] ?? []) ? 'checked' : '' ?>>
                    Llogades
                </label>

                <button type="submit">Filtrar</button>
            </form>
        </aside>

        <!-- TARGETES DE BICICLETES -->
        <section class="bicicletes-grid">
        <?php if (empty($bicicletes)) { ?>
            <p>No s'han trobat bicicletes amb aquests filtres.</p>
        <?php } ?>

            <?php foreach ($bicicletes as $bici) { ?>

                <article class="bici-card">

                    <img
                        src="/public/Images/bicycle/<?= htmlspecialchars($bici['imatge'] ?: 'default.png') ?>"
                        alt="<?= htmlspecialchars($bici['nom']) ?>"
                    >

                    <h2>
                        <?= htmlspecialchars($bici['nom']) ?>
                    </h2>

                    <p class="bici-estat">
                        <?= htmlspecialchars(ucfirst($bici['disponibilitat'])) ?>
                        -
                        <?= htmlspecialchars($bici['tipo']) ?>
                    </p>

                    <p class="bici-preu">
                        <?= number_format($bici['preu_hora'], 2, ',', '.') ?> €/h
                    </p>

                    <?php if ($bici['disponibilitat'] === 'disponible') { ?>
                        <a href="/public/?r=reservation&id=<?= $bici['id'] ?>" class="btn-reservar">
                            Reservar
                        </a>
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

<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
