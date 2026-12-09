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

    public function edit(Request $request, TesterCall $testerCall): View
    {
        abort_unless($testerCall->user_id === $request->user()->id, 403);

        return view('tester-calls.edit', compact('testerCall'));
    }

public function update(Request $request, TesterCall $testerCall): RedirectResponse
    {
        abort_unless($testerCall->user_id === $request->user()->id, 403);

        // 募集状況変更のみの送信か、編集フォームからの送信かでバリデーションを分ける
        if ($request->has('status') && !$request->has('title')) {
            $validated = $request->validate([
                'status' => ['required', 'in:open,closed'],
            ]);

            $testerCall->update([
                'status' => $validated['status'],
            ]);

            return redirect()->route('tester-calls.show', $testerCall)->with('status', '募集状況を更新しました。');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_version' => ['nullable', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'max_testers' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'in:open,closed'],
            'description' => ['required', 'string'],
        ]);

        $testerCall->update($validated);

        return redirect()->route('tester-calls.show', $testerCall)->with('status', 'テスター募集を更新しました。');
    }

    public function destroy(Request $request, TesterCall $testerCall): RedirectResponse
    {
        abort_unless($testerCall->user_id === $request->user()->id, 403);

        $testerCall->delete();

        return redirect()->route('tester-calls.index')->with('status', 'テスター募集を削除しました。');
    }
}