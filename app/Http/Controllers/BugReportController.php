<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BugReportController extends Controller
{
    public function index(): View
    {
        $bugReports = BugReport::with('user')->latest()->get();

        return view('bug-reports.index', compact('bugReports'));
    }

    public function create(): View
    {
        return view('bug-reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'game_version' => ['nullable', 'string', 'max:100'],
            'severity' => ['required', 'in:low,medium,high'],
            'steps_to_reproduce' => ['required', 'string'],
            'description' => ['required', 'string'],
        ]);

        BugReport::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'game_version' => $validated['game_version'] ?? null,
            'severity' => $validated['severity'],
            'status' => 'open',
            'steps_to_reproduce' => $validated['steps_to_reproduce'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('bug-reports.index')->with('status', 'バグ報告を投稿しました。');
    }

    public function show(BugReport $bugReport): View
    {
        $bugReport->load('user');

        return view('bug-reports.show', compact('bugReport'));
    }

    public function update(Request $request, BugReport $bugReport): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved'],
        ]);

        $bugReport->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('bug-reports.show', $bugReport)->with('status', '対応状況を更新しました。');
    }
}