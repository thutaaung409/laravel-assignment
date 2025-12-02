<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>


<body>
    {{-- <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ $product->name }}">

        <label>Price:</label>
        <input type="number" name="price" value="{{ $product->price }}">

        <label>Description:</label>
        <textarea name="description">{{ $product->description }}</textarea>

        <button type="submit">Update</button>
    </form> --}}

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Edit Product</div>
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                <div class="card-body">
                    <label for="name" class="form-input-label mb-2">Name:</label>
                    <input type="text" class="form-control" placeholder="Enter Product Name" name="name" value="{{ $product->name }}"/>
                    <label for="price" class="form-input-label mb-2">Price:</label>
                    <input type="number" class="form-control" placeholder="mmk" name="price" value="{{ $product->price }}"/>
                    <div class="mb-2">
                     <label for="description" class="form-label" class="ms-2">Description:</label>
                    <textarea class="form-control" id="description" rows="3">{{ $product->description }}</textarea>
                </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-outline-primary btn-sm me-2">Create</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>


</body>

</html>
