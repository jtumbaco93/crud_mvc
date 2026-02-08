<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center" style="max-width: 500px;">
        <div class="card shadow border-danger">
            <div class="card-header bg-danger text-white">
                <h4>Confirmar Eliminación</h4>
            </div>
            <div class="card-body">
                <p class="lead">¿Estás seguro de que deseas eliminar este producto?</p>
                <h5 class="fw-bold"><?php echo $datosProducto['nombre']; ?></h5>
                <p>Esta acción no se puede deshacer.</p>
                
                <div class="mt-4">
                    <a href="index.php?controller=producto&action=destroy&id=<?php echo $datosProducto['id']; ?>" class="btn btn-danger">Sí, Eliminar</a>
                    <a href="index.php?controller=producto&action=index" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>