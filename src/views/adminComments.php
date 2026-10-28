<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Comentaris - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/admin.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Moderació de comentaris</h1>
    <p>Valida o rebutja els comentaris que deixen els usuaris.</p>

    <?php $pagina = 'comments'; include __DIR__ . '/components/adminNav.php'; ?>

    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- FILTRE: pendents o totes -->
    <div class="admin-filtres">
        <a href="/public/?r=adminComments&filtre=pendents"
           class="admin-btn <?= $filtre == 'pendents' ? '' : 'admin-btn-gris' ?>">Pendents</a>
        <a href="/public/?r=adminComments&filtre=totes"
           class="admin-btn <?= $filtre == 'totes' ? '' : 'admin-btn-gris' ?>">Totes</a>
    </div>

    <!-- TAULA DE COMENTARIS -->
    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table class="admin-taula">

                <thead>
                    <tr>
                        <th>Usuari</th>
                        <th>Bicicleta</th>
                        <th>Valoració</th>
                        <th>Comentari</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (empty($comentaris)) { ?>
                    <tr><td colspan="6" class="admin-buit">No hi ha comentaris per mostrar.</td></tr>
                <?php } ?>

                <?php foreach ($comentaris as $c) { ?>
                    <tr>
                        <td><?= htmlspecialchars($c['usuari_nom']) ?></td>
                        <td><?= htmlspecialchars($c['bici_nom']) ?></td>

                        <td class="admin-estrelles">
                            <?= str_repeat('★', (int) $c['puntuacio']) . str_repeat('☆', 5 - (int) $c['puntuacio']) ?>
                        </td>

                        <td><?= htmlspecialchars($c['comentari']) ?></td>

                        <td>
                            <span class="admin-badge estat-<?= htmlspecialchars($c['estat_comentari']) ?>">
                                <?= htmlspecialchars(ucfirst($c['estat_comentari'])) ?>
                            </span>
                        </td>

                        <td class="admin-accions">
                            <?php if ($c['estat_comentari'] != 'validat') { ?>
                                <form method="POST" action="/public/?r=adminCommentsAction">
                                    <input type="hidden" name="accio" value="validar">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-petit">Validar</button>
                                </form>
                            <?php } ?>

                            <?php if ($c['estat_comentari'] != 'rebutjat') { ?>
                                <form method="POST" action="/public/?r=adminCommentsAction">
                                    <input type="hidden" name="accio" value="rebutjar">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">Rebutjar</button>
                                </form>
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
