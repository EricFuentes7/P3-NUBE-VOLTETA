<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Comentaris - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que fem servir a tota la web -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Moderació de comentaris</h1>
    <p>Valida o rebutja els comentaris que deixen els usuaris.</p>

    <!-- Carreguem el menú de l'administrador i indiquem que estem a comentaris -->
    <?php $pagina = 'comments'; include __DIR__ . '/components/adminNav.php'; ?>

    <!-- Si hi ha algun missatge, el mostrem a la pàgina -->
    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <!-- Filtres per veure només els comentaris pendents o tots -->
    <div class="admin-filtres">
        <a href="/?r=adminComments&filtre=pendents"
           class="admin-btn <?= $filtre == 'pendents' ? '' : 'admin-btn-gris' ?>">Pendents</a>
        <a href="/?r=adminComments&filtre=totes"
           class="admin-btn <?= $filtre == 'totes' ? '' : 'admin-btn-gris' ?>">Totes</a>
    </div>

    <!-- Taula on mostrem els comentaris dels usuaris -->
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

                <!-- Si no hi ha comentaris, mostrem un missatge -->
                <?php if (empty($comentaris)) { ?>
                    <tr><td colspan="6" class="admin-buit">No hi ha comentaris per mostrar.</td></tr>
                <?php } ?>

                <!-- Recorrem tots els comentaris i mostrem les seves dades -->
                <?php foreach ($comentaris as $c) { ?>
                    <tr>
                        <td><?= htmlspecialchars($c['usuari_nom']) ?></td>
                        <td><?= htmlspecialchars($c['bici_nom']) ?></td>

                        <!-- Mostrem les estrelles segons la puntuació de l'usuari -->
                        <td class="admin-estrelles">
                            <?= str_repeat('★', (int) $c['puntuacio']) . str_repeat('☆', 5 - (int) $c['puntuacio']) ?>
                        </td>

                        <td><?= htmlspecialchars($c['comentari']) ?></td>

                        <!-- Mostrem si el comentari està pendent, validat o rebutjat -->
                        <td>
                            <span class="admin-badge estat-<?= htmlspecialchars($c['estat_comentari']) ?>">
                                <?= htmlspecialchars(ucfirst($c['estat_comentari'])) ?>
                            </span>
                        </td>

                        <td class="admin-accions">

                            <!-- Si encara no està validat, donem l'opció de validar-lo -->
                            <?php if ($c['estat_comentari'] != 'validat') { ?>
                                <form method="POST" action="/?r=adminCommentsAction">

                                    <input type="hidden" name="accio" value="validar">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">

                                    <button type="submit" class="admin-btn admin-btn-petit">Validar</button>
                                </form>
                            <?php } ?>

                            <!-- Si encara no està rebutjat, donem l'opció de rebutjar-lo -->
                            <?php if ($c['estat_comentari'] != 'rebutjat') { ?>
                                <form method="POST" action="/?r=adminCommentsAction">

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

<!-- Incloem el footer que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>