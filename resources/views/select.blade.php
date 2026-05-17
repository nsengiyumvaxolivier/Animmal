<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Add-animal</title>
</head>
<body>
   
    <div class="container-fluid vh-100 bg-primary py-5">
       <div class="table-responsive bg-white p-3 w-100 container">
        @if(session('ok'))
        <script>
            alert('animal deleted');
        </script>
        @endif
         @if(session('update'))
        <script>
            alert('animal updated');
        </script>
          @endif
        <div class="d-flex justify-content-end p-2"><a href="/insert" class="btn btn-success fw-bold">Add Animal</a></div>
        <table class="table">
            <tr><th>#</th><th>Animal Name</th><th>Animal Type</th>
            <th>Animal Age</th>
            <th>Action</th>
        </tr>
        @foreach($animals as $a)
        <tr>
            <td>{{$a->id}}</td>
            <td>{{$a->name}}</td>
            <td>{{$a->type}}</td>
            <td>{{$a->age}}</td>
            <td>
                <a href="/delete-animal/{{$a->id}}" class="btn btn-sm btn-danger">Delete</a>
                <a href="/update-animal/{{$a->id}}" class="btn btn-sm btn-primary">Update</a>
            </td>
        </tr>
        @endforeach
        </table>
       </div>
    </div>
  
</body>
</html>