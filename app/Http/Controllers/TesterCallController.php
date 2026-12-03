<?php

namespace App\Http\Controllers;

use App\Models\TesterCall;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TesterCallController extends Controller
{
    public function index(): View
    {
        $testerCalls = TesterCall::with('user')->latest()->get();

        return view('tester-calls.index', compact('testerCalls'));
    }

    public function create(): View
    {
        return view('tester-calls.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_version' => ['nullable', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'max_testers' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['required', 'string'],
        ]);

        TesterCall::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'target_version' => $validated['target_version'] ?? null,
            'platform' => $validated['platform'],
            'max_testers' => $validated['max_testers'],
            'status' => 'open',
            'description' => $validated['description'],
        ]);

        return redirect()->route('tester-calls.index')->with('status', 'テスター募集を投稿しました。');
    }

    public function show(TesterCall $testerCall): View
    {
        $testerCall->load('user');

        return view('tester-calls.show', compact('testerCall'));
    }

    public function update(Request $request, TesterCall $testerCall): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,closed'],
        ]);

        $testerCall->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('tester-calls.show', $testerCall)->with('status', '募集状況を更新しました。');
    }
}