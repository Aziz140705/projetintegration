<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Redirection forcée vers la route login (qui existe dans ton web.php)
        if ($request->expectsJson()) {
            return null;
        }

        return route('login');  
    }
}