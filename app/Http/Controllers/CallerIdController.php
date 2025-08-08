<?php

namespace App\Http\Controllers;

use App\Models\CallerId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CallerIdController extends Controller
{
    /**
     * Display a listing of caller IDs.
     */
    public function index()
    {
        $user = Auth::user();
        $callerIds = $user->callerIds()->latest()->paginate(15);
        
        return view('caller-ids.index', compact('callerIds'));
    }
    
    /**
     * Show the form for creating a new caller ID.
     */
    public function create()
    {
        return view('caller-ids.create');
    }
    
    /**
     * Store a newly created caller ID.
     */
    public function store(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:20|unique:caller_ids,phone_number',
            'description' => 'required|string|max:100',
        ]);
        
        $callerId = CallerId::create([
            'phone_number' => $request->phone_number,
            'description' => $request->description,
            'is_active' => true,
        ]);
        
        // Assign to current user
        Auth::user()->callerIds()->attach($callerId->id);
        
        return redirect()->route('caller-ids.index')
            ->with('success', 'Caller ID created successfully!');
    }
    
    /**
     * Display the specified caller ID.
     */
    public function show(CallerId $callerId)
    {
        // Ensure user has access to this caller ID
        if (!Auth::user()->callerIds()->where('caller_ids.id', $callerId->id)->exists()) {
            abort(403);
        }
        
        $messages = $callerId->messages()
            ->where('user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();
            
        return view('caller-ids.show', compact('callerId', 'messages'));
    }
    
    /**
     * Show the form for editing the specified caller ID.
     */
    public function edit(CallerId $callerId)
    {
        // Ensure user has access to this caller ID
        if (!Auth::user()->callerIds()->where('caller_ids.id', $callerId->id)->exists()) {
            abort(403);
        }
        
        return view('caller-ids.edit', compact('callerId'));
    }
    
    /**
     * Update the specified caller ID.
     */
    public function update(Request $request, CallerId $callerId)
    {
        // Ensure user has access to this caller ID
        if (!Auth::user()->callerIds()->where('caller_ids.id', $callerId->id)->exists()) {
            abort(403);
        }
        
        $request->validate([
            'phone_number' => 'required|string|max:20|unique:caller_ids,phone_number,' . $callerId->id,
            'description' => 'required|string|max:100',
            'is_active' => 'boolean',
        ]);
        
        $callerId->update([
            'phone_number' => $request->phone_number,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);
        
        return redirect()->route('caller-ids.index')
            ->with('success', 'Caller ID updated successfully!');
    }
    
    /**
     * Remove the specified caller ID.
     */
    public function destroy(CallerId $callerId)
    {
        // Ensure user has access to this caller ID
        if (!Auth::user()->callerIds()->where('caller_ids.id', $callerId->id)->exists()) {
            abort(403);
        }
        
        // Check if caller ID has messages
        if ($callerId->messages()->exists()) {
            return back()->withErrors(['message' => 'Cannot delete caller ID with existing messages.']);
        }
        
        // Remove association with user
        Auth::user()->callerIds()->detach($callerId->id);
        
        // If no other users are associated, delete the caller ID
        if ($callerId->users()->count() === 0) {
            $callerId->delete();
        }
        
        return redirect()->route('caller-ids.index')
            ->with('success', 'Caller ID removed successfully!');
    }
}