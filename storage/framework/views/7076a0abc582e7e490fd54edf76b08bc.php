<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Geral - Gestão de Eventos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #fde2f3;
            color: #333;
            font-family: system-ui, -apple-system, sans-serif;
        }

        h2, h4 {
            color: #b80058;
            font-weight: 700;
        }

        .card-custom {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card-stat {
            border-left: 5px solid #ff5e9c;
            transition: transform 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: #b80058;
        }

        .btn-pink {
            background-color: #ff5e9c;
            color: white;
            font-weight: 600;
            border: none;
        }

        .btn-pink:hover {
            background-color: #e04883;
            color: white;
        }

        .badge-evento {
            background-color: #ff5e9c;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>

<body class="container py-4">

    <!-- Menu Superior -->
    <nav class="navbar navbar-expand-lg card-custom mb-4 py-2 px-3">
        <div class="container-fluid p-0">
            <span class="navbar-brand fw-bold" style="color: #b80058;">Sistema de Eventos</span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('home')); ?>" class="btn btn-pink">
                    📊 Painel Geral
                </a>
                <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-outline-danger">
                    🎉 Eventos
                </a>
                <a href="<?php echo e(route('cadastro.turma.aluno')); ?>" class="btn btn-outline-danger">
                    🎓 Turmas e Alunos
                </a>
                <a href="<?php echo e(route('importacao.index')); ?>" class="btn btn-outline-danger">
                    📥 Central de Unificação
                </a>
            </div>
        </div>
    </nav>

    <h2 class="mb-4">Painel Geral</h2>

    <!-- Cards Indicadores (Métricas) -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card-custom card-stat">
                <div class="text-muted fw-bold">TOTAL DE EVENTOS</div>
                <div class="stat-number"><?php echo e($totalEventos ?? 0); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom card-stat">
                <div class="text-muted fw-bold">TOTAL DE TURMAS</div>
                <div class="stat-number"><?php echo e($totalTurmas ?? 0); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom card-stat">
                <div class="text-muted fw-bold">TOTAL DE ALUNOS</div>
                <div class="stat-number"><?php echo e($totalAlunos ?? 0); ?></div>
            </div>
        </div>
    </div>

    <!-- Tabela de Resumo de Eventos -->
    <div class="card-custom">
        <h4 class="mb-3">🎉 Resumo de Eventos Cadastrados</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Evento</th>
                        <th>Data</th>
                        <th>Alunos Vinculados</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $eventos ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>#<?php echo e($evento->id); ?></td>
                            <td class="fw-bold"><?php echo e($evento->nome); ?></td>
                            <td>
                                <?php echo e(isset($evento->data) ? \Carbon\Carbon::parse($evento->data)->format('d/m/Y') : 'Sem data'); ?>

                            </td>
                            <td>
                                <span class="badge badge-evento">
                                    <?php echo e($evento->alunos_count ?? 0); ?> Alunos
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?php echo e(route('eventos.relatorio', $evento->id)); ?>" class="btn btn-sm btn-outline-danger">
                                    📊 Relatório
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Nenhum evento cadastrado até o momento.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/home.blade.php ENDPATH**/ ?>