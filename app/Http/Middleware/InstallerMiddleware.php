<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstallerMiddleware
{
    /**
     * Redirect all web requests to the installer until the app is installed.
     * "Installed" when: any admin user exists OR APP_INSTALLED=true in .env OR storage/app/installer.lock exists.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Always allow installer routes and assets
        if ($request->is('install*') || $request->is('storage/*') || $request->is('assets/*') || $request->is('build/*') || $request->is('favicon.ico')) {
            return $next($request);
        }

        $envInstalled = (bool) (config('app.installed') ?? env('APP_INSTALLED', false));
        $lockExists = file_exists(storage_path('app/installer.lock'));
        $adminExists = false;
        try {
            $adminExists = User::where('is_admin', true)->exists();
        } catch (\Throwable $e) {
            // If database is not ready, treat as not installed
            $adminExists = false;
        }

        $installed = $envInstalled || $lockExists || $adminExists;

        if (!$installed) {
            return redirect()->route('install.index');
        }

        return $next($request);
    }
}


