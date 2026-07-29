<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff0f6;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .card-header {
            background: linear-gradient(135deg, #ff69b4, #ff1493);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }

        .form-label {
            color: #c2185b;
            font-weight: 600;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.25rem rgba(255, 105, 180, 0.25);
        }

        .form-check-input:checked {
            background-color: #ff1493;
            border-color: #ff1493;
        }

        .btn-success {
            background-color: #ff69b4;
            border-color: #ff69b4;
        }

        .btn-success:hover {
            background-color: #ff1493;
            border-color: #ff1493;
        }

        .btn-secondary {
            background-color: #f8bbd0;
            border-color: #f8bbd0;
            color: #880e4f;
        }

        .btn-secondary:hover {
            background-color: #f48fb1;
            border-color: #f48fb1;
            color: #880e4f;
        }

        h4 {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0"> Adicionar Novo Evento</h4>
            </div>

            <div class="card-body">
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('eventos.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text"
                               class="form-control"
                               id="nome"
                               name="nome"
                               value="<?php echo e(old('nome')); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="capacidade" class="form-label">Capacidade</label>
                        <input type="number"
                               class="form-control"
                               id="capacidade"
                               name="capacidade"
                               value="<?php echo e(old('capacidade')); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="data" class="form-label">Data</label>
                        <input type="date"
                               class="form-control"
                               id="data"
                               name="data"
                               value="<?php echo e(old('data')); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="local" class="form-label">Local</label>
                        <input type="text"
                               class="form-control"
                               id="local"
                               name="local"
                               value="<?php echo e(old('local')); ?>"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="horario" class="form-label">Horário</label>
                        <input type="time"
                               class="form-control"
                               id="horario"
                               name="horario"
                               value="<?php echo e(old('horario')); ?>"
                               required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo e(route('eventos.index')); ?>" class="btn btn-secondary">
                            Voltar
                        </a>

                        <button type="submit" class="btn btn-success">
                            Salvar Evento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/eventos/create.blade.php ENDPATH**/ ?>