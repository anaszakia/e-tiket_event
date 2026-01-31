<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil events yang published dan upcoming, dengan relasi category dan ticketTypes
        $events = Event::with(['category', 'ticketTypes'])
            ->published()
            ->upcoming()
            ->orderBy('date', 'asc')
            ->limit(6)
            ->get();

        // Ambil semua categories
        $categories = Category::all();

        return view('frontend.home', compact('events', 'categories'));
    }
}
