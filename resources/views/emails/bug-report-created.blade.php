新しいバグ報告が投稿されました。

タイトル: {{ $bugReport->title }}
投稿者: {{ $bugReport->user?->name ?? '不明' }}
バージョン: {{ $bugReport->game_version ?? '未指定' }}
重大度: {{ $bugReport->severity }}

■ 再現手順
{{ $bugReport->steps_to_reproduce }}

■ 症状・詳細
{{ $bugReport->description }}