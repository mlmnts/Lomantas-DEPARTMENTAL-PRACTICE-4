<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Mural Inspection Report</h2>
    <table>
        <thead>
            <tr>
                <th>Mural Code</th><th>Mural Name</th><th>Site Type</th><th>Date</th>
                <th>Condition</th><th>Area %</th><th>Priority</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inspections as $inspection)
                <tr>
                    <td>{{ $inspection->mural_code }}</td>
                    <td>{{ $inspection->mural_name }}</td>
                    <td>{{ $inspection->site_type }}</td>
                    <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                    <td>{{ $inspection->condition }}</td>
                    <td>{{ $inspection->affected_area_percent }}%</td>
                    <td>{{ $inspection->follow_up_priority }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No inspections match the selected filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>