@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<h2>Inspection Reports</h2>

<p>
    Quick reports:
    <a href="{{ route('reports.index') }}">Inspection Register</a> |
    <a href="{{ route('reports.index', ['priority' => 'Urgent']) }}">Urgent Follow-up</a>
</p>

<form method="GET" action="{{ route('reports.index') }}" class="filters">
    <div>
        <label for="site_type">Site Type</label>
        <select id="site_type" name="site_type">
            <option value="">All</option>
            @foreach (\App\Models\MuralInspection::SITE_TYPES as $type)
                <option value="{{ $type }}" @selected(request('site_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <option value="">All</option>
            @foreach (['Routine', 'Scheduled', 'Urgent'] as $p)
                <option value="{{ $p }}" @selected(request('priority') === $p)>{{ $p }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="mural_code">Mural Code</label>
        <select id="mural_code" name="mural_code">
            <option value="">All</option>
            @foreach ($muralCodes as $code)
                <option value="{{ $code }}" @selected(request('mural_code') === $code)>{{ $code }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('reports.index') }}" class="btn btn-gray">Reset Filters</a>
    </div>
</form>

<p style="margin-top:16px">
    {{-- request()->query() carries the current filters into the exports --}}
    <a href="{{ route('reports.pdf', request()->query()) }}" class="btn">Export PDF</a>
    <a href="{{ route('reports.excel', request()->query()) }}" class="btn">Export Excel</a>
</p>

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
                <td><span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7">No inspections match the selected filters.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection