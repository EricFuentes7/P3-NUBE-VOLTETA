<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Bicicletes - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/admin.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió de bicicletes</h1>
    <p>Crea, edita i elimina bicicletes, i canvia el seu estat.</p>

    <?php $pagina = 'bicycles'; include __DIR__ . '/components/adminNav.php'; ?>

    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- FORMULARI-->
    <details class="admin-form-box" <?= $bike ? 'open' : '' ?>>

        <summary><?= $bike ? 'Editar bicicleta' : '+ Nova bicicleta' ?></summary>

        <form method="POST" action="/public/?r=adminBicyclesAction" class="admin-form">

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
                <button type="submit" class="admin-btn">
                    <?= $bike ? 'Guardar canvis' : 'Crear bicicleta' ?>
                </button>

                <?php if ($bike) { ?>
                    <a href="/public/?r=adminBicycles" class="admin-btn admin-btn-gris">Cancel·lar</a>
                <?php } ?>
            </div>

        </form>
    </details>

    <!-- TAULA DE BICICLETES -->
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
                <?php foreach ($bicycles as $b) { ?>
                    <tr>
                        <td>
                            <img src="/public/Images/bicycle/<?= htmlspecialchars($b['imatge']) ?>"
                                 alt="<?= htmlspecialchars($b['nom']) ?>" class="admin-imatge">
                        </td>

                        <td><?= htmlspecialchars($b['nom']) ?></td>
                        <td><?= htmlspecialchars($b['tipo']) ?></td>
                        <td><?= number_format($b['preu_hora'], 2, ',', '.') ?> €</td>

                        <!-- Canvi d'estat directe: en canviar el desplegable s'envia el formulari -->
                        <td>
                            <form method="POST" action="/public/?r=adminBicyclesAction">
                                <input type="hidden" name="accio" value="estat">
                                <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">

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
                            <a href="/public/?r=adminBicycles&id=<?= (int) $b['id'] ?>" class="admin-btn admin-btn-petit">Editar</a>

                            <form method="POST" action="/public/?r=adminBicyclesAction"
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

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
