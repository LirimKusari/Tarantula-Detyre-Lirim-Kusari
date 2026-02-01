<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Role names (student, professor, ta, admin)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response{
        $roleValue = $request->get('role') ?? $request->attributes->get('role');

        if($roleValue === null){
            return response()->json(['message' => 'Unauthorized. Role not found.'], 401);
        }

        $userRole = is_numeric($roleValue) ? UserRole::tryFrom((int) $roleValue) : null;

        if(!$userRole){
            return response()->json(['message' => 'Unauthorized. Invalid role.'], 401);
        }

        $allowedRoles = array_map(fn(string $r) => match (strtolower($r)) {
            'student'   => UserRole::Student,
            'professor' => UserRole::Professor,
            'ta'        => UserRole::TA,
            'admin'     => UserRole::Admin,
            default     => null,
        }, $roles);

        $allowedRoles = array_filter($allowedRoles);

        if(!in_array($userRole, $allowedRoles, true)){
            return response()->json(['message' => 'Forbidden. Insufficient permissions.'], 403);
        }

        return $next($request);
    }
}
