<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                テスター募集一覧
            </h2>
            <a href="{{ route('tester-calls.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                新規テスター募集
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

            @forelse ($testerCalls as $call)
                <div class="bg-white p-6 shadow-sm sm:rounded-lg flex items-center justify-between">
                    <div>
                        <a href="{{ route('tester-calls.show', $call) }}" class="text-lg font-semibold text-gray-900 hover:underline">
                            {{ $call->title }}
                        </a>
                        <div class="text-sm text-gray-500 mt-1">
                            投稿者: {{ $call->user->name }}
                            / 環境: {{ $call->platform }}
                            @if ($call->target_version)
                                / 対象Ver: {{ $call->target_version }}
                            @endif
                            / 定員: {{ $call->max_testers }}名
                            / 状況: {{ $call->status }}
                        </div>
                    </div>
                    <a href="{{ route('tester-calls.show', $call) }}" class="text-sm text-indigo-600 hover:underline">
                        詳細を見る
                    </a>
                </div>
            @empty
                <div class="bg-white p-6 shadow-sm sm:rounded-lg text-gray-600">
                    まだテスター募集はありません。右上の「新規テスター募集」から投稿してみましょう。
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>