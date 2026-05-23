<html lang="en">
<head>
<meta charset="UTF-8">
<meta name = "viewport" content= "width=device-width, initial-scale=1.0">
<title>Document</title>
<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css'
,'resources/js/app.js']); ?>

</head>

<body>
<header>
    <?php echo $__env->yieldContent('header'); ?>
    <?php echo $__env->make('sidemenu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </header>

    <main>
    <?php echo $__env->yieldContent('maincontent'); ?>
    </main>

    <footer>
    <?php echo $__env->yieldContent('footer'); ?>
    </footer>
</body>

</html><?php /**PATH C:\Users\Ly Chhayhour\Herd\layoutlaravel\resources\views/layouts/default.blade.php ENDPATH**/ ?>