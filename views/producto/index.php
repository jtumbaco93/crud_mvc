<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Catálogo de Productos</h2>
        <a href="index.php?controller=producto&action=create" class="btn btn-success mb-3">Nuevo Producto</a>
        
        <table class="table table-striped table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $prod): ?>
                <tr>
                    <td><?php echo $prod['id']; ?></td>
                    <td><?php echo $prod['nombre']; ?></td>
                    <td><?php echo $prod['descripcion']; ?></td>
                    <td>$<?php echo $prod['precio']; ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td>
                        <a href="index.php?controller=producto&action=edit&id=<?php echo $prod['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="index.php?controller=producto&action=delete&id=<?php echo $prod['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>