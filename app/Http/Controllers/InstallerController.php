<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class InstallerController extends Controller
{
    public function index()
    {
        return view('install.index');
    }

    public function requirements()
    {
        $requirements = [
            'php_version' => PHP_VERSION,
            'php_ok' => version_compare(PHP_VERSION, '8.1.0', '>='),
            'extensions' => [
                'openssl' => extension_loaded('openssl'),
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'mbstring' => extension_loaded('mbstring'),
                'tokenizer' => extension_loaded('tokenizer'),
                'json' => extension_loaded('json'),
                'ctype' => extension_loaded('ctype'),
                'xml' => extension_loaded('xml'),
                'bcmath' => extension_loaded('bcmath'),
                'fileinfo' => extension_loaded('fileinfo'),
                'gd' => extension_loaded('gd'),
            ],
            'permissions' => [
                'storage' => is_writable(storage_path()),
                'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
            ],
        ];

        return view('install.requirements', compact('requirements'));
    }

    public function env()
    {
        return view('install.env');
    }

    public function saveEnv(Request $request)
    {
        $data = $request->validate([
            'app_name' => 'required|string',
            'app_url' => 'required|url',
            'db_host' => 'required|string',
            'db_port' => 'required|numeric',
            'db_name' => 'required|string',
            'db_user' => 'required|string',
            'db_pass' => 'nullable|string',
        ]);

        $env = [
            'APP_NAME' => $data['app_name'],
            'APP_ENV' => 'production',
            'APP_KEY' => 'base64:placeholder',
            'APP_DEBUG' => 'false',
            'APP_URL' => $data['app_url'],
            'LOG_CHANNEL' => 'stack',
            'LOG_LEVEL' => 'debug',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $data['db_host'],
            'DB_PORT' => $data['db_port'],
            'DB_DATABASE' => $data['db_name'],
            'DB_USERNAME' => $data['db_user'],
            'DB_PASSWORD' => $data['db_pass'] ?? '',
            'APP_INSTALLED' => 'false',
        ];

        $envContent = '';
        foreach ($env as $k => $v) {
            $envContent .= $k.'="'.str_replace('"','\"',$v).'"' . PHP_EOL;
        }

        file_put_contents(base_path('.env'), $envContent);

        // Generate app key
        Artisan::call('key:generate', ['--force' => true]);

        return redirect()->route('install.migrate');
    }

    public function migrate()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('storage:link');
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return view('install.admin');
    }

    public function createAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'is_admin' => true,
            'status' => 'active',
        ]);

        // Mark installed
        @file_put_contents(storage_path('app/installer.lock'), now()->toDateTimeString());

        // Update env flag
        $this->setEnvValue('APP_INSTALLED', 'true');

        return redirect()->route('install.finish');
    }

    public function finish()
    {
        $cron = '* * * * * php /path/to/artisan schedule:run >/dev/null 2>&1';
        return view('install.finish', compact('cron'));
    }

    private function setEnvValue(string $key, string $value): void
    {
        $path = base_path('.env');
        if (!file_exists($path)) {
            return;
        }
        $content = file_get_contents($path);
        $pattern = "/^{$key}=.*$/m";
        $line = $key.'="'.str_replace('"','\\"',$value).'"';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $line, $content);
        } else {
            $content .= PHP_EOL.$line;
        }
        file_put_contents($path, $content);
    }
}


