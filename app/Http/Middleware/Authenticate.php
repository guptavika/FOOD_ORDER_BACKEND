public function handle($request, Closure $next, $guard = null)
{
    if (!auth()->check()) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    return $next($request);
}
