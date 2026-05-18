<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('starts_at')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location'    => 'nullable|string|max:255',
            'organizer'   => 'nullable|string|max:150',
            'image'       => 'nullable|image|max:2048',
            'link'        => 'nullable|url|max:500',
            'starts_at'   => 'required|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);
        return redirect()->route('admin.eventos.index')->with('success', 'Evento creado.');
    }

    public function edit(Event $evento)
    {
        return view('admin.events.edit', compact('evento'));
    }

    public function update(Request $request, Event $evento)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location'    => 'nullable|string|max:255',
            'organizer'   => 'nullable|string|max:150',
            'image'       => 'nullable|image|max:2048',
            'link'        => 'nullable|url|max:500',
            'starts_at'   => 'required|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'is_active'   => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $evento->update($data);
        return redirect()->route('admin.eventos.index')->with('success', 'Evento actualizado.');
    }

    public function destroy(Event $evento)
    {
        $evento->delete();
        return redirect()->route('admin.eventos.index')->with('success', 'Evento eliminado.');
    }
}
