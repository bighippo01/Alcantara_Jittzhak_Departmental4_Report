
<!DOCTYPE html>
<html>
<head>
    <title>Edit Inspection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card">
        <div class="card-header bg-warning">
            <h4>Edit Inspection</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('inspections.update', $inspection->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Mural Code</label>
                    <input type="text" name="mural_code"
                           class="form-control"
                           value="{{ old('mural_code', $inspection->mural_code) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Mural Name</label>
                    <input type="text" name="mural_name"
                           class="form-control"
                           value="{{ old('mural_name', $inspection->mural_name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Site Type</label>
                    <select name="site_type" class="form-select" required>
                        @foreach(['Park', 'School', 'Public Market', 'Community Center'] as $type)
                            <option value="{{ $type }}"
                                {{ old('site_type', $inspection->site_type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Inspection Date</label>
                    <input type="date" name="inspection_date"
                           class="form-control"
                           value="{{ old('inspection_date', $inspection->inspection_date) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Condition</label>
                    <select name="condition" class="form-select" required>
                        @foreach(['Good', 'Faded', 'Peeling', 'Damaged'] as $condition)
                            <option value="{{ $condition }}"
                                {{ old('condition', $inspection->condition) == $condition ? 'selected' : '' }}>
                                {{ $condition }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Affected Area (%)</label>
                    <input type="number" name="affected_area_percent"
                           class="form-control" min="0" max="100"
                           value="{{ old('affected_area_percent', $inspection->affected_area_percent) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Inspection Notes</label>
                    <textarea name="inspection_notes"
                              class="form-control" required>{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Update Inspection
                </button>

                <a href="{{ route('inspections.index') }}"
                   class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
