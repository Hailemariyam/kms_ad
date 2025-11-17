<?php

namespace App\Http\Controllers\Settings;

use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     */
    public function edit(Request $request): Response
    {
        // Load user with employee relationship and department
        $user = $request->user()->load(['employee.department']);

        return Inertia::render('settings/Profile', [
            'mustVerifyEmail' => $request->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail,
            'status' => $request->session()->get('status'),
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'employee' => $user->employee ? [
                    'id' => $user->employee->id,
                    'first_name' => $user->employee->first_name,
                    'last_name' => $user->employee->last_name,
                    'full_name' => $user->employee->first_name . ' ' . $user->employee->last_name,
                    'position' => $user->employee->position,
                    'department' => $user->employee->department ? $user->employee->department->name : 'No Department',
                    'phone' => $user->employee->phone,
                    'internal_extension' => $user->employee->internal_extension,
                    'profile_picture' => $user->employee->profile_picture,
                    'date_joined' => $user->employee->date_joined,
                    'linkedin' => $user->employee->linkedin,
                    'facebook' => $user->employee->facebook,
                    'twitter' => $user->employee->twitter,
                    'github' => $user->employee->github,
                    'personal_website' => $user->employee->personal_website,
                    'languages' => $user->employee->languages,
                    'mentoring_interest' => $user->employee->mentoring_interest,
                    'availability_for_sharing' => $user->employee->availability_for_sharing,
                    'email' => $user->employee->email, // Include employee email
                ] : null,
            ],
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validatedData = $request->validated();

        try {
            DB::transaction(function () use ($user, $validatedData) {
                // Update employee table if employee exists
                if ($user->employee) {
                    $user->employee->update([
                        'first_name' => $validatedData['first_name'],
                        'last_name' => $validatedData['last_name'],
                        'email' => $validatedData['email'],
                        'phone' => $validatedData['phone'] ?? $user->employee->phone,
                        'internal_extension' => $validatedData['internal_extension'] ?? $user->employee->internal_extension,
                        'linkedin' => $validatedData['linkedin'] ?? $user->employee->linkedin,
                        'facebook' => $validatedData['facebook'] ?? $user->employee->facebook,
                        'twitter' => $validatedData['twitter'] ?? $user->employee->twitter,
                        'github' => $validatedData['github'] ?? $user->employee->github,
                        'personal_website' => $validatedData['personal_website'] ?? $user->employee->personal_website,
                        'languages' => $validatedData['languages'] ?? $user->employee->languages,
                        'mentoring_interest' => $validatedData['mentoring_interest'] ?? $user->employee->mentoring_interest,
                        'availability_for_sharing' => $validatedData['availability_for_sharing'] ?? $user->employee->availability_for_sharing,
                    ]);
                }

                // Update user table email if it changed
                if ($user->email !== $validatedData['email']) {
                    $user->email = $validatedData['email'];
                    $user->email_verified_at = null; // Reset email verification
                    $user->save();
                }
            });

            return redirect()->route('profile.edit')->with('success', 'Profile updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    /**
     * Delete the user's profile.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
