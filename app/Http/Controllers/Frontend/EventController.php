<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show($id)
    {
        $event = Event::with(['category', 'ticketTypes'])->findOrFail($id);

        return view('frontend.event.show', compact('event'));
    }
}