@extends('layouts.app')
@section('title', 'Login Admin')

@section('content')
<form method="POST" action="{{ route('login') }}" class="card mx-auto max-w-sm space-y-4">
    @csrf
    <h1 class="text-2xl font-bold">Login Admin</h1>
    <label class="block text-sm">Email
        <input type="email" name="email" value="{{ old('email') }}" class="input mt-1" required autofocus>
    </label>
    <label class="block text-sm">Password
        <input type="password" name="password" class="input mt-1" required>
    </label>
    @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    <button class="btn w-full">Masuk</button>
</form>
@endsection
