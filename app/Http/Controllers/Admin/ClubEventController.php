<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubEvent;
use Illuminate\Http\Request;

class ClubEventController extends Controller
{
    public function index()
    {
        return view('admin.events.index', ['events' => ClubEvent::with('club')->latest('starts_at')->paginate(10)]);
    }

    public function create()
    {
        return $this->form(new ClubEvent);
    }

    public function store(Request $request)
    {
        ClubEvent::create($this->validated($request));

        return redirect()->route('admin.events.index')->with('status', 'Agenda ditambahkan.');
    }

    public function edit(ClubEvent $event)
    {
        return $this->form($event);
    }

    public function update(Request $request, ClubEvent $event)
    {
        $event->update($this->validated($request));

        return redirect()->route('admin.events.index')->with('status', 'Agenda diperbarui.');
    }

    public function destroy(ClubEvent $event)
    {
        $event->delete();

        return back()->with('status', 'Agenda dihapus.');
    }

    private function form(ClubEvent $event)
    {
        return view('admin.events.form', ['event' => $event, 'clubs' => Club::orderBy('name')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'club_id' => ['required', 'exists:clubs,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);
    }
}
