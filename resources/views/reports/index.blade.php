
<!DOCTYPE html>
<html>
<head>
    <title>Inspection Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">Inspection Reports</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Filter Inspection Records</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Site Type</label>
                        <select name="site_type" class="form-select">
                            <option value="">All Site Types</option>
                            <option value="Park" {{ request('site_type') == 'Park' ? 'selected' : '' }}>Park</option>
                            <option value="School" {{ request('site_type') == 'School' ? 'selected' : '' }}>School</option>
                            <option value="Public Market" {{ request('site_type') == 'Public Market' ? 'selected' : '' }}>Public Market</option>
                            <option value="Community Center" {{ request('site_type') == 'Community Center' ? 'selected' : '' }}>Community Center</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Follow-up Priority</label>
                        <select name="priority" class="form-select">
                            <option value="">All Priorities</option>
                            <option value="Urgent" {{ request('priority') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                            <option value="Scheduled" {{ request('priority') == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="Routine" {{ request('priority') == 'Routine' ? 'selected' : '' }}>Routine</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Mural Code</label>
                        <input type="text" name="mural_code" class="form-control"
                               value="{{ request('mural_code') }}"
                               placeholder="Enter mural code">
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Reset</a>
                <a href="{{ route('inspections.index') }}" class="btn btn-success">Back to Records</a>
                
<div class="mt-3 mb-3">
    <a href="{{ route('reports.pdf', request()->query()) }}"
       class="btn btn-danger">
        Download PDF
    </a>

    <a href="{{ route('reports.excel', request()->query()) }}"
       class="btn btn-success">
        Download Excel
    </a>
</div>

            </form>

            <hr>

            <h5 class="mb-3">Report Results</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Mural Code</th>
                            <th>Mural Name</th>
                            <th>Site Type</th>
                            <th>Inspection Date</th>
                            <th>Condition</th>
                            <th>Affected Area</th>
                            <th>Priority</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($inspections as $inspection)
                            <tr>
                                <td>{{ $inspection->mural_code }}</td>
                                <td>{{ $inspection->mural_name }}</td>
                                <td>{{ $inspection->site_type }}</td>
                                <td>{{ $inspection->inspection_date }}</td>
                                <td>{{ $inspection->condition }}</td>
                                <td>{{ $inspection->affected_area_percent }}%</td>
                                <td>{{ $inspection->follow_up_priority }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No inspection records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p><strong>Total Records:</strong> {{ $inspections->count() }}</p>

        </div>
    </div>
</div>

</body>
</html>
