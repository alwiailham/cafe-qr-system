<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            Log::info('RoleMiddleware: User not authenticated');
            return redirect()->route('login');
        }

        $user = Auth::user();
        $userRole = $user->role;
        
        Log::info('RoleMiddleware check', [
            'user_id' => $user->id,
            'user_role' => $userRole,
            'required_roles' => $roles,
            'url' => $request->url()
        ]);
        
        // Check if user role matches any of the required roles
        if (!in_array($userRole, $roles)) {
            Log::warning('RoleMiddleware: Access denied', [
                'user_id' => $user->id,
                'user_role' => $userRole,
                'required_roles' => $roles
            ]);
            
            // Return different response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You need ' . implode(' or ', $roles) . ' role to access this page.'
                ], 403);
            }
            
            // Redirect to appropriate dashboard based on role
            if ($userRole === 'kasir') {
                return redirect()->route('kasir.dashboard')
                    ->with('error', 'You are already logged in as Kasir. This page is for Admin only.');
            } elseif ($userRole === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You are already logged in as Admin. This page is for Kasir only.');
            }
            
            abort(403, 'Unauthorized access. You need ' . implode(' or ', $roles) . ' role to access this page.');
        }

        return $next($request);
    }
}