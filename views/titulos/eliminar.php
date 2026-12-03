<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header("Location: index.php");
    exit;
}

// cuando confirma se elimina
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tituloModel->delete($id);
    header("Location: index.php?msg=eliminado");
    exit;
}

$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-4">Eliminar titulo</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Titulos</a></li>
    <li class="breadcrumb-item active">Eliminar</li>
</ol>

<div class="card border-danger mb-4">
    <div class="card-header bg-danger text-white"><i class="fas fa-exclamation-triangle"></i> Confirmar eliminacion</div>
    <div class="card-body">
        <p>¿Esta seguro que desea eliminar este libro?</p>
        <p>
            <strong>ID:</strong> <?php echo $titulo['id_titulo']; ?><br>
            <strong>Titulo:</strong> <?php echo htmlspecialchars($titulo['titulo']); ?><br>
            <strong>Editorial:</strong> <?php echo htmlspecialchars($titulo['nombre_pub'] ?? ''); ?>
        </p>
        <form method="POST" action="eliminar.php?id=<?php echo urlencode($id); ?>">
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Si, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
