# 自作ゲーム「モモ注意報!\~狙って撃ち抜け\~」バグ報告＆テスター募集ポータル

## 1. アプリ概要と制作背景（なぜこれを作ったか）
- **対象ゲーム・制作背景**：東京ゲームショウの出展に向けて制作している自作ゲーム『モモ注意報!\~狙って撃ち抜け\~』を、会場で多くの人にストレスなく遊んで楽しんでもらうため、テストプレイ時の不具合報告やテスター募集を一元管理できる専用ポータルを作成しました。
- **主な機能**：バグ報告およびテスター募集の投稿・一覧・詳細・編集・削除、投稿者本人以外の編集・削除制限（403エラー）、バグ報告投稿時のMailable自動メール通知（`BugReportCreatedMail`）、ダッシュボードでの件数集計
- **使用技術**：PHP 8.x / Laravel 12 / Blade / Laravel Breeze / Mailpit / Git & GitHub

## 2. データベース設計（1対多リレーションと制約の意図）
- **テーブル・モデル構成**：
  - `users`（親・1側）：`id` (PK), `name`, `email`, `password` 等（`hasMany` で `BugReport` / `TesterCall` と関連付け）
  - `bug_reports`（子・多側）：`id` (PK), `user_id` (FK), `title`, `game_version`, `severity`, `status`, `steps_to_reproduce`, `description` 等（`belongsTo(User::class)`）
  - `tester_calls`（子・多側）：`id` (PK), `user_id` (FK), `title`, `target_version`, `platform`, `max_testers`, `status`, `description` 等（`belongsTo(User::class)`）
- **設計の工夫**：
  - ユーザー（1側）と各投稿データ（多側）を外部キー `user_id` とリレーション（`hasMany` / `belongsTo`）で紐づけることで、投稿者情報を重複保存せず正規化しました。また、誰が作成したデータかを確実に判定できるため、投稿者本人以外の編集・削除を `abort_unless($bugReport->user_id === $request->user()->id, 403)` で安全に制御しています。

## 3. セキュリティ対策の実装箇所（3大脆弱性への防御）

| 脆弱性 | 防御の仕組み（なぜ防げるか） | 実装したファイル名・該当箇所 |
| :--- | :--- | :--- |
| **XSS** | Bladeの `{{ }}` による自動HTMLエスケープで `<script>` タグ等を無害化（`{!! !!}` は不使用） | `resources/views/bug-reports/`、`resources/views/tester-calls/`、`resources/views/emails/bug-report-created.blade.php` 等 |
| **CSRF** | 全フォームに `@csrf` トークンを配置し、正規画面からの送信かをリクエストごとに検証 | `resources/views/bug-reports/`、`resources/views/tester-calls/`、`resources/views/layouts/navigation.blade.php` 等の各 `<form>` |
| **マスアサインメント** | Model側で `protected $fillable`（ホワイトリスト）を定義し、想定外カラムの意図しない代入を防止 | `app/Models/BugReport.php`、`app/Models/TesterCall.php`、`app/Models/User.php` |

## 4. 認証（Auth）・メール通知・集計の活用ポイント
- **アクセス制御**：認証ルートおよびバグ報告・テスター募集の管理・投稿ルートをミドルウェアで保護し、編集・削除時は投稿者本人かを確認して未許可アクセスを `403` で遮断。
- **メール通知**：`BugReportCreatedMail`（Mailableクラス）を作成し、`Content(text: 'emails.bug-report-created')` を用いて新規バグ報告時に管理者宛てへテキストメールを送信。
- **データ集計**：ダッシュボード画面（`resources/views/dashboard.blade.php` 等）でバグ報告やテスター募集の総件数や状態別件数を集計して表示。

## 5. AI活用（ハーネス＆ループ）における検証・修正ログ
- **AIに与えた制約（ハーネス）**：Laravel 12 の仕様に合わせた実装、全Modelへの `protected $fillable` 定義、Bladeでの `{{ }}` 徹底と `@csrf` 記述、投稿者本人以外の編集・削除制限などを指定。
- **AIの出力を自分の目で発見・修正した箇所（ループ）**：
  - 実装したコードとリレーション構成を自分の目で点検し、`User` モデルへの `hasMany` リレーション追加や、ステータス更新と通常編集のバリデーション分岐、メール送信時の `load('user')` 呼び出しを確認・整備しました。
  - 実際にブラウザからテスト投稿を行って通知メール送信とダッシュボード件数更新の動作を検証し、さらにVS Codeの全体検索で `{!! !!}` の不使用と全フォームへの `@csrf` 配置、および `.env` / `vendor` がGit管理から除外されていることを自分の目で確認しました。