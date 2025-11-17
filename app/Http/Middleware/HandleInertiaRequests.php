<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware {
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array {
        // Safely build quote pieces (keep commented out if not needed)
        try {
            [$message, $author] = str(Inspiring::quotes()->random())->explode('-');
            $message = isset($message) ? trim($message) : null;
            $author = isset($author) ? trim($author) : null;
        } catch (\Throwable $e) {
            $message = $author = null;
        }

        $flashData = [
            'success' => $request->session()->get('success'),
            'error' => $request->session()->get('error'),
            'info' => $request->session()->get('info'),
            'warning' => $request->session()->get('warning'),
        ];

        // Basic logs for tracing shared props
        Log::info('🔧 HandleInertiaRequests: Flash data being shared', [
            'url' => $request->url(),
            'flash' => $flashData,
            'session_id' => $request->session()->getId(),
        ]);

        $profilePictureUrl = null;
        try {
            $profilePicture = $request->user() && $request->user()->employee && $request->user()->employee->profile_picture
                ? $request->user()->employee->profile_picture
                : null;
            if ($profilePicture) {
                $profilePictureUrl = \Illuminate\Support\Facades\Storage::url($profilePicture);
            }
        } catch (\Throwable $e) {
            Log::warning('⚠️ HandleInertiaRequests: failed to resolve profile picture', [
                'exception' => $e->getMessage(),
                'user_id' => $request->user() ? $request->user()->id : null,
            ]);
        }

        Log::info('🔍 HandleInertiaRequests: profile_picture_url', [
            'profile_picture_url' => $profilePictureUrl,
            'user_id' => $request->user() ? $request->user()->id : null,
        ]);

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            // 'quote' => ['message' => $message, 'author' => $author],
            'auth' => [
                'user' => $request->user() ? $request->user()->loadMissing('employee') : null,
                'profile_picture' => $profilePictureUrl,
                'role' => $request->user() ? (method_exists($request->user(), 'getRoleNames') ? $request->user()->getRoleNames()->first() : null) : null,
                'department' => $request->user() && $request->user()->employee && $request->user()->employee->department
                    ? $request->user()->employee->department->name
                    : null,
            ],
            'ziggy' => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'flash' => $flashData,
        ];
    }
}
