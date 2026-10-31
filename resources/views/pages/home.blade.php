@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Welcome to the {{ config('app.name') }}</h1>
    <p>A simple Point-of-Sale application built with Laravel, rebuilt from the CodeIgniter version in TFA1.</p>
    <a class="btn" href="{{ route('customers') }}">View Customer Accounts</a>
    <a class="btn" href="{{ route('users') }}">View User Accounts</a>
    <a class="btn" href="{{ route('about') }}">About this app</a>
</div>
@endsection
