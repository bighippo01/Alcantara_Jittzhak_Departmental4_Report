
<!DOCTYPE html>
<html>
<head>
    <title>Add Inspection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Add Mural Inspection</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('inspections.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Mural Code</label>
                    <input type="text" name="mural_code"
                           class="form-control" value="{{ old('mural_code') }}">
                    @error('mural_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Mural Name</label>
                    <input type="text" name="mural_name"
                           class="form-control" value="{{ old('mural_name') }}">
                    @error('mural_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Site Type</label>
                    <select name="site_type" class="form-select">
                        <option value="">Select Site Type</option>
                        <option>Park</option>
                        <option>School</option>
                        <option>Public Market</option>
                        <option>Community Center</option>
                    </select>
                    @error('site_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Inspection Date</label>
                    <input type="date" name="inspection_date"
                           class="form-control" value="{{ old('inspection_date') }}">
                    @error('inspection_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Condition</label>
                    <select name="condition" class="form-select">
                        <option value="">Select Condition</option>
                        <option>Good</option>
                        <option>Faded</option>
                        <option>Peeling</option>
                        <option>Damaged</option>
                    </select>
                    @error('condition')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Affected Area (%)</label>
                    <input type="number" name="affected_area_percent"
                           class="form-control" min="0" max="100"
                           value="{{ old('affected_area_percent') }}">
                    @error('affected_area_percent')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Inspection Notes</label>
                    <textarea name="inspection_notes"
                              class="form-control">{{ old('inspection_notes') }}</textarea>
                    @error('inspection_notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Save Inspection
                </button>

                <a href="{{ route('inspections.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
    Back to Dashboard
</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
