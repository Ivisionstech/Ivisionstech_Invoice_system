@extends('layouts.app')
@section('title')
    {{ __('messages.employees') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column  ">
            @include('flash::message')
            <livewire:employee-table />
        </div>
    </div>
@endsection
