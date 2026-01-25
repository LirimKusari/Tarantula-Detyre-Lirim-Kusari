<?php

namespace App\Http\Middleware;

use App\Http\Responses\ResponseBuilder;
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

        $response = new ResponseBuilder();

        $user = $request->user();

        if(!$user){
            return $response->status(401, true, 'Unauthenticated.')
                            ->build();
        }

        $token = $user->currentAccessToken();

        if(!$token){
            return $response->status(401, true, 'Unauthorized. Token required.')
                            ->build();
        }

        $claims = $token->claims ?? null;

        if(!is_array($claims) || empty($claims)){
            return $response->status(401, true, 'Unauthorized. Token claims missing.')
                            ->build();
        }

        if(!isset($claims['userId']) || !isset($claims['role'])){
            return $response->status(401, true, 'Unauthorized. Token missing required claims (userId, role).')
                            ->build();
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
