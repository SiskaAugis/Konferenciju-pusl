@extends('layouts.app')

@section('title', __('conferences.edit_title'))

@section('content')
    <div class="panel">
        <h1>{{ __('conferences.edit_title') }}</h1>

        <form method="POST" action="{{ route('conferences.update', $conference) }}" novalidate>
            @csrf
            @method('PUT')

            @include('conferences._form', ['conference' => $conference])

            <button type="submit" class="btn btn-primary btn-lg me-2">{{ __('conferences.buttons.update') }}</button>
            <a href="{{ route('conferences.index') }}" class="btn btn-outline-secondary">
                {{ __('common.actions.cancel') }}
            </a>
        </form>
    </div>
@endsection
