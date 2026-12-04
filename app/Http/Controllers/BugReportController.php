<?php

namespace App\Http\Controllers;

use App\Mail\BugReportCreatedMail;
use App\Models\BugReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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

        $bugReport = BugReport::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'game_version' => $validated['game_version'] ?? null,
            'severity' => $validated['severity'],
            'status' => 'open',
            'steps_to_reproduce' => $validated['steps_to_reproduce'],
            'description' => $validated['description'],
        ]);

        $bugReport->load('user');

        $adminEmail = config('mail.from.address') ?: 'admin@example.com';
        Mail::to($adminEmail)->send(new BugReportCreatedMail($bugReport));

        return redirect()->route('bug-reports.index')->with('status', 'バグ報告を投稿し、通知メールを送信しました。');
    }

    public function show(BugReport $bugReport): View
    {
        $bugReport->load('user');

        return view('bug-reports.show', compact('bugReport'));
    }

    public function edit(Request $request, BugReport $bugReport): View
    {
        abort_unless($bugReport->user_id === $request->user()->id, 403);

        return view('bug-reports.edit', compact('bugReport'));
    }

    public function update(Request $request, BugReport $bugReport): RedirectResponse
    {
        abort_unless($bugReport->user_id === $request->user()->id, 403);

        // ステータス変更のみの送信か、編集フォームからの送信かでバリデーションを分ける
        if ($request->has('status') && !$request->has('title')) {
            $validated = $request->validate([
                'status' => ['required', 'in:open,in_progress,resolved'],
            ]);

            $bugReport->update([
                'status' => $validated['status'],
            ]);

            return redirect()->route('bug-reports.show', $bugReport)->with('status', '対応状況を更新しました。');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'game_version' => ['nullable', 'string', 'max:100'],
            'severity' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:open,in_progress,resolved'],
            'steps_to_reproduce' => ['required', 'string'],
            'description' => ['required', 'string'],
        ]);

        $bugReport->update($validated);

        return redirect()->route('bug-reports.show', $bugReport)->with('status', 'バグ報告を更新しました。');
    }

    public function destroy(Request $request, BugReport $bugReport): RedirectResponse
    {
        abort_unless($bugReport->user_id === $request->user()->id, 403);

        $bugReport->delete();

        return redirect()->route('bug-reports.index')->with('status', 'バグ報告を削除しました。');
    }
}