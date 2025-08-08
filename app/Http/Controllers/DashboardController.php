<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CallerId;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_users' => User::count(),
            'total_caller_ids' => CallerId::count(),
            'total_messages' => Message::count(),
            'user_caller_ids' => $user->callerIds()->count(),
            'user_messages' => $user->messages()->count(),
            'sent_messages' => $user->messages()->where('status', 'sent')->count(),
            'received_messages' => $user->messages()->where('status', 'received')->count(),
            'draft_messages' => $user->messages()->where('status', 'draft')->count(),
        ];
        
        $recent_messages = $user->messages()
            ->latest()
            ->limit(5)
            ->get();
            
        return view('dashboard', compact('stats', 'recent_messages'));
    }
    
    /**
     * Display statistics page.
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'messages_by_status' => $user->messages()
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'messages_by_folder' => $user->messages()
                ->selectRaw('folder, COUNT(*) as count')
                ->groupBy('folder')
                ->pluck('count', 'folder')
                ->toArray(),
            'messages_by_month' => $user->messages()
                ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray(),
        ];
        
        return view('statistics', compact('stats'));
    }
}