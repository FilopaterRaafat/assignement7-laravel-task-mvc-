<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php if(session('error')): ?>
    <div class="alert alert-danger">
        <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>
    <?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">number</th>
                <th scope="col">title</th>
                <th scope="col">price</th>
                <th scope="col">duration</th>
                <th scope="col">students</th>
                <th>Action</th>
            </tr>
        </thead>
        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <th scope="row"><?php echo e($loop->iteration); ?></th>
            <td><?php echo e($course->title); ?></td>
            <td><?php echo e($course->price); ?></td>
            <td><?php echo e($course->duration); ?></td>
            <td><?php echo e($course->students_count); ?></td>
            <td>
                <a href="<?php echo e(route('courses.edit', $course->id)); ?>" class="btn btn-primary">Edit</a>
                <form action="<?php echo e(route('courses.destroy', $course->id)); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
    <?php echo e($courses ->links('pagination::bootstrap-5')); ?>

</body>

</html><?php /**PATH C:\xampp\htdocs\Courses-FR\resources\views/courses/index.blade.php ENDPATH**/ ?>