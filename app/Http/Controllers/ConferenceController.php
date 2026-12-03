<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    /**
     * Display the list of conferences (public page).
     */
    public function index(): View
    {
        $conferences = Conference::orderByDesc('date')->paginate(10);

        return view('conferences.index', compact('conferences'));
    }

    /**
     * Display a single conference (public page, read-only).
     */
    public function show(Conference $conference): View
    {
        return view('conferences.show', compact('conference'));
    }

    /**
     * Show the form for creating a conference.
     */
    public function create(): View
    {
        return view('conferences.create');
    }

    /**
     * Store a newly created conference.
     */
    public function store(ConferenceRequest $request): RedirectResponse
    {
        Conference::create($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.created'));
    }

    /**
     * Show the form for editing a conference.
     */
    public function edit(Conference $conference): View
    {
        return view('conferences.edit', compact('conference'));
    }

    /**
     * Update the given conference.
     */
    public function update(ConferenceRequest $request, Conference $conference): RedirectResponse
    {
        $conference->update($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.updated'));
    }

    /**
     * Remove the given conference.
     */
    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.deleted'));
    }
}
