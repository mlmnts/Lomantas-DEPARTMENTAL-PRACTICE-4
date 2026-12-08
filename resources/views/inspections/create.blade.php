@extends('layouts.app')
@section('title', 'Add Inspection')

@section('content')
<h2>Add Inspection</h2>
<form method="POST" action="{{ route('inspections.store') }}">
    @csrf
    @include('inspections._form')
    <br><br>
    <button type="submit" class="btn">Save</button>
    <a href="{{ route('inspections.index') }}" class="btn btn-gray">Cancel</a>
</form>
@endsection