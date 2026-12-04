@extends('layouts.app')

@section('title', 'Dashboard')
@section('container-class', 'wide')
<!-- 
@section('content') -->
    <div class="card">
        <h1>Dashboard</h1>

        <p class="meta">
            Welcome, <strong>{{ auth()->user()->username }}</strong>.<br>
            <strong>Role:</strong> {{ auth()->user()->role->name ?? 'No role' }}<br>
            <strong>Status:</strong> {{ auth()->user()->status }}
        </p>

        <hr>

        <p class="meta">
            This is a temporary placeholder. The real dashboard, filtered by role and
            access/clearance level, will be provided by <strong>DashboardController</strong>
            in a later stage.
        </p>
    </div>
@endsection
