<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container mt-4">
        <form action="<?php echo e(route('courses.update', $course->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">title</label>
                <input type="text" name="title" class="form-control" value="<?php echo e($course->title); ?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">description</label>
                <input type="text" name="description" class="form-control" value="<?php echo e($course->description); ?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">price</label>
                <input type="number" name="price" class="form-control" value="<?php echo e($course->price); ?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">duration</label>
                <input type="number" name="duration" class="form-control" value="<?php echo e($course->duration); ?>">
            </div>
            <button type="submit" class="btn btn-primary">save</button>
        </form>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\Courses-FR\resources\views/courses/edit.blade.php ENDPATH**/ ?>