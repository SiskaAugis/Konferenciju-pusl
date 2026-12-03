@extends('layouts.app')

@section('title', __('conferences.list_title'))

@section('content')
    <div class="page-heading">
        <h1>{{ __('conferences.list_title') }}</h1>

        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-highlight btn-lg">
                {{ __('common.nav.new_conference') }}
            </a>
        @endauth
    </div>

    @if ($conferences->isEmpty())
        <div class="alert alert-info">{{ __('conferences.empty') }}</div>
    @else
        <ul class="agenda">
            @foreach ($conferences as $conference)
                <li class="agenda-item {{ $conference->date->isPast() ? 'agenda-item--past' : '' }}">
                    @include('conferences._date_tile')

                    <div>
                        <h2 class="agenda-title">
                            <a href="{{ route('conferences.show', $conference) }}">{{ $conference->title }}</a>
                            @if ($conference->date->isPast())
                                <span class="status-tag">{{ __('conferences.past') }}</span>
                            @endif
                        </h2>
                        <p class="agenda-meta">
                            <span>{{ $conference->address }}</span>
                            <span>{{ __('conferences.countries.' . $conference->country) }}</span>
                            <span>{{ __('conferences.participants', ['count' => $conference->participants_count]) }}</span>
                        </p>
                    </div>

                    <div class="agenda-actions">
                        <a href="{{ route('conferences.show', $conference) }}"
                           class="btn btn-sm btn-outline-secondary">{{ __('common.actions.view') }}</a>

                        @auth
                            <a href="{{ route('conferences.edit', $conference) }}"
                               class="btn btn-sm btn-outline-primary">{{ __('common.actions.edit') }}</a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('conferences.destroy', $conference) }}"
                                    data-title="{{ $conference->title }}">
                                {{ __('common.actions.delete') }}
                            </button>
                        @endauth
                    </div>
                </li>
            @endforeach
        </ul>

        {{ $conferences->links() }}
    @endif

    @auth
        {{-- Delete confirmation modal (filled in by resources/js/app.js) --}}
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="" class="modal-content">
                    @csrf
                    @method('DELETE')

                    <div class="modal-header">
                        <h2 class="modal-title h5" id="deleteModalLabel">{{ __('conferences.delete_modal.title') }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.actions.close') }}"></button>
                    </div>
                    <div class="modal-body">
                        {{ __('conferences.delete_modal.question') }}
                        „<strong class="js-conference-title"></strong>“?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            {{ __('common.actions.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-danger">{{ __('conferences.delete_modal.confirm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endauth
@endsection
