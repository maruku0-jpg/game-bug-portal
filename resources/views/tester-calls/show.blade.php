<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                テスター募集詳細
            </h2>
            <a href="{{ route('tester-calls.index') }}" class="text-sm text-gray-600 hover:underline">
                一覧へ戻る
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                <h3 class="text-2xl font-bold text-gray-900">{{ $testerCall->title }}</h3>
                <div class="text-sm text-gray-500">
                    投稿者: {{ $testerCall->user->name }}
                    / 環境: {{ $testerCall->platform }}
                    @if ($testerCall->target_version)
                        / 対象Ver: {{ $testerCall->target_version }}
                    @endif
                    / 定員: {{ $testerCall->max_testers }}名
                    / 現在の状況: {{ $testerCall->status }}
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800">募集要項・テスト内容</h4>
                    <p class="mt-1 whitespace-pre-line text-gray-700">{{ $testerCall->description }}</p>
                </div>

                <form method="POST" action="{{ route('tester-calls.update', $testerCall) }}" class="pt-4 border-t flex items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <label class="text-sm font-medium text-gray-700">募集状況を変更:</label>
                    <select name="status" class="rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="open" @selected($testerCall->status === 'open')>Open（募集中）</option>
                        <option value="closed" @selected($testerCall->status === 'closed')>Closed（募集終了）</option>
                    </select>
                    <button type="submit" class="px-3 py-1.5 bg-gray-800 text-white rounded-md text-sm">
                        更新
                    </button>
                </form>

                @if ($testerCall->user_id === Auth::id())
                    <div class="pt-4 border-t flex items-center gap-4">
                        <a href="{{ route('tester-calls.edit', $testerCall) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                            編集する
                        </a>

                        <form method="POST" action="{{ route('tester-calls.destroy', $testerCall) }}" onsubmit="return confirm('このテスター募集を削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm hover:bg-red-500">
                                削除する
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>