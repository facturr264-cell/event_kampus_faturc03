<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('events.index',compact('events'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
     return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'nama_event' => 'required|string|max:255',
        'poster'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'tanggal'    => 'required|date',
        'tempat'     => 'required|string',
        'kuota'      => 'required|integer|min:1',
        'peserta_terdaftar' => 'nullable|integer|min:0',
        'deskripsi'  => 'nullable|string',
    ]);

    if ($request->hasFile('poster')) {
       $validated['poster'] = $request->file('poster')->store('posters', 'public');
    }

    Event::create($validated);
    return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        {
        $validated = $request->validate([
        'nama_event' => 'required|string|max:255',
        'poster'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'tanggal'    => 'required|date',
        'tempat'     => 'required|string',
        'kuota'      => 'required|integer|min:1',
        'peserta_terdaftar' => 'nullable|integer|min:0',
        'deskripsi'  => 'nullable|string',
    ]);

    if ($request->hasFile('poster')) {
       $validated['poster'] = $request->file('poster')->store('posters', 'public');
    }

    $event->update($validated);
    return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui!');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->poster) {
        Storage::disk('public')->delete($event->poster);
    }

    $event->delete();

    return redirect()->route('events.index')
        ->with('success', 'Event berhasil dihapus!');
    }
}
