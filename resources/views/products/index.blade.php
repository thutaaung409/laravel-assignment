<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body>
    {{-- <h1>Product List</h1>
    <a href="{{ route('products.create') }}">Create New Product</a>
    @foreach ($products as $product)
        <p>{{ $product->id }} : {{ $product->name }}</p>
        <p>Price: {{ $product->price }} Ks</p>

        <a href="{{ route('products.show', ['id' => $product->id]) }}">show</a>
        <a href="{{ route('products.edit', ['id' => $product->id]) }}">edit</a>

        <form action="{{route('products.delete' , ['id' => $product->id])}}" method="POST">
            @csrf
            <button type="submit">Delete</button>
        </form>
    @endforeach --}}

    <div class="container">
        <h3 class="mt-4">Product List</h3>
        <a href="{{ route('products.create') }}" class="btn btn-outline-success btn-sm mb-4">Create New Product</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="bg-secondary text-white">ID</th>
                    <th class="bg-secondary text-white">NAME</th>
                    <th class="bg-secondary text-white">PRICE</th>
                    <th class="bg-secondary text-white">ACTION</th>

                </tr>
            </thead>
            <tbody>
                 @foreach ($products as $product)
                 <tr>
                    <td>{{$product['id']}}</td>
                    <td>{{$product['name']}}</td>
                    <td>{{$product['price']}}</td>
                    <td class="d-flex">
                        <a href="{{ route('products.show', ['id' => $product->id]) }}" class="btn btn-outline-secondary btn-sm">Show</a>
                        <a href="{{ route('products.edit', ['id' => $product->id]) }}" class="btn btn-outline-secondary btn-sm ms-2">Edit</a>
                        <form action="{{route('products.delete' , ['id' => $product->id])}}" method="POST">
                            @csrf
                            <button type="submit" class="ms-2 btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </td>
                 </tr>
                 @endforeach
            </tbody>
        </table>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>


    </div>



</body>

</html>
