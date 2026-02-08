<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5" style="max-width: 600px;">
        <h3>Editar Producto</h3>
        <form action="index.php?controller=producto&action=update&id=<?php echo $datosProducto['id']; ?>" method="POST" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="<?php echo $datosProducto['nombre']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control"><?php echo $datosProducto['descripcion']; ?></textarea>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" value="<?php echo $datosProducto['precio']; ?>" class="form-control" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" value="<?php echo $datosProducto['stock']; ?>" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php?controller=producto&action=index" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>