<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório do Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fde2f3;
            color: #333;
            font-family: system-ui, -apple-system, sans-serif;
        }
        h2 {
            color: #b80058;
            font-weight: 700;
        }
        .table-custom {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: none;
        }
        .table-custom th {
            background-color: #ff5e9c !important;
            color: #ffffff !important;
            font-weight: 600;
            border: none;
            padding: 12px 16px;
        }
        .table-custom td {
            padding: 12px 16px;
            border-color: #f1f1f1;
            vertical-align: middle;
        }
        .badge-aluno {
            background-color: #fde2f3;
            color: #b80058;
            border: 1px solid #ff5e9c;
            font-weight: 500;
            font-size: 0.9rem;
            margin: 2px;
        }
    </style>
</head>
<body class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Relatório: <?php echo e($evento->nome); ?></h2>
            <p class="text-muted mb-0">
                Data: <?php echo e(\Carbon\Carbon::parse($evento->data)->format('d/m/Y')); ?> | Local: <?php echo e($evento->local); ?>

            </p>
        </div>
        <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-outline-danger">
            ← Voltar para Eventos
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Ano</th>
                    <th>Alunos Inscritos neste Evento</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $turmas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $turma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $alunosDoEventoNaTurma = $evento->alunos->where('turma_id', $turma->id);
                    ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($turma->nome); ?></td>
                        <td><?php echo e($turma->ano ?? date('Y')); ?></td>
                        <td>
                            <?php $__empty_2 = true; $__currentLoopData = $alunosDoEventoNaTurma; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aluno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <span class="badge badge-aluno p-2 rounded-pill d-inline-block">
                                    👤 <?php echo e($aluno->nome); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-muted fst-italic">Nenhum aluno desta turma no evento</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">Nenhuma turma cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/eventos/relatorio.blade.php ENDPATH**/ ?>