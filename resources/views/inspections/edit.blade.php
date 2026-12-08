@extends('layouts.app')
@section('title', 'Edit Inspection')

@section('content')
<h2>Edit Inspection</h2>
<form method="POST" action="{{ route('inspections.update', $inspection) }}">
    @csrf
    @method('PUT')
    @include('inspections._form')
    <br><br>
    <button type="submit" class="btn">Update</button>
    <a href="{{ route('inspections.index') }}" class="btn btn-gray">Cancel</a>
</form>
@endsection