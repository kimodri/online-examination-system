{{-- resources/views/settings/faculty.blade.php
     Dispatched from the shared `settings.view` route based on the logged-in user's role.
--}}
@extends('layouts.faculty')

@section('title', 'Settings')

@section('content')
    <div class="page-head">
        <div>
            <h1>Settings</h1>
            <p class="page-head__subtitle">Manage your account preferences and portal experience.</p>
        </div>
    </div>

    @include('partials.settings-form')
@endsection
