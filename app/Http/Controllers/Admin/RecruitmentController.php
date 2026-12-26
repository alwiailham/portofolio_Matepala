<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecruitmentController extends Controller
{
    public function index(): View
    {
        $periods    = RecruitmentPeriod::withCount('applicants')->latest()->get();
        $openPeriod = RecruitmentPeriod::where('is_open', true)->first();

        $stats = [
            'total'     => Applicant::count(),
            'pending'   => Applicant::where('status', 'pending')->count(),
            'interview' => Applicant::where('status', 'interview')->count(),
            'accepted'  => Applicant::where('status', 'accepted')->count(),
            'rejected'  => Applicant::where('status', 'rejected')->count(),
        ];

        return view('admin.recruitment.index', compact('periods', 'openPeriod', 'stats'));
    }

    public function periods(): View
    {
        $periods = RecruitmentPeriod::withCount('applicants')->latest()->paginate(10);

        return view('admin.recruitment.periods', compact('periods'));
    }

    public function applicants(Request $request): View
    {
        $query = Applicant::with('recruitmentPeriod')->latest();

        if ($request->filled('period_id')) {
            $query->where('recruitment_period_id', $request->period_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('student_id', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $applicants = $query->paginate(20)->withQueryString();
        $periods    = RecruitmentPeriod::orderByDesc('start_date')->get();

        return view('admin.recruitment.applicants', compact('applicants', 'periods'));
    }

    public function updateApplicantStatus(Request $request, Applicant $applicant): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,interview,accepted,rejected',
            'notes'  => 'nullable|string',
        ]);

        $applicant->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        return back()->with('success', 'Status pendaftar berhasil diperbarui.');
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'year'       => 'required|integer|min:2000|max:2100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'quota'      => 'nullable|integer|min:1',
            'is_open'    => 'boolean',
        ]);

        if ($request->boolean('is_open')) {
            // Close all other periods if this one is opened
            RecruitmentPeriod::where('is_open', true)->update(['is_open' => false]);
        }

        RecruitmentPeriod::create([
            'name'       => $validated['name'],
            'year'       => $validated['year'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'quota'      => $validated['quota'],
            'is_open'    => $request->boolean('is_open'),
        ]);

        return redirect()->route('admin.recruitment.periods')->with('success', 'Periode rekrutmen berhasil dibuat.');
    }

    public function updatePeriod(Request $request, RecruitmentPeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'year'       => 'required|integer|min:2000|max:2100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'quota'      => 'nullable|integer|min:1',
        ]);

        $period->update($validated);

        return back()->with('success', 'Periode rekrutmen berhasil diperbarui.');
    }

    public function destroyPeriod(RecruitmentPeriod $period): RedirectResponse
    {
        if ($period->applicants()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus periode yang sudah memiliki pendaftar.');
        }

        $period->delete();

        return back()->with('success', 'Periode rekrutmen berhasil dihapus.');
    }

    public function toggleStatus(RecruitmentPeriod $period): RedirectResponse
    {
        if (!$period->is_open) {
            // If opening this, close all others
            RecruitmentPeriod::where('is_open', true)->update(['is_open' => false]);
        }

        $period->update(['is_open' => !$period->is_open]);

        $status = $period->is_open ? 'dibuka' : 'ditutup';
        return back()->with('success', "Periode rekrutmen berhasil {$status}.");
    }
}
