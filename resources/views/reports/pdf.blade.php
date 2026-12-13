
<!DOCTYPE html>
<html>
<head>
    <title>Mural Inspection Report</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px; }
        th { background-color: #dddddd; }
    </style>
</head>
<body>

<h2>Public Mural Condition Monitoring System</h2>
<h3>Inspection Report</h3>

<table>
    <thead>
        <tr>
            <th>Mural Code</th>
            <th>Mural Name</th>
            <th>Site Type</th>
            <th>Date</th>
            <th>Condition</th>
            <th>Affected Area</th>
            <th>Notes</th>
            <th>Priority</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inspections as $inspection)
            <tr>
                <td>{{ $inspection->mural_code }}</td>
                <td>{{ $inspection->mural_name }}</td>
                <td>{{ $inspection->site_type }}</td>
                <td>{{ $inspection->inspection_date }}</td>
                <td>{{ $inspection->condition }}</td>
                <td>{{ $inspection->affected_area_percent }}%</td>
                <td>{{ $inspection->inspection_notes }}</td>
                <td>{{ $inspection->follow_up_priority }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
