<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                バグ報告一覧
            </h2>
            <a href="{{ route('bug-reports.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                新規バグ報告
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            @forelse ($bugReports as $report)
                <div class="bg-white p-6 shadow-sm sm:rounded-lg flex items-center justify-between">
                    <div>
                        <a href="{{ route('bug-reports.show', $report) }}" class="text-lg font-semibold text-gray-900 hover:underline">
                            {{ $report->title }}
                        </a>
                        <div class="text-sm text-gray-500 mt-1">
                            投稿者: {{ $report->user->name }}
                            @if ($report->game_version)
                                / バージョン: {{ $report->game_version }}
                            @endif
                            / 重大度: {{ $report->severity }}
                            / 状態: {{ $report->status }}
                        </div>
                    </div>
                    <a href="{{ route('bug-reports.show', $report) }}" class="text-sm text-indigo-600 hover:underline">
                        詳細を見る
                    </a>
                </div>
            @empty
                <div class="bg-white p-6 shadow-sm sm:rounded-lg text-gray-600">
                    まだバグ報告はありません。右上の「新規バグ報告」から投稿してみましょう。
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>