<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Participantes por Turma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fde2f3; color: #333; }
        h2 { color: #b80058; font-weight: 700; margin-top: 2rem; }
        .table-custom {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .table-custom th { background-color: #ff5e9c !important; color: #ffffff !important; }
    </style>
</head>
<body class="container py-4">

<h2>Relatório: <?php echo e($evento->nome); ?></h2>
<p class="text-muted">Data: <?php echo e(\Carbon\Carbon::parse($evento->data)->format('d/m/Y')); ?> | Local: <?php echo e($evento->local); ?></p>

<div class="table-responsive mt-4">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>Turma</th>
                <th>Ano</th>
                <th class="text-center">Alunos Inscritos neste Evento</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $turmas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $turma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($turma->nome); ?></td>
                    <td><?php echo e($turma->ano); ?></td>
                    <td class="text-center fw-bold"><?php echo e($turma->alunos_count); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="text-center py-4">Nenhuma turma encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/relatorios/evento.blade.php ENDPATH**/ ?>