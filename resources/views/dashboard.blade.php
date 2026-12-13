
<!DOCTYPE html>
<html>
<head>
    <title>Mural Monitoring Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>Public Mural Condition Monitoring System</h2>
    <p>Welcome, Administrator!</p>

    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            Administrator Dashboard
        </div>

        <div class="card-body">

            <h5>Welcome to the Mural Monitoring System</h5>

            <p>
                Manage mural inspections and monitor the
                condition of public artworks.
            </p>

            <a href="{{ route('inspections.index') }}"
               class="btn btn-primary">
                Manage Inspections
            </a>

            <a href="{{ route('inspections.create') }}"
               class="btn btn-success">
                Add Inspection
            </a>

            <a href="{{ route('reports.index') }}"
               class="btn btn-info">
                View Reports
            </a>

            <hr>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>
