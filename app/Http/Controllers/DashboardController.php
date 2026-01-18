<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Accès refusé. Vous devez être administrateur.');
        }
    }

    public function index()
    {
        $stats = [
            'total_events' => Event::count(),
            'active_events' => Event::where('status', 'active')->count(),
            'archived_events' => Event::where('status', 'archived')->count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_registrations' => Registration::count(),
            'total_categories' => Category::count(),
            'upcoming_events' => Event::where('status', 'active')
                ->where('start_date', '>', now())
                ->count(),
            'past_events' => Event::where('start_date', '<', now())->count(),
        ];

        $recent_events = Event::with('category', 'creator')
            ->latest()
            ->take(5)
            ->get();

        $recent_registrations = Registration::with(['user', 'event.category'])
            ->latest()
            ->take(10)
            ->get();

        $upcoming_events = Event::where('status', 'active')
            ->where('start_date', '>', now())
            ->with('category')
            ->orderBy('start_date', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_events', 'recent_registrations', 'upcoming_events'));
    }
}