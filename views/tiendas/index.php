<?php
$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();
?>

<h1 class="mt-4">Tiendas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Tiendas</li>
</ol>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-success">
        <?php
        if ($_GET['msg'] == 'creado') echo 'La tienda se guardo correctamente.';
        if ($_GET['msg'] == 'editado') echo 'La tienda se actualizo correctamente.';
        if ($_GET['msg'] == 'eliminado') echo 'La tienda se elimino correctamente.';
        ?>
    </div>
<?php } ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-store"></i> Listado de tiendas
        <a href="crear.php" class="btn btn-primary btn-sm float-end"><i class="fas fa-plus"></i> Nueva tienda</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Direccion</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>Pais</th>
                    <th>Cod. Postal</th>
                    <th>Terminos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $tienda) { ?>
                    <tr>
                        <td><?php echo $tienda['id_tienda']; ?></td>
                        <td><?php echo htmlspecialchars($tienda['nombre_tienda']); ?></td>
                        <td><?php echo htmlspecialchars($tienda['direcc_tienda']); ?></td>
                        <td><?php echo htmlspecialchars($tienda['ciudad']); ?></td>
                        <td><?php echo $tienda['estado']; ?></td>
                        <td><?php echo $tienda['pais']; ?></td>
                        <td><?php echo $tienda['cod_postal']; ?></td>
                        <td><?php echo $tienda['terminos']; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo urlencode($tienda['id_tienda']); ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="eliminar.php?id=<?php echo urlencode($tienda['id_tienda']); ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
