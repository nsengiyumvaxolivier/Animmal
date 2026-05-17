<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Add-animal</title>
</head>
<body>
    <form action="/update/{{$animal->id}}" method="post">
        @csrf
        @method('put')
    <div class="container-fluid vh-100 bg-primary py-5">
        <div class="form-group m-auto bg-white p-3 w-50">
           <h4>Edit Animal</h4>
           <hr>
           <label for="" class="form-lable">Animal Name</label>
           <input type="text" name="name" value="{{$animal->name}}" class="form-control">
           <label for="" class="form-lable">Animal Type</label>
           <input type="text" name="type" value="{{$animal->type}}" class="form-control">
           <label for="" class="form-lable">Animal Age</label>
           <input type="number" name="age" value="{{$animal->age}}" class="form-control">
           <div class="d-flex justify-content-end p-3" ><button class="btn btn-primary">Save Changes</button></div>
        </div>
    </div>
    </form>
</body>
</html>