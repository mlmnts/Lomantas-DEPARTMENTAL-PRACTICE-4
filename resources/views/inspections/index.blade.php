@extends('layouts.app')
@section('title', 'Inspections')

@section('content')
<h2>Mural Inspections</h2>
<a href="{{ route('inspections.create') }}" class="btn">+ Add Inspection</a>

<table>
    <thead>
        <tr>
            <th>Code</th><th>Mural</th><th>Site</th><th>Date</th>
            <th>Condition</th><th>Area %</th><th>Priority</th><th>Actions</th>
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
                <td><span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span></td>
                <td>
                    <a href="{{ route('inspections.show', $inspection) }}">View</a> |
                    <a href="{{ route('inspections.edit', $inspection) }}">Edit</a> |
                    <form method="POST" action="{{ route('inspections.destroy', $inspection) }}"
                          style="display:inline"
                          onsubmit="return confirm('Delete this inspection?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color:#c0392b;background:none;border:0;cursor:pointer">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">No inspections recorded yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection