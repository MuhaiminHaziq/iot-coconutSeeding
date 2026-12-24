@extends('layouts.app')

@section('title', 'Recent Telemetry & ML Outputs | Smart Coconut Seedling IoT Monitor')

@section('content')
    <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 sm:py-8">
        <div class="mb-4 px-1">
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-stone-900 dark:text-stone-50">
                Recent Telemetry &amp; ML Outputs
            </h2>
            <p class="text-xs sm:text-sm text-stone-500 dark:text-stone-400 mt-1">
                Historical sensor packets and Decision Tree classifications
            </p>
        </div>

        <livewire:recent-telemetry-table :standalone="true" />
    </main>
@endsection
