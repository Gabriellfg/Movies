<?php $__env->startSection('conteudo'); ?>
    <p>Bem vindo ao Little Keep!!!</p>
    <p><a href="<?php echo e(@route('keep.create')); ?>">+ Adicionar Nota</a></p>
    <p><a href="<?php echo e(@route('keep.trash')); ?>">Ver notas apagadas</a></p>
    <hr>

    <?php if(session('mensagem')): ?>
        <div><?php echo e(session('mensagem')); ?> 😎</div>
    <?php endif; ?>

    <div style="display: flex; flex-direction: row; flex-wrap: wrap;">
    <?php $__currentLoopData = $notas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div style="color: white; background-color:<?php echo e($nota['cor']); ?>; margin: 5px; padding-left: 5px; width: 600px; height: 300px;">
            <?php echo e($nota['nota']); ?>

            <br><br>

            <?php if($nota['imagem']): ?>
                <img src="<?php echo e(asset('storage/'.$nota['imagem'])); ?>" width="300px">

                <br><br>
            <?php endif; ?>
            
            Criada: <?php echo e(\Carbon\carbon::parse($nota['created_at']) -> diffForHumans()); ?>

            <br>

            <?php if($nota['created_at'] != $nota['updated_at']): ?>
                Editada: <?php echo e(\Carbon\carbon::parse($nota['updated_at']) -> diffForHumans()); ?>

            <?php endif; ?>
            <br><br>

            <a href="<?php echo e(route('keep.edit', $nota['id'])); ?>" style="text-decoration: none;">✏️</a>
            <a href="<?php echo e(route('keep.delete', $nota['id'])); ?>" style="text-decoration: none;">❌</a>
        </div>
        
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('keep/_base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\gabriel.050708\Documents\laravel-master\resources\views/keep/index.blade.php ENDPATH**/ ?>