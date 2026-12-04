<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                バグ報告詳細
            </h2>
            <a href="{{ route('bug-reports.index') }}" class="text-sm text-gray-600 hover:underline">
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
                <h3 class="text-2xl font-bold text-gray-900">{{ $bugReport->title }}</h3>
                <div class="text-sm text-gray-500">
                    投稿者: {{ $bugReport->user->name }}
                    @if ($bugReport->game_version)
                        / バージョン: {{ $bugReport->game_version }}
                    @endif
                    / 重大度: {{ $bugReport->severity }}
                    / 現在の状態: {{ $bugReport->status }}
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800">再現手順</h4>
                    <p class="mt-1 whitespace-pre-line text-gray-700">{{ $bugReport->steps_to_reproduce }}</p>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800">症状・詳細</h4>
                    <p class="mt-1 whitespace-pre-line text-gray-700">{{ $bugReport->description }}</p>
                </div>

                <form method="POST" action="{{ route('bug-reports.update', $bugReport) }}" class="pt-4 border-t flex items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <label class="text-sm font-medium text-gray-700">対応状況を変更:</label>
                    <select name="status" class="rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="open" @selected($bugReport->status === 'open')>Open（未対応）</option>
                        <option value="in_progress" @selected($bugReport->status === 'in_progress')>In Progress（対応中）</option>
                        <option value="resolved" @selected($bugReport->status === 'resolved')>Resolved（完了）</option>
                    </select>
                    <button type="submit" class="px-3 py-1.5 bg-gray-800 text-white rounded-md text-sm">
                        更新
                    </button>
                </form>

                @if ($bugReport->user_id === Auth::id())
                    <div class="pt-4 border-t flex items-center gap-4">
                        <a href="{{ route('bug-reports.edit', $bugReport) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                            編集する
                        </a>

                        <form method="POST" action="{{ route('bug-reports.destroy', $bugReport) }}" onsubmit="return confirm('このバグ報告を削除しますか？');">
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