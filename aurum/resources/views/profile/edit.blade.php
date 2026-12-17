@extends('layouts.app')

@section('title', 'Профиль — AURUM')

@section('content')
<div class="container-x py-16">
    <div class="label-caps">Личный кабинет</div>
    <h1 class="mt-3 font-display text-5xl font-light">Профиль</h1>
    <div class="mt-10 grid max-w-4xl gap-8">
        <div class="border border-line bg-surface p-8">@include('profile.partials.update-profile-information-form')</div>
        <div class="border border-line bg-surface p-8">@include('profile.partials.update-password-form')</div>
        <div class="border border-red-900/40 bg-surface p-8">@include('profile.partials.delete-user-form')</div>
    </div>
</div>
@endsection
