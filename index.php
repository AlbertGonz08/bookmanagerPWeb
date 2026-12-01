<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();

// Totales para las tarjetas
$totalTiendas = count((new Tienda($db))->getAll());
$totalTitulos = count((new Titulo($db))->getAll());

$paginaActiva = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mt-4">Inicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Panel de BookManager</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h2><?= $totalTiendas ?></h2>
                Tiendas registradas
            </div>
            <div class="card-footer">
                <a class="small text-white stretched-link" href="<?= BASE_URL ?>views/tiendas/index.php">Ver tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h2><?= $totalTitulos ?></h2>
                Títulos en inventario
            </div>
            <div class="card-footer">
                <a class="small text-white stretched-link" href="<?= BASE_URL ?>views/titulos/index.php">Ver títulos</a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>