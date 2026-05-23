    

    <?php $__env->startSection('header'); ?>
    <h2>This is the header! </h2>

   
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('maincontent'); ?>
    <h1>Home</h1>

    <form action = "<?php echo e(route('formsubmitted')); ?>" method = "post">
    <?php echo csrf_field(); ?>
    <label for= "fulllname">Full name: </label>
    <input type = "text" id="fulllname" name= "fullname" placeholder = "Type your full name" required>
    <br><br>

    <label for = "email">Email:</label>
    <input type = "text" id="email" name="email" placeholder="Type your e-mail!" required>
    <br><br>
    <button type = "submit">Submit</button>
    
    </form>
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('footer'); ?>
    <h2>This is the footer!</h2>
    <?php $__env->stopSection(); ?>
    
    
   
<?php echo $__env->make('layouts.default', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ly Chhayhour\Herd\layoutlaravel\resources\views/home.blade.php ENDPATH**/ ?>