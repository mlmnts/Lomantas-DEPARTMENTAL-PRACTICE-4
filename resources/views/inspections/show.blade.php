@extends('layouts.app')
@section('title', 'Inspection Details')

@section('content')
<h2>{{ $inspection->mural_name }} ({{ $inspection->mural_code }})</h2>

<table>
    <tr><th>Site Type</th><td>{{ $inspection->site_type }}</td></tr>
    <tr><th>Inspection Date</th><td>{{ $inspection->inspection_date->format('M d, Y') }}</td></tr>
    <tr><th>Condition</th><td>{{ $inspection->condition }}</td></tr>
    <tr><th>Affected Area</th><td>{{ $inspection->affected_area_percent }}%</td></tr>
    <tr><th>Follow-up Priority</th>
        <td><span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span></td></tr>
    <tr><th>Notes</th><td>{{ $inspection->inspection_notes }}</td></tr>
    <tr><th>Recorded By</th><td>{{ $inspection->user->name }}</td></tr>
</table>

<br>
<a href="{{ route('inspections.edit', $inspection) }}" class="btn">Edit</a>
<a href="{{ route('inspections.index') }}" class="btn btn-gray">Back</a>
@endsection