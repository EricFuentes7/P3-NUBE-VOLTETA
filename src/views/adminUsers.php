<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Usuaris - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem en aquesta pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb les altres pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió d'usuaris</h1>
    <p>Canvia el rol dels usuaris o elimina els comptes.</p>

    <!-- Carreguem el menú de l'administrador i marquem l'apartat d'usuaris -->
    <?php $pagina = 'users'; include __DIR__ . '/components/adminNav.php'; ?>

    <!-- Si tenim algun missatge, el mostrem a l'administrador -->
    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- Taula on mostrem tots els usuaris registrats -->
    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table class="admin-taula">

                <thead>
                    <tr>
                        <th>Imatge</th>
                        <th>Nom</th>
                        <th>Usuari</th>
                        <th>Correu</th>
                        <th>Rol</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>

                <!-- Recorrem els usuaris i mostrem les dades de cadascun -->
                <?php foreach ($usuaris as $u) { ?>
                    <tr>
                        <td>

                            <!-- Si l'usuari no té avatar, mostrem la imatge per defecte -->
                            <img src="/Images/profiles/<?= !empty($u['avatar']) ? htmlspecialchars($u['avatar']) : 'default.png' ?>"
                                 alt="Avatar" class="admin-avatar">
                        </td>

                        <td><?= htmlspecialchars($u['nom'] . ' ' . $u['cognoms']) ?></td>
                        <td><?= htmlspecialchars($u['nomUsuari']) ?></td>
                        <td><?= htmlspecialchars($u['correu']) ?></td>

                        <td>

                            <!-- Si som nosaltres, mostrem el rol però no deixem modificar-lo -->
                            <?php if ($u['id'] == $meuId) { ?>

                                <span class="admin-badge estat-validat">
                                    <?= htmlspecialchars($u['rol']) ?> (tu)
                                </span>

                            <?php } else { ?>

                                <!-- Formulari per canviar el rol dels altres usuaris -->
                                <form method="POST" action="/?r=adminUsersAction">

                                    <input type="hidden" name="accio" value="rol">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">

                                    <!-- Quan canviem el rol, el formulari s'envia automàticament -->
                                    <select name="rol" class="admin-select" onchange="this.form.submit()">

                                        <?php foreach (['usuari', 'admin'] as $rol) { ?>
                                            <option value="<?= $rol ?>" <?= $u['rol'] == $rol ? 'selected' : '' ?>>
                                                <?= ucfirst($rol) ?>
                                            </option>
                                        <?php } ?>

                                    </select>
                                </form>

                            <?php } ?>

                        </td>

                        <td class="admin-accions">

                            <!-- No permetem mostrar el botó per eliminar el nostre propi compte -->
                            <?php if ($u['id'] != $meuId) { ?>

                                <!-- Demanem confirmació abans d'eliminar un usuari -->
                                <form method="POST" action="/?r=adminUsersAction"
                                      onsubmit="return confirm('Segur que vols eliminar aquest usuari?')">

                                    <input type="hidden" name="accio" value="eliminar">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">

                                    <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">
                                        Eliminar
                                    </button>
                                </form>

                            <?php } else { ?>

                                <!-- Si és el nostre compte, no mostrem cap acció -->
                                -

                            <?php } ?>

                        </td>
                    </tr>
                <?php } ?>

                </tbody>

            </table>
        </div>
    </section>

</main>

<!-- Incloem el footer de la web -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
