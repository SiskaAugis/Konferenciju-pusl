@extends('layouts.app')

@section('title', __('conferences.create_title'))

@section('content')
    <div class="panel">
        <h1>{{ __('conferences.create_title') }}</h1>

        <form method="POST" action="{{ route('conferences.store') }}" novalidate>
            @csrf

            @include('conferences._form')

            <button type="submit" class="btn btn-primary btn-lg me-2">{{ __('conferences.buttons.add') }}</button>
            <a href="{{ route('conferences.index') }}" class="btn btn-outline-secondary">
                {{ __('common.actions.cancel') }}
            </a>
        </form>
    </div>
@endsection
