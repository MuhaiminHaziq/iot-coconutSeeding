@extends('layouts.app')

@section('title', 'Smart Coconut Nursery Dashboard')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
    {{-- Main Dashboard Content --}}
    <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto p-6 space-y-6">
        <livewire:nursery-monitor />
        <livewire:actuator-override />
        <livewire:wifi-settings />
        <livewire:alert-log-table />
    </main>
@endsection
