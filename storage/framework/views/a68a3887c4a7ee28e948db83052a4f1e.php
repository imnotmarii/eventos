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

        .badge-turma {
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
                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-danger">
                    📊 Painel Geral
                </a>
                <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-outline-danger">
                    🎉 Eventos
                </a>
                <a href="<?php echo e(route('cadastro.turma.aluno')); ?>" class="btn btn-pink">
                    🎓 Turmas e Alunos
                </a>
                <a href="<?php echo e(route('importacao.index')); ?>" class="btn btn-outline-danger">
                    📥 Central de Unificação
                </a>
            </div>
        </div>
    </nav>

    <h2 class="mb-4">Gestão de Turmas e Alunos</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Formulário de Nova Turma -->
        <div class="col-md-6">
            <div class="card-custom">
                <h4 class="mb-3">➕ Cadastrar Turma</h4>
               <form action="<?php echo e(route('turmas.store')); ?>" method="POST">
                 <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome da Turma</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: 3º Ano A - Ensino Médio" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Salvar Turma</button>
                </form>
            </div>
        </div>

        <!-- Formulário de Novo Aluno -->
        <div class="col-md-6">
            <div class="card-custom">
                <h4 class="mb-3">👤 Cadastrar Aluno</h4>
               <form action="<?php echo e(route('alunos.store')); ?>" method="POST">
                 <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome do Aluno</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: Ana Beatriz" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Selecione a Turma</label>
                        <select name="turma_id" class="form-select" required>
                            <option value="">Selecione uma turma...</option>
                            <?php $__currentLoopData = $turmas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $turma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($turma->id); ?>"><?php echo e($turma->nome); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Salvar Aluno</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabela de Alunos e Turmas Cadastrados -->
    <div class="card-custom mt-2">
        <h4 class="mb-3">📋 Alunos Cadastrados</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Aluno</th>
                        <th>Turma</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $alunos ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aluno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>#<?php echo e($aluno->id); ?></td>
                            <td class="fw-bold"><?php echo e($aluno->nome); ?></td>
                            <td>
                                <span class="badge badge-turma">
                                    <?php echo e($aluno->turma->nome ?? 'Sem Turma'); ?>

                                </span>
                            </td>
                            <td class="text-end">
                                <form action="<?php echo e(route('alunos.destroy', $aluno->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir este aluno?')">
                                        🗑️ Excluir
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Nenhum aluno cadastrado ainda.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/cadastro_turma_aluno.blade.php ENDPATH**/ ?>