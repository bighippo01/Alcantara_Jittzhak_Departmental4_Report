
<!DOCTYPE html>
<html>
<head>
    <title>Mural Inspections</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">
        Public Mural Condition Monitoring System
    </h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Mural Inspection Records</h4>
        </div>

        <div class="card-body">

            <a href="{{ route('inspections.create') }}"
               class="btn btn-success mb-3">
                Add Inspection
            </a>

            <a href="{{ route('reports.index') }}"
               class="btn btn-info mb-3">
                Reports
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">
    Back to Dashboard
</a>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <tr class="table-dark">
                        <th>Mural Code</th>
                        <th>Mural Name</th>
                        <th>Site Type</th>
                        <th>Date</th>
                        <th>Condition</th>
                        <th>Affected Area</th>
                        <th>Priority</th>
                        <th>Actions</th>
                    </tr>

                    @foreach($inspections as $inspection)
                    <tr>
                        <td>{{ $inspection->mural_code }}</td>
                        <td>{{ $inspection->mural_name }}</td>
                        <td>{{ $inspection->site_type }}</td>
                        <td>{{ $inspection->inspection_date }}</td>
                        <td>{{ $inspection->condition }}</td>
                        <td>{{ $inspection->affected_area_percent }}%</td>
                        <td>{{ $inspection->follow_up_priority }}</td>

                        <td>
                            <a href="{{ route('inspections.show', $inspection->id) }}"
                               class="btn btn-info btn-sm">View</a>

                            <a href="{{ route('inspections.edit', $inspection->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('inspections.destroy', $inspection->id) }}"
                                  method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this inspection?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
