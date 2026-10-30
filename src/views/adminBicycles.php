<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Bicicletes - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header de la web -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió de bicicletes</h1>
    <p>Crea, edita i elimina bicicletes, i canvia el seu estat.</p>

    <!-- Carreguem el menú de navegació de l'administrador -->
    <?php $pagina = 'bicycles'; include __DIR__ . '/components/adminNav.php'; ?>

    <!-- Si tenim algun missatge, el mostrem a l'administrador -->
    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- Formulari per crear o editar una bicicleta -->
    <details class="admin-form-box" <?= $bike ? 'open' : '' ?>>

        <!-- Canviem el títol segons si estem editant o creant -->
        <summary><?= $bike ? 'Editar bicicleta' : '+ Nova bicicleta' ?></summary>

        <form method="POST" action="/?r=adminBicyclesAction" class="admin-form">

            <!-- Enviem l'acció que volem fer i l'ID si estem editant -->
            <input type="hidden" name="accio" value="<?= $bike ? 'editar' : 'crear' ?>">
            <input type="hidden" name="id" value="<?= $bike ? (int) $bike['id'] : 0 ?>">

            <label>Nom
                <input type="text" name="nom" required maxlength="150"
                       value="<?= htmlspecialchars($bike['nom'] ?? '') ?>">
            </label>

            <label>Marca
                <input type="text" name="marca" required maxlength="150"
                       value="<?= htmlspecialchars($bike['marca'] ?? '') ?>">
            </label>

            <!-- Mostrem els diferents tipus de bicicletes -->
            <label>Tipus
                <select name="tipo">
                    <?php foreach (['Ciutat', 'Muntanya', 'Elèctrica'] as $tipus) { ?>
                        <option value="<?= $tipus ?>" <?= ($bike['tipo'] ?? '') == $tipus ? 'selected' : '' ?>>
                            <?= $tipus ?>
                        </option>
                    <?php } ?>
                </select>
            </label>

            <label>Talla
                <input type="text" name="talla" maxlength="10"
                       value="<?= htmlspecialchars($bike['talla'] ?? '') ?>">
            </label>

            <label>Color
                <input type="text" name="color" maxlength="50"
                       value="<?= htmlspecialchars($bike['color'] ?? '') ?>">
            </label>

            <label>Preu per hora (€)
                <input type="number" name="preu_hora" step="0.01" min="0" required
                       value="<?= htmlspecialchars($bike['preu_hora'] ?? '') ?>">
            </label>

            <!-- Agafem les imatges disponibles per poder seleccionar-ne una -->
            <label>Imatge
                <select name="imatge">
                    <?php foreach ($images as $image) { ?>
                        <option value="<?= htmlspecialchars($image) ?>"
                            <?= ($bike['imatge'] ?? '') == $image ? 'selected' : '' ?>>
                            <?= htmlspecialchars($image) ?>
                        </option>
                    <?php } ?>
                </select>
            </label>

            <!-- L'administrador pot escollir l'estat de la bicicleta -->
            <label>Estat
                <select name="disponibilitat">
                    <?php foreach (['disponible', 'llogada', 'avariada'] as $estat) { ?>
                        <option value="<?= $estat ?>" <?= ($bike['disponibilitat'] ?? 'disponible') == $estat ? 'selected' : '' ?>>
                            <?= ucfirst($estat) ?>
                        </option>
                    <?php } ?>
                </select>
            </label>

            <label class="admin-form-ample">Descripció
                <textarea name="descripcio" rows="3" maxlength="300"><?= htmlspecialchars($bike['descripcio'] ?? '') ?></textarea>
            </label>

            <div class="admin-form-botons">

                <!-- Guardem els canvis o creem la bicicleta segons l'acció -->
                <button type="submit" class="admin-btn">
                    <?= $bike ? 'Guardar canvis' : 'Crear bicicleta' ?>
                </button>

                <!-- Si estem editant, podem cancel·lar i tornar al llistat -->
                <?php if ($bike) { ?>
                    <a href="/?r=adminBicycles" class="admin-btn admin-btn-gris">Cancel·lar</a>
                <?php } ?>

            </div>

        </form>
    </details>

    <!-- Taula on mostrem totes les bicicletes de la base de dades -->
    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table class="admin-taula">

                <thead>
                    <tr>
                        <th>Imatge</th>
                        <th>Nom</th>
                        <th>Tipus</th>
                        <th>Preu/h</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>

                <!-- Recorrem les bicicletes i mostrem les dades de cadascuna -->
                <?php foreach ($bicycles as $b) { ?>
                    <tr>
                        <td>
                            <img src="/Images/bicycle/<?= htmlspecialchars($b['imatge']) ?>"
                                 alt="<?= htmlspecialchars($b['nom']) ?>" class="admin-imatge">
                        </td>

                        <td><?= htmlspecialchars($b['nom']) ?></td>
                        <td><?= htmlspecialchars($b['tipo']) ?></td>
                        <td><?= number_format($b['preu_hora'], 2, ',', '.') ?> €</td>

                        <!-- Permetem canviar l'estat directament des de la taula -->
                        <td>
                            <form method="POST" action="/?r=adminBicyclesAction">

                                <!-- Enviem l'ID de la bicicleta i indiquem que volem canviar l'estat -->
                                <input type="hidden" name="accio" value="estat">
                                <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">

                                <!-- Quan canviem el desplegable, el formulari s'envia automàticament -->
                                <select name="estat" class="admin-select estat-<?= htmlspecialchars($b['disponibilitat']) ?>"
                                        onchange="this.form.submit()">

                                    <?php foreach (['disponible', 'llogada', 'avariada'] as $estat) { ?>
                                        <option value="<?= $estat ?>" <?= $b['disponibilitat'] == $estat ? 'selected' : '' ?>>
                                            <?= ucfirst($estat) ?>
                                        </option>
                                    <?php } ?>

                                </select>
                            </form>
                        </td>

                        <td class="admin-accions">

                            <!-- Anem al formulari amb les dades de la bicicleta que volem editar -->
                            <a href="/?r=adminBicycles&id=<?= (int) $b['id'] ?>" class="admin-btn admin-btn-petit">Editar</a>

                            <!-- Abans d'eliminar una bicicleta, demanem confirmació -->
                            <form method="POST" action="/?r=adminBicyclesAction"
                                  onsubmit="return confirm('Segur que vols eliminar aquesta bicicleta?')">

                                <input type="hidden" name="accio" value="eliminar">
                                <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">

                                <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>

            </table>
        </div>
    </section>

</main>

<!-- Incloem el footer que compartim amb les altres pàgines -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
