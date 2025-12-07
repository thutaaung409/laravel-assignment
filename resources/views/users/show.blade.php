<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>User Details</h4>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <strong>Name:</strong>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="mb-3">
                    <strong>Email:</strong>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="mb-3">
                    <strong>Gender:</strong>
                    <p>{{ $user->gender }}</p>
                </div>

                <div class="mb-3">
                    <strong>Phone:</strong>
                    <p>{{ $user->phone }}</p>
                </div>

                <div class="mb-3">
                    <strong>Address:</strong>
                    <p>{{ $user->address }}</p>
                </div>

                <div class="mb-3">
                    <strong>Status:</strong>
                    <p>
                        @if ($user->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Expired</span>
                        @endif
                    </p>
                </div>

                <div class="mb-3">
                    <strong>Image:</strong><br>
                    <img src="{{ asset('userImages/' . $user->image)}}" alt="{{ $user->image}}" style="width: 100px; height:auto" class="mt-3" />
                </div>

            </div>

            <div class="card-footer">
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
