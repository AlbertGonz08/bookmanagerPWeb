<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

// Si no existe la tienda, volvemos al listado
if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';

// El borrado solo se ejecuta cuando se confirma (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        // Pasa si la tienda tiene ventas u otros registros relacionados
        $error = 'No se puede eliminar: la tienda tiene registros relacionados (por ejemplo, ventas).';
    }
}
?>
<?php
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
    <h1 class="mt-4 mb-3">Eliminar tienda</h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <p>¿Seguro que quieres eliminar la siguiente tienda?</p>
            <p class="mb-1"><strong>ID:</strong> <?= htmlspecialchars($tienda['id_tienda']) ?></p>
            <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($tienda['nombre_tienda']) ?></p>
            <p class="mb-3"><strong>Ciudad:</strong> <?= htmlspecialchars($tienda['ciudad']) ?></p>

            <form method="POST">
                <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>