<?php
$ruta = '';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$tiendas = $tiendaModel->getAll();
$titulos = $tituloModel->getAll();
$publicadores = $tituloModel->getPublicadores();
?>

<h1 class="mt-4">Inicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Sistema de Gestion de Libreria</li>
</ol>

<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h5>Tiendas</h5>
                <h2><?php echo count($tiendas); ?></h2>
            </div>
            <div class="card-footer">
                <a class="small text-white" href="views/tiendas/index.php">Ver tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h5>Titulos</h5>
                <h2><?php echo count($titulos); ?></h2>
            </div>
            <div class="card-footer">
                <a class="small text-white" href="views/titulos/index.php">Ver titulos</a>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body">
                <h5>Editoriales</h5>
                <h2><?php echo count($publicadores); ?></h2>
            </div>
            <div class="card-footer small">Registradas en publicadores</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-info-circle"></i> Bienvenido</div>
    <div class="card-body">
        Desde el menu de la izquierda puede administrar las tiendas y los titulos (libros) de la base de datos dblibreria.
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
