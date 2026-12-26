<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentPeriod;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecruitmentController extends Controller
{
    public function index(): View
    {
        $activePeriod = RecruitmentPeriod::where('is_open', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        return view('frontend.recruitment.index', compact('activePeriod'));
    }

    public function store(Request $request): RedirectResponse
    {
        $activePeriod = RecruitmentPeriod::where('is_open', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->firstOrFail();

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'required|string|max:50',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'reason'     => 'required|string|max:1000',
        ]);

        $validated['recruitment_period_id'] = $activePeriod->id;
        $validated['status'] = 'pending';

        Applicant::create($validated);

        return redirect()->route('recruitment.success')->with('success', 'Pendaftaran berhasil dikirim. Silakan tunggu informasi selanjutnya melalui email/WhatsApp.');
    }
    
    public function success(): View
    {
        if (!session('success')) {
            return redirect()->route('recruitment.index');
        }
        return view('frontend.recruitment.success');
    }
}
