<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 8px; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Registro de Cliente</h2>
    <form action="<?php echo e(route('guardar.cliente')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="nombre">Nombre del Cliente:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div class="form-group">
            <label for="telefono">Número de Teléfono:</label>
            <input type="text" name="telefono" id="telefono" required>
        </div>
        <div class="form-group">
            <label for="edad">Edad:</label>
            <input type="number" name="edad" id="edad" required>
        </div>
        <div class="form-group">
            <label for="atendido">¿Ya fue atendido por la clínica La Familia?</label>
            <select name="atendido" id="atendido" required>
                <option value="Si">Sí</option>
                <option value="No">No</option>
            </select>
        </div>
        <button type="submit">Guardar Cliente</button>
    </form>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\evaluacion\resources\views/formulario.blade.php ENDPATH**/ ?>