<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            バグ報告の編集
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('bug-reports.update', $bugReport) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">タイトル</label>
                        <input type="text" name="title" value="{{ old('title', $bugReport->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">ゲームバージョン</label>
                        <input type="text" name="game_version" value="{{ old('game_version', $bugReport->game_version) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('game_version') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">重大度</label>
                        <select name="severity" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="low" @selected(old('severity', $bugReport->severity) === 'low')>Low</option>
                            <option value="medium" @selected(old('severity', $bugReport->severity) === 'medium')>Medium</option>
                            <option value="high" @selected(old('severity', $bugReport->severity) === 'high')>High</option>
                        </select>
                        @error('severity') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">対応状況</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="open" @selected(old('status', $bugReport->status) === 'open')>Open</option>
                            <option value="in_progress" @selected(old('status', $bugReport->status) === 'in_progress')>In Progress</option>
                            <option value="resolved" @selected(old('status', $bugReport->status) === 'resolved')>Resolved</option>
                        </select>
                        @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">再現手順</label>
                        <textarea name="steps_to_reproduce" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('steps_to_reproduce', $bugReport->steps_to_reproduce) }}</textarea>
                        @error('steps_to_reproduce') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">詳細</label>
                        <textarea name="description" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $bugReport->description) }}</textarea>
                        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                            更新する
                        </button>
                        <a href="{{ route('bug-reports.show', $bugReport) }}" class="text-sm text-gray-600 hover:underline">
                            詳細へ戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>