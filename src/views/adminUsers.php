<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Usuaris - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/admin.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió d'usuaris</h1>
    <p>Canvia el rol dels usuaris o elimina els comptes.</p>

    <?php $pagina = 'users'; include __DIR__ . '/components/adminNav.php'; ?>

    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- TAULA D'USUARIS -->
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
                <?php foreach ($usuaris as $u) { ?>
                    <tr>
                        <td>
                            <img src="/public/Images/profiles/<?= !empty($u['avatar']) ? htmlspecialchars($u['avatar']) : 'default.png' ?>"
                                 alt="Avatar" class="admin-avatar">
                        </td>

                        <td><?= htmlspecialchars($u['nom'] . ' ' . $u['cognoms']) ?></td>
                        <td><?= htmlspecialchars($u['nomUsuari']) ?></td>
                        <td><?= htmlspecialchars($u['correu']) ?></td>

                        <td>
                            <?php if ($u['id'] == $meuId) { ?>

                                <span class="admin-badge estat-validat"><?= htmlspecialchars($u['rol']) ?> (tu)</span>

                            <?php } else { ?>

                                <form method="POST" action="/public/?r=adminUsersAction">
                                    <input type="hidden" name="accio" value="rol">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">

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
                            <?php if ($u['id'] != $meuId) { ?>
                                <form method="POST" action="/public/?r=adminUsersAction"
                                      onsubmit="return confirm('Segur que vols eliminar aquest usuari?')">
                                    <input type="hidden" name="accio" value="eliminar">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">Eliminar</button>
                                </form>
                            <?php } else { ?>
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

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>