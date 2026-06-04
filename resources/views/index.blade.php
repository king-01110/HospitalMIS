@extends('layouts.master')

@section('title', 'Account Settings')

@section('content')
    <div class="container">
        <h4>Account Settings</h4>
        <!-- Add your settings form here -->
        <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        <!-- Form fields for updating user settings -->
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
@endsection
