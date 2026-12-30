@extends('admin.tema')

@section('css')
    <link rel="stylesheet" href="{{ asset('admin/dist/css/chat.css') }}">
    @if (config('broadcasting.default') === 'pusher')
        @vite('resources/js/echo.js')
    @endif
@endsection

@section('master')
    <livewire:chat-component />
@endsection
