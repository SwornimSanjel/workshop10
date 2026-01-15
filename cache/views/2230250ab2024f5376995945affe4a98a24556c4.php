

<?php $__env->startSection('content'); ?>

<form method="post" action="index.php?page=store">
    <p><input type="text" name="name" placeholder="Name" required></p>
    <p><input type="email" name="email" placeholder="Email" required></p>
    <p><input type="text" name="course" placeholder="Course" required></p>
    <button type="submit">Save</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/create.blade.php ENDPATH**/ ?>