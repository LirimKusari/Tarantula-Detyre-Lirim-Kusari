<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExtractTokenClaims{
    /**
     * Handle an incoming request.
     *
     * @param   Request   $request
     * @param   Closure   $next
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response{
        $user = $request->user();

        if(!$user){
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $token = $user->currentAccessToken();

        if(!$token){
            return response()->json([
                'message' => 'Unauthorized. Token required.',
            ], 401);
        }

        $claims = $token->claims ?? null;

        if(!is_array($claims) || empty($claims)){
            return response()->json([
                'message' => 'Unauthorized. Token claims missing.',
            ], 401);
        }

        if(!isset($claims['userId']) || !isset($claims['role'])){
            return response()->json([
                'message' => 'Unauthorized. Token missing required claims (userId, role).',
            ], 401);
        }

        $request->merge([
            'userId' => $claims['userId'],
            'role'   => $claims['role'],
        ]);

        $request->attributes->set('userId', $claims['userId']);
        $request->attributes->set('role', $claims['role']);

        return $next($request);
    }
}
