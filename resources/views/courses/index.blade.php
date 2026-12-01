<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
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
        @foreach ($courses as $course)
        <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{$course->title}}</td>
            <td>{{$course->price}}</td>
            <td>{{$course->duration}}</td>
            <td>{{$course->students_count}}</td>
            <td>
                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {{ $courses ->links('pagination::bootstrap-5') }}
</body>

</html>