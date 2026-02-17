<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class DashboardController extends Controller
{
    public function home()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        return view('home', compact('plans'));
    }

    public function dashboard()
    {
        $stats = [
            'mrr' => Subscription::where('status', 'active')->sum('amount'),
            'total_users' => User::where('role', 'user')->count(),
            'total_contacts' => Contact::count(),
            'total_bookings' => Booking::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        $recentActivity = ActivityLog::with('user')->latest()->take(10)->get();
        $upcomingBookings = Booking::with(['user', 'contact'])->where('starts_at', '>', now())->orderBy('starts_at')->take(5)->get();
        $planDistribution = Plan::withCount(['subscriptions' => fn($q) => $q->where('status', 'active')])->orderBy('sort_order')->get();

        $revenueByPlan = Subscription::where('status', 'active')
            ->selectRaw('plan_id, SUM(amount) as total')
            ->groupBy('plan_id')
            ->pluck('total', 'plan_id');

        return view('admin.dashboard', compact('stats', 'recentActivity', 'upcomingBookings', 'planDistribution', 'revenueByPlan'));
    }

    public function users()
    {
        $users = User::with(['subscription.plan'])->where('role', 'user')->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function contacts()
    {
        $contacts = Contact::with('user')->latest()->get();
        $statusCounts = Contact::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status');
        return view('admin.contacts', compact('contacts', 'statusCounts'));
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'contact'])->latest()->get();
        $statusCounts = Booking::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status');
        return view('admin.bookings', compact('bookings', 'statusCounts'));
    }

    public function subscriptions()
    {
        $subscriptions = Subscription::with(['user', 'plan'])->latest()->get();
        $plans = Plan::withCount(['subscriptions' => fn($q) => $q->where('status', 'active')])->get();
        return view('admin.subscriptions', compact('subscriptions', 'plans'));
    }

    public function settings()
    {
        $plans = Plan::orderBy('sort_order')->get();
        return view('admin.settings', compact('plans'));
    }
}
