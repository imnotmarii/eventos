<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Turmas e Alunos</title>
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
            margin-top: 1rem;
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
    </style>
</head>
<body class="container py-4">

    <!-- Menu de Navegação Superior -->
    <nav class="navbar navbar-expand-lg card-custom mb-4 py-2 px-3">
        <div class="container-fluid p-0">
            <span class="navbar-brand fw-bold" style="color: #b80058;">Sistema de Eventos</span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-danger">📊 Painel Geral (Dashboard)</a>
                <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-outline-danger">🎉 Eventos</a>
                <a href="<?php echo e(route('cadastro.turma.aluno')); ?>" class="btn btn-pink">🎓 Turmas e Alunos</a>
                <a href="<?php echo e(route('importacao.index')); ?>" class="btn btn-outline-danger">📥 Central de Unificação</a>
            </div>
        </div>
    </nav>

    <h2>Cadastrar Aluno</h2>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Formulário de Cadastro do Aluno -->
    <div class="card-custom">
        <form action="<?php echo e(route('alunos.store')); ?>" method="POST">
            <?php echo csrf_field(); ?> 

            <div class="mb-3">
                <label class="form-label fw-bold">Nome do Aluno</label>
                <input type="text" name="nome" class="form-control" required placeholder="Ex: Maria Silva">
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Idade</label>
                    <input type="number" name="idade" class="form-control" required placeholder="Ex: 17">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">RG/CPF</label>
                    <input type="text" name="rg_cpf" class="form-control" required placeholder="Ex: 000.000.000-00">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Turma</label>
                <input type="text" name="nome_turma" class="form-control" required placeholder="Digite a turma (Ex: Turma A ou Turma B)">
            </div>

            <button type="submit" class="btn btn-pink">
                Cadastrar Aluno
            </button>
        </form>
    </div>

    <hr style="border-color: #f7a4ca; opacity: 0.5;" class="my-4">

    <h3>Alunos</h3>

    <!-- Tabela de Alunos -->
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Data de Nascimento</th>
                    <th>RG/CPF</th>
                    <th>Turma->Nome</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $alunos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aluno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($aluno->nome); ?></td>
                        <td><?php echo e($aluno->idade); ?></td>
                        <td>
                            <?php if($aluno->data_nascimento): ?>
                                <?php echo e(\Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y')); ?>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($aluno->rg_cpf); ?></td>
                        <td><?php echo e($aluno->turma->nome ?? 'Sem Turma'); ?></td>
                        <td>
                            <form action="<?php echo e(route('alunos.destroy', $aluno->id)); ?>" method="POST" onsubmit="return confirm('Deseja realmente excluir este aluno?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Nenhum aluno cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/alunos/index.blade.php ENDPATH**/ ?>