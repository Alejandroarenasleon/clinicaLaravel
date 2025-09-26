<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>Resultados de Clientes Registrados</h2>
    <h3>Posibles Clientes (Nuevos)</h3>
    <?php if(count($clientes['nuevos']) > 0): ?>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Edad</th>
            </tr>
            <?php $__currentLoopData = $clientes['nuevos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($cliente['nombre']); ?></td>
                    <td><?php echo e($cliente['telefono']); ?></td>
                    <td><?php echo e($cliente['edad']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    <?php else: ?>
        <p>No hay clientes nuevos registrados.</p>
    <?php endif; ?>

    <h3>Clientes de la Clínica (Existentes)</h3>
    <?php if(count($clientes['existentes']) > 0): ?>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Edad</th>
            </tr>
            <?php $__currentLoopData = $clientes['existentes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($cliente['nombre']); ?></td>
                    <td><?php echo e($cliente['telefono']); ?></td>
                    <td><?php echo e($cliente['edad']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    <?php else: ?>
        <p>No hay clientes existentes registrados.</p>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\evaluacion\resources\views/resultados.blade.php ENDPATH**/ ?>