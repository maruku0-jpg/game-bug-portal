<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            新規テスター募集
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('tester-calls.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集タイトル</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">対象環境・プラットフォーム</label>
                        <input type="text" name="platform" value="{{ old('platform') }}" placeholder="例: Windows / Web / PC" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('platform') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">対象バージョン（任意）</label>
                        <input type="text" name="target_version" value="{{ old('target_version') }}" placeholder="例: v0.2.0-beta" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('target_version') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集人数</label>
                        <input type="number" name="max_testers" value="{{ old('max_testers', 10) }}" min="1" max="1000" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('max_testers') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">募集要項・テストしてほしい内容</label>
                        <textarea name="description" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                            募集を投稿する
                        </button>
                        <a href="{{ route('tester-calls.index') }}" class="text-sm text-gray-600 hover:underline">
                            一覧へ戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>