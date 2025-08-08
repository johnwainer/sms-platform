@extends('layouts.dashboard')

@section('title', 'My Profile - SMS Platform')
@section('page-title', 'My Profile')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ $user->name }}</h2>
            <p style="opacity: 0.9;">{{ $user->email }}</p>
            <span style="display: inline-block; background: rgba(255,255,255,0.2); padding: 0.25rem 0.75rem; border-radius: 20px; margin-top: 0.5rem; font-size: 0.875rem;">
                {{ ucfirst($user->role) }}
            </span>
        </div>

        <div style="padding: 2rem;">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 1.5rem;">
                <a href="{{ route('profile.edit') }}" style="background: #667eea; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-flex; align-items: center; gap: 0.5rem;">
                    ✏️ Edit Profile
                </a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 0.5rem;">Full Name</div>
                    <div style="font-weight: 600;">{{ $user->name }}</div>
                </div>

                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 0.5rem;">Email Address</div>
                    <div style="font-weight: 600;">{{ $user->email }}</div>
                </div>

                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 0.5rem;">Role</div>
                    <div style="font-weight: 600;">
                        <span style="display: inline-block; background: #e3f2fd; color: #1976d2; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 0.5rem;">Account Status</div>
                    <div style="font-weight: 600;">
                        @if($user->is_active)
                            <span style="display: inline-block; background: #e8f5e9; color: #388e3c; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem;">
                                ✅ Active
                            </span>
                        @else
                            <span style="display: inline-block; background: #ffebee; color: #d32f2f; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem;">
                                ❌ Inactive
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid #eee; padding-top: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: #333;">Message Statistics</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                    <div style="background: #e3f2fd; padding: 1.5rem; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #667eea; margin-bottom: 0.5rem;">{{ $user->callerIds()->count() }}</div>
                        <div style="color: #666; font-size: 0.875rem;">Caller IDs</div>
                    </div>
                    <div style="background: #e8f5e9; padding: 1.5rem; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #4caf50; margin-bottom: 0.5rem;">{{ $user->messages()->count() }}</div>
                        <div style="color: #666; font-size: 0.875rem;">Total Messages</div>
                    </div>
                    <div style="background: #f3e5f5; padding: 1.5rem; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #9c27b0; margin-bottom: 0.5rem;">{{ $user->messages()->where('status', 'sent')->count() }}</div>
                        <div style="color: #666; font-size: 0.875rem;">Sent Messages</div>
                    </div>
                    <div style="background: #fff3e0; padding: 1.5rem; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #ff9800; margin-bottom: 0.5rem;">{{ $user->messages()->where('status', 'draft')->count() }}</div>
                        <div style="color: #666; font-size: 0.875rem;">Drafts</div>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #eee;">
                <a href="{{ route('dashboard') }}" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    🏠 Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection