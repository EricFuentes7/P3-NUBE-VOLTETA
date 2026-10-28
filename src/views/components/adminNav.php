<?php $pagina = $pagina ?? ''; ?>
<nav class="admin-nav">
    <a href="/public/?r=adminBicycles" class="<?= $pagina == 'bicycles' ? 'actiu' : '' ?>">Bicicletes</a>
    <a href="/public/?r=adminReservations" class="<?= $pagina == 'reservations' ? 'actiu' : '' ?>">Reserves</a>
    <a href="/public/?r=adminComments" class="<?= $pagina == 'comments' ? 'actiu' : '' ?>">Comentaris</a>
    <a href="/public/?r=adminUsers" class="<?= $pagina == 'users' ? 'actiu' : '' ?>">Usuaris</a>
</nav>