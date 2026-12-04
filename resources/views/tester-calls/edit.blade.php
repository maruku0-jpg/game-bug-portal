<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            テスター募集の編集
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('tester-calls.update', $testerCall) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">タイトル</label>
                        <input type="text" name="title" value="{{ old('title', $testerCall->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">対象バージョン</label>
                        <input type="text" name="target_version" value="{{ old('target_version', $testerCall->target_version) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('target_version') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">対応環境・プラットフォーム</label>
                        <input type="text" name="platform" value="{{ old('platform', $testerCall->platform) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('platform') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集人数（定員）</label>
                        <input type="number" name="max_testers" min="1" max="1000" value="{{ old('max_testers', $testerCall->max_testers) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('max_testers') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集状況</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="open" @selected(old('status', $testerCall->status) === 'open')>Open（募集中）</option>
                            <option value="closed" @selected(old('status', $testerCall->status) === 'closed')>Closed（募集終了）</option>
                        </select>
                        @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集要項・テスト内容</label>
                        <textarea name="description" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $testerCall->description) }}</textarea>
                        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                            更新する
                        </button>
                        <a href="{{ route('tester-calls.show', $testerCall) }}" class="text-sm text-gray-600 hover:underline">
                            詳細へ戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>