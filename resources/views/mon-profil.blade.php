@extends('layouts.app')

@section('page-title', 'Mon Profil')
@section('page-subtitle', 'Mes informations personnelles')

@section('content')
<div class="card max-w-2xl mx-auto text-center">
    <div class="text-6xl mb-4">👤</div>
    <h2 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
    <p class="text-gray-500">{{ Auth::user()->email }}</p>
    <p class="text-sm text-gray-400 mt-2">Membre depuis : {{ Auth::user()->created_at->format('d/m/Y') }}</p>

    <div class="mt-6 flex justify-center gap-4">
        <a href="{{ route('dashboard') }}" class="btn-primary">
            <i class="fas fa-arrow-left mr-2"></i> Dashboard
        </a>
    </div>
</div>
@endsection