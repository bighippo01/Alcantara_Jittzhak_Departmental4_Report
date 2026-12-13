
<!DOCTYPE html>
<html>
<head>
    <title>View Inspection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Inspection Details</h4>
        </div>

        <div class="card-body">

            <p><strong>Mural Code:</strong> {{ $inspection->mural_code }}</p>
            <p><strong>Mural Name:</strong> {{ $inspection->mural_name }}</p>
            <p><strong>Site Type:</strong> {{ $inspection->site_type }}</p>
            <p><strong>Inspection Date:</strong> {{ $inspection->inspection_date }}</p>
            <p><strong>Condition:</strong> {{ $inspection->condition }}</p>
            <p><strong>Affected Area:</strong> {{ $inspection->affected_area_percent }}%</p>
            <p><strong>Inspection Notes:</strong> {{ $inspection->inspection_notes }}</p>
            <p><strong>Follow-up Priority:</strong> {{ $inspection->follow_up_priority }}</p>

            <a href="{{ route('inspections.index') }}"
               class="btn btn-secondary">Back</a>

            <a href="{{ route('inspections.edit', $inspection->id) }}"
               class="btn btn-warning">Edit</a>
               <a href="{{ route('dashboard') }}" class="btn btn-secondary">
    Back to Dashboard
</a>

        </div>
    </div>

</div>

</body>
</html>
