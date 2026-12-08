@extends('layouts.app')
@section('title', 'Login')

@section('content')
<h2>Administrator Login</h2>

<form method="POST" action="{{ route('login.attempt') }}">
    @csrf

    <label for="login">Email or Username</label>
    <input type="text" id="login" name="login" value="{{ old('login') }}" autofocus>
    @error('login') <div class="error">{{ $message }}</div> @enderror

    <label for="password">Password</label>
    <input type="password" id="password" name="password">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <br><br>
    <button type="submit" class="btn">Login</button>
</form>
@endsection