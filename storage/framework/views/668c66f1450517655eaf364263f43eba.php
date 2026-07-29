<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Eventos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #fde2f3;
            color: #333;
            font-family: system-ui, -apple-system, sans-serif;
        }

        h2, h3 {
            color: #b80058;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .card-custom {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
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

        hr {
            border-color: #f7a4ca;
            opacity: 0.5;
            margin: 2rem 0;
        }
    </style>
</head>

<body class="container py-4">

    <!-- Menu de Navegação Superior -->
    <nav class="navbar navbar-expand-lg card-custom mb-4 py-2 px-3">
        <div class="container-fluid p-0">
            <span class="navbar-brand fw-bold" style="color: #b80058;">Sistema de Eventos</span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-danger">
                    📊 Painel Geral (Dashboard)
                </a>
                <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-pink">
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

    <h2>Cadastro de Evento</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card-custom">
        <form action="<?php echo e(route('eventos.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Nome do Evento</label>
                <input type="text" name="nome" class="form-control" required placeholder="Ex: Feira de Ciências">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Capacidade</label>
                    <input type="number" name="capacidade" class="form-control" required placeholder="Ex: 100">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Data</label>
                    <input type="date" name="data" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Local</label>
                    <input type="text" name="local" class="form-control" required placeholder="Ex: Auditório Principal">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Horário</label>
                    <input type="time" name="horario" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-pink">
                Cadastrar Evento
            </button>
        </form>
    </div>

    <hr>

    <h3>Eventos Cadastrados</h3>

    <div class="table-responsive">
        <table class="table table-custom text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Capacidade</th>
                    <th>Data</th>
                    <th>Local</th>
                    <th>Horário</th>
                    <th>Vincular</th>
                    <th>Relatório</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $eventos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($evento->id); ?></td>
                        <td><strong><?php echo e($evento->nome); ?></strong></td>
                        <td><?php echo e($evento->capacidade); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($evento->data)->format('d/m/Y')); ?></td>
                        <td><?php echo e($evento->local); ?></td>
                        <td><?php echo e($evento->horario); ?></td>
                        
                        <!-- Botão Limpo para abrir o Modal -->
                        <td>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalVincular<?php echo e($evento->id); ?>">
                                ➕ Vincular
                            </button>
                        </td>

                        <td>
                            <a href="<?php echo e(route('eventos.relatorio', $evento->id)); ?>" class="btn btn-pink btn-sm">
                                📊 Ver Alunos (<?php echo e($evento->alunos->count()); ?>)
                            </a>
                        </td>

                        <td>
                            <form action="<?php echo e(route('eventos.destroy', $evento->id)); ?>" method="POST" onsubmit="return confirm('Deseja realmente excluir?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Nenhum evento cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modais de Vinculação -->
    <?php $__currentLoopData = $eventos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="modalVincular<?php echo e($evento->id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #ff5e9c; color: white;">
                        <h5 class="modal-title fw-bold">Vincular a <?php echo e($evento->nome); ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    
                    <form action="<?php echo e(route('eventos.vincular', $evento->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="modal-body text-start">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Turma Inteira</label>
                                <select name="turma_id" class="form-select">
                                    <option value="">Selecione uma Turma...</option>
                                    <?php $__currentLoopData = $turmas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $turma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($turma->id); ?>"><?php echo e($turma->nome); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="text-center text-muted fw-bold my-2">- OU -</div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Aluno Individual</label>
                                <select name="aluno_id" class="form-select">
                                    <option value="">Selecione um Aluno...</option>
                                    <?php $__currentLoopData = $alunos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aluno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($aluno->id); ?>"><?php echo e($aluno->nome); ?> (<?php echo e($aluno->turma->nome ?? 'Sem Turma'); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-pink">Salvar Vínculo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/eventos/index.blade.php ENDPATH**/ ?>