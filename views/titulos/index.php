<?php
$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
?>

<h1 class="mt-4">Titulos</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Titulos</li>
</ol>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-success">
        <?php
        if ($_GET['msg'] == 'creado') echo 'El titulo se guardo correctamente.';
        if ($_GET['msg'] == 'editado') echo 'El titulo se actualizo correctamente.';
        if ($_GET['msg'] == 'eliminado') echo 'El titulo se elimino correctamente.';
        ?>
    </div>
<?php } ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-book"></i> Listado de titulos
        <a href="crear.php" class="btn btn-primary btn-sm float-end"><i class="fas fa-plus"></i> Nuevo titulo</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Fecha pub.</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $titulo) { ?>
                    <tr>
                        <td><?php echo $titulo['id_titulo']; ?></td>
                        <td><?php echo htmlspecialchars($titulo['titulo']); ?></td>
                        <td><?php echo $titulo['tipo']; ?></td>
                        <td><?php echo htmlspecialchars($titulo['nombre_pub'] ?? ''); ?></td>
                        <td><?php echo $titulo['precio'] !== null ? '$' . number_format($titulo['precio'], 2) : '-'; ?></td>
                        <td><?php echo $titulo['total_ventas'] ?? '-'; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($titulo['fecha_pub'])); ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo urlencode($titulo['id_titulo']); ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="eliminar.php?id=<?php echo urlencode($titulo['id_titulo']); ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
