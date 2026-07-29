<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Unificação</title>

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
            margin-top: 1.5rem;
            margin-bottom: 1rem;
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
                <a href="<?php echo e(route('cadastro.turma.aluno')); ?>" class="btn btn-outline-danger">
                    🎓 Turmas e Alunos
                </a>
                <a href="<?php echo e(route('importacao.index')); ?>" class="btn btn-pink">
                    📥 Central de Unificação
                </a>
            </div>
        </div>
    </nav>

    <h2>Central de Unificação e Importação</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card-custom">
        <h5 class="fw-bold mb-3">Importar Dados em Lote (JSON / CSV / Excel)</h5>
        <p class="text-muted">Selecione o arquivo com as informações para importar diretamente no sistema.</p>
        
        <form action="<?php echo e(route('importacao.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Arquivo de Importação</label>
                <input type="file" class="form-control" name="arquivo" required>
            </div>
            <button type="submit" class="btn btn-pink">
                📥 Processar Importação
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/importacao/index.blade.php ENDPATH**/ ?>