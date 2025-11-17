<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppealSubmittedMail;
use App\Mail\AppealResponseMail;

class AppealController extends Controller
{
    public function showAppealForm()
    {
        return Inertia::render('SubmitAppeal');
    }

    public function verifyEmployee(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string|min:3|max:50',
        ], [
            'employee_code.required' => 'የሰራተኛ ኮድ ያስፈልጋል።',
            'employee_code.min' => 'የሰራተኛ ኮድ ቢያንስ 3 ቁምፊ መሆን አለበት።',
            'employee_code.max' => 'የሰራተኛ ኮድ ከ50 ቁምፊ የመብለጥ የለበትም።',
        ]);

        // Find employee by code with department relationship
        $employee = Employee::with('department')->where('employee_code', $request->employee_code)->first();

        if (!$employee) {
            throw ValidationException::withMessages([
                'employee_code' => 'የሰራተኛ ኮድ አልተገኘም። እባክዎ ትክክለኛውን ኮድ ያስገቡ።'
            ]);
        }

        // Return employee data for step 2
        return Inertia::render('SubmitAppeal', [
            'employee' => [
                'id' => $employee->id,
                'full_name' => $employee->first_name . ' ' . $employee->last_name,
                'employee_code' => $employee->employee_code,
                'department' => $employee->department ? $employee->department->name : 'Unknown Department',
                'position' => $employee->position,
                'email' => $employee->email,
            ]
        ]);
    }

    public function submitAppeal(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'employee_code' => 'required|string|exists:employees,employee_code',
            'appeal_title' => 'required|string|min:5|max:255',
            'appeal_description' => 'required|string|min:20|max:2000',
            'email' => 'required|email|max:255',
        ], [
            'employee_code.required' => 'የሰራተኛ ኮድ ያስፈልጋል።',
            'employee_code.exists' => 'የሰራተኛ ኮድ አልተገኘም።',
            'appeal_title.required' => 'የአቤቱታ ርዕስ ያስፈልጋል።',
            'appeal_title.min' => 'የአቤቱታ ርዕስ ቢያንስ 5 ቁምፊ መሆን አለበት።',
            'appeal_description.required' => 'የአቤቱታ ዝርዝር ያስፈልጋል።',
            'appeal_description.min' => 'የአቤቱታ ዝርዝር ቢያንስ 20 ቁምፊ መሆን አለበት።',
            'email.required' => 'የኢሜል አድራሻ ያስፈልጋል።',
            'email.email' => 'ትክክለኛ የኢሜል አድራሻ ያስገቡ።',
        ], [
            'employee_code.exists' => 'የሰራተኛ ኮድ አልተገኘም።',
        ]);

        // Verify employee exists again for security
        $employee = Employee::with('department')->where('employee_code', $validated['employee_code'])->first();

        if (!$employee) {
            throw ValidationException::withMessages([
                'employee_code' => 'የሰራተኛ ኮድ አልተገኘም።'
            ]);
        }

        // Check for existing pending appeal at submission time
        $existingAppeal = Appeal::where('employee_code', $validated['employee_code'])
            ->where('status', 'pending')
            ->first();

        if ($existingAppeal) {
            // Return to the form with employee data and error - use redirect to /submit-appeal instead of back()
            return redirect()->route('appeal.form')->withErrors([
                'appeal_title' => "በአሁኑ ጊዜ በመጠባበቅ ላይ ያለ አቤቱታ አለዎት (መከታተያ ኮድ: {$existingAppeal->tracking_code})። አዲስ አቤቱታ ለማስገባት የመጀመሪያውን ውጤት ይጠብቁ። የአቤቱታዎ ርዕስ: \"{$existingAppeal->appeal_title}\" - ተላክቶ: {$existingAppeal->created_at->format('M d, Y')}።"
            ])->withInput()->with('employee', [
                'id' => $employee->id,
                'full_name' => $employee->first_name . ' ' . $employee->last_name,
                'employee_code' => $employee->employee_code,
                'department' => $employee->department ? $employee->department->name : 'Unknown Department',
                'position' => $employee->position,
                'email' => $employee->email,
            ]);
        }

        // Generate unique tracking code
        do {
            $trackingCode = 'APL-' . strtoupper(Str::random(6));
        } while (Appeal::where('tracking_code', $trackingCode)->exists());

        $appeal = Appeal::create([
            'tracking_code' => $trackingCode,
            'employee_code' => $validated['employee_code'],
            'employee_name' => $employee->first_name . ' ' . $employee->last_name,
            'employee_email' => $validated['email'],
            'current_department' => $employee->department ? $employee->department->name : 'Unknown Department',
            'current_position' => $employee->position,
            'appeal_title' => $validated['appeal_title'],
            'appeal_description' => $validated['appeal_description'],
            'status' => 'pending',
        ]);

        // Send email notification to employee with tracking code
        try {
            Mail::to($validated['email'])->send(new AppealSubmittedMail($appeal, $employee));
        } catch (\Exception $e) {
            // Log email error but don't fail the appeal submission
            \Log::error('Failed to send appeal email notification: ' . $e->getMessage());
        }

        // Send notification email to admin (optional)
        try {
            $adminEmail = config('mail.admin_email', 'biniyamlamesgen69@gmail.com');
            Mail::to($adminEmail)->send(new \App\Mail\NewAppealNotificationMail($appeal, $employee));
        } catch (\Exception $e) {
            \Log::error('Failed to send admin appeal notification: ' . $e->getMessage());
        }

        return Inertia::render('SubmitAppeal', [
            'success' => 'አቤቱታዎ በተሳካ ሁኔታ ተላክዋል! የመከታተያ ኮድዎን ይቀመጡ። የውጤት መረጃ በኢሜልዎ ይላካል።',
            'appeal_tracking_code' => $trackingCode
        ]);
    }

    public function index()
    {
        $query = Appeal::with('reviewer')->latest();

        // Apply filters
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('employee_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('appeal_title', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%");
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $appeals = $query->paginate(10)->withQueryString();

        return Inertia::render('Appeal/Appeals', [
            'appeals' => $appeals,
            'filters' => request()->only(['search', 'status'])
        ]);
    }

    public function show(Appeal $appeal)
    {
        $appeal->load('reviewer');

        return Inertia::render('Appeal/AppealDetail', [
            'appeal' => $appeal
        ]);
    }

    public function reviewAppeal(Request $request, Appeal $appeal)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_response' => 'required|string|min:5'
        ], [
            'status.required' => 'የአቤቱታ ሁኔታ ያስፈልጋል።',
            'status.in' => 'ትክክለኛ ሁኔታ ይምረጡ።',
            'admin_response.required' => 'የአስተዳዳሪ ምላሽ ያስፈልጋል።',
            'admin_response.min' => 'ምላሹ ቢያንስ 5 ቁምፊ መሆን አለበት።'
        ]);

        $appeal->update([
            'status' => $request->status,
            'admin_response' => $request->admin_response,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now()
        ]);

        // If approved, update employee data
        if ($request->status === 'approved') {
            $employee = Employee::where('employee_code', $appeal->employee_code)->first();
            if ($employee) {
                // Update employee data based on appeal (you might need to adjust this logic)
                // For now, we'll just mark the appeal as processed
            }
        }

        // Send notification email to employee with appeal response
        try {
            Mail::to($appeal->employee_email)->send(new AppealResponseMail($appeal));
            \Log::info('Appeal response email sent successfully', [
                'appeal_id' => $appeal->id,
                'tracking_code' => $appeal->tracking_code,
                'status' => $appeal->status,
                'employee_email' => $appeal->employee_email
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send appeal response email', [
                'appeal_id' => $appeal->id,
                'tracking_code' => $appeal->tracking_code,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->back()->with('success', 'አቤቱታ በተሳካ ሁኔታ ተገምግሟል። የውጤት ኢሜል ተላክዋል።');
    }

    public function showTrackingForm()
    {
        return Inertia::render('TrackAppeal');
    }

    public function trackAppeal(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string|min:6|max:20',
        ], [
            'tracking_code.required' => 'የመከታተያ ኮድ ያስፈልጋል።',
            'tracking_code.min' => 'የመከታተያ ኮድ ቢያንስ 6 ቁምፊ መሆን አለበት።',
            'tracking_code.max' => 'የመከታተያ ኮድ ከ20 ቁምፊ የመብለጥ የለበትም።',
        ]);

        // Find appeal by tracking code
        $appeal = Appeal::with('reviewer')->where('tracking_code', strtoupper($request->tracking_code))->first();

        if (!$appeal) {
            throw ValidationException::withMessages([
                'tracking_code' => 'የመከታተያ ኮድ አልተገኘም። እባክዎ ትክክለኛውን ኮድ ያስገቡ።'
            ]);
        }

        // Calculate processing time
        $submissionDate = $appeal->created_at;
        $currentDate = now();
        $processingHours = $submissionDate->diffInHours($currentDate);
        $processingDays = $submissionDate->diffInDays($currentDate);

        // Status progress calculation
        $statusProgress = match ($appeal->status) {
            'pending' => 33,
            'approved' => 100,
            'rejected' => 100,
            default => 0
        };

        return Inertia::render('TrackAppeal', [
            'appeal' => [
                'id' => $appeal->id,
                'tracking_code' => $appeal->tracking_code,
                'employee_name' => $appeal->employee_name,
                'employee_email' => $appeal->employee_email,
                'current_department' => $appeal->current_department,
                'current_position' => $appeal->current_position,
                'appeal_title' => $appeal->appeal_title,
                'appeal_description' => $appeal->appeal_description,
                'status' => $appeal->status,
                'status_label' => $appeal->status_label,
                'admin_response' => $appeal->admin_response,
                'reviewed_at' => $appeal->reviewed_at?->format('M d, Y \a\t h:i A'),
                'submitted_at' => $appeal->created_at->format('M d, Y \a\t h:i A'),
                'processing_hours' => $processingHours,
                'processing_days' => $processingDays,
                'status_progress' => $statusProgress,
            ]
        ]);
    }
}
