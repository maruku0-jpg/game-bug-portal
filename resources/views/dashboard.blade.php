<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-800 font-medium">
                    ゲームバグ報告＆テスター募集ポータルへようこそ。
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    プレイ中に見つけた不具合の報告や、テストプレイ募集の確認・作成ができます。
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- バグ報告カード -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">バグ報告</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            全 {{ $bugReportCount }} 件（未対応: {{ $openBugReportCount }} 件）
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            再現手順や発生バージョンを記録し、修正・対応状況を管理できます。
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="{{ route('bug-reports.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                            一覧を見る
                        </a>
                        <a href="{{ route('bug-reports.create') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md text-sm hover:bg-gray-50">
                            新規バグ報告
                        </a>
                    </div>
                </div>

                <!-- テスター募集カード -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">テスター募集</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            全 {{ $testerCallCount }} 件（募集中: {{ $openTesterCallCount }} 件）
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            対象バージョンや環境、募集人数を指定してテスターを募集できます。
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="{{ route('tester-calls.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                            一覧を見る
                        </a>
                        <a href="{{ route('tester-calls.create') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md text-sm hover:bg-gray-50">
                            新規テスター募集
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>