<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

// Editoriales para el <select>
$publicadores = $tituloModel->getPublicadores();

$errores = [];
// Valores del formulario (vacíos al inicio)
$datos = [
    'id_titulo' => '', 'titulo' => '', 'tipo' => '', 'id_pub' => '', 'precio' => '',
    'avance' => '', 'total_ventas' => '', 'notas' => '', 'fecha_pub' => '', 'contrato' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Quita espacios al inicio y al final de cada campo
    foreach ($datos as $campo => $vacio) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    $errores = $tituloModel->validar($datos);

    // El ID no puede estar repetido
    if (empty($errores) && $tituloModel->existe($datos['id_titulo'])) {
        $errores[] = 'Ya existe un título con ese ID.';
    }

    if (empty($errores)) {
        $tituloModel->create($datos);
        header('Location: index.php');
        exit;
    }
}
?>
<?php
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
    <h1 class="mt-4 mb-3">Nuevo título</h1>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">ID (máx. 6)</label>
            <input type="text" name="id_titulo" class="form-control" maxlength="6" value="<?= htmlspecialchars($datos['id_titulo']) ?>">
        </div>
        <div class="col-md-9">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" maxlength="60" value="<?= htmlspecialchars($datos['titulo']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" maxlength="15" value="<?= htmlspecialchars($datos['tipo']) ?>">
        </div>
        <div class="col-md-8">
            <label class="form-label">Editorial</label>
            <select name="id_pub" class="form-select">
                <option value="">Selecciona una editorial</option>
                <?php foreach ($publicadores as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pub']) ?>" <?= $datos['id_pub'] === $p['id_pub'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars($datos['precio']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Avance</label>
            <input type="number" step="0.01" min="0" name="avance" class="form-control" value="<?= htmlspecialchars($datos['avance']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Total ventas</label>
            <input type="number" step="1" min="0" name="total_ventas" class="form-control" value="<?= htmlspecialchars($datos['total_ventas']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Fecha de publicación</label>
            <input type="date" name="fecha_pub" class="form-control" value="<?= htmlspecialchars($datos['fecha_pub']) ?>">
        </div>
        <div class="col-md-9">
            <label class="form-label">Notas</label>
            <input type="text" name="notas" class="form-control" maxlength="255" value="<?= htmlspecialchars($datos['notas']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Contrato</label>
            <select name="contrato" class="form-select">
                <option value="">Selecciona</option>
                <option value="1" <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>Sí (1)</option>
                <option value="0" <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>No (0)</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>