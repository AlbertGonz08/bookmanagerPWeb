<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

// Si no existe el título, volvemos al listado
if (!$titulo) {
    header('Location: index.php');
    exit;
}

$error = '';

// El borrado solo se ejecuta cuando se confirma (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        // Pasa si el título tiene ventas, autores u otros registros relacionados
        $error = 'No se puede eliminar: el título tiene registros relacionados (por ejemplo, ventas o autores).';
    }
}
?>
<?php
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
    <h1 class="mt-4 mb-3">Eliminar título</h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <p>¿Seguro que quieres eliminar el siguiente título?</p>
            <p class="mb-1"><strong>ID:</strong> <?= htmlspecialchars($titulo['id_titulo']) ?></p>
            <p class="mb-3"><strong>Título:</strong> <?= htmlspecialchars($titulo['titulo']) ?></p>

            <form method="POST">
                <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>