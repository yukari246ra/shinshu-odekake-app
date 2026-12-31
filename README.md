# 信州おでかけアプリ

- 公開URL：https://shinshu-odekake-app.fly.dev/
- GitHub：https://github.com/yukari246ra/shinshu-odekake-app

※ しばらくアクセスがないと停止するため、最初の表示に時間がかかることがあります。

## 概要

- **どういうサイトか**：長野県の日帰りおでかけスポットを探せるWebアプリです。
- **何ができるか**：利用シーン・エリア・カテゴリで絞り込み、お気に入りの保存、地図・週間天気・口コミの確認ができます。
- **アピールポイント**：車移動が前提の長野県で、天気予報を見ながら、その日の気分で行き先を決められます。

## 作った理由

- 長野県の観光スポットの情報は点在していて、探しづらいと感じていました。
- 「家族で行ける場所」「ひとりで行きたい場所」など、シーン別で探せるアプリが欲しいと思いました。
- 長野県に住んでいる自分が、実際に使いたいアプリを作りたいと思いました。

## 企画趣旨

「長野県のスポットをもっと簡単に探せるようにする」ことが目的です。重視した点は次のとおりです。

- 利用シーン別（家族向け、ひとり向けなど）、エリア別（北信・中信・東信・南信）、カテゴリ別（レストラン・カフェ・観光地など）に探せること
- お気に入りで、行きたい場所を保存できること

長野県は車での移動がほとんどです。そのため公共交通機関は考えず、車で行けて、思い立ったら日帰りで帰ってこられる距離で、その日の気分で行きたい場所を決められるようにしたいという思いで作りました。

## 画面イメージ

| トップ | 一覧・絞り込み |
| --- | --- |
| ![トップページ](docs/images/top.png) | ![スポット一覧](docs/images/list.png) |

| スポット詳細（天気・口コミ） | お気に入り一覧 |
| --- | --- |
| ![スポット詳細](docs/images/detail.png) | ![お気に入り一覧](docs/images/favorite.png) |

| 管理者の登録画面 | スマホ表示 |
| --- | --- |
| ![管理者の登録画面](docs/images/admin.png) | ![スマホ表示](docs/images/mobile.png) |

## 使用技術

| 分類 | 技術 |
| --- | --- |
| バックエンド | Laravel 12.39 |
| フロントエンド | Livewire 3.6 / Flux UI / Tailwind CSS v4 |
| データベース | PostgreSQL 17（公開環境は Neon） |
| 公開環境 | Fly.io（シンガポール） |
| 写真の保存（公開環境） | Fly Volume（停止や再デプロイをしても写真が残る） |
| 開発環境 | Laravel Sail（Docker）/ WSL Ubuntu / Cursor |
| テスト | Pest |
| CI | GitHub Actions（テストと lint） |

## 機能一覧

| 機能 | 内容 | 使用技術 |
| --- | --- | --- |
| スポット検索 | キーワード検索、エリア・カテゴリ・シーン別の絞り込み | Livewire |
| スポット詳細 | 写真2枚、基本情報、地図、週間天気予報、周辺の駐車場検索リンク | Googleマップ、Open-Meteo |
| 口コミ | 星1〜5の評価と本文の投稿・編集・削除、平均評価と件数の表示 | Livewire |
| お気に入り | 登録・解除、お気に入り一覧 | Livewire |
| ユーザー管理 | 登録・ログイン、マイページ | Laravel の認証 |
| 管理者機能 | スポットの登録・編集・削除（管理者のみ） | ミドルウェア（`AdminMiddleware`） |
| 画面 | スマートフォン対応、Webフォント、アイコン | Tailwind CSS、Flux UI |

管理者の判定は `users.role === 'admin'` です。

## 外部API・サービス

| サービス | 使っている場所 |
| --- | --- |
| [Open-Meteo](https://open-meteo.com/) | スポット詳細の週間天気予報（APIキー不要） |
| Googleマップ | スポット詳細の地図表示、周辺の駐車場検索リンク |

### 天気予報の工夫

- 取得した天気予報は30分間キャッシュし、同じスポットを開くたびにAPIを呼ばないようにしています。
- ページの表示を妨げないよう、天気は後から読み込みます。
- 通信のタイムアウトは5秒です。失敗したときはエラー画面にせず、案内文を表示します。
- スポットに緯度・経度が未登録でも、詳細ページは表示されます。

## 工夫した点

### 認可
- 管理者用のボタンは Blade で出し分け、実際の保護は `AdminMiddleware` とコントローラー側の `abort_unless` で行っています。画面で隠すだけでなく、サーバー側でも403を返します。

### 口コミ
- 「1人1スポットにつき1件」を、DBの一意制約（`user_id` と `spot_id` の組み合わせ）とアプリ側の両方で守っています。
- 本文は出力時にエスケープしています。
- 投稿者名は表示しません（他の人の口コミは「ユーザー」、自分の口コミは「あなた」）。

## テスト

Pest でテストを書いています（39 passed / 8 skipped）。skipped は、メール認証・2要素認証が未実装のためです。GitHub Actions で、push のたびにテストと lint を実行しています。

| ファイル | 確認していること |
| --- | --- |
| tests/Feature/SpotReviewsTest.php | 口コミの投稿・編集・削除、権限（本人・管理者・未ログイン）、バリデーション（14件） |
| tests/Feature/SpotScenesTest.php | 1つのスポットに複数の利用シーンを登録できること、変更時に以前のシーンが置き換わること、重複して登録されないこと（3件） |
| tests/Feature/Auth、Settings、DashboardTest.php | ログイン・ログアウト、新規登録、パスワードリセット、プロフィール更新、パスワード変更、アカウント削除、ホームページの表示（Laravel の初期構成に含まれるテスト） |

## データベース

| テーブル | 主な列・内容 |
| --- | --- |
| users | ユーザー（`role` で管理者を判定） |
| spots | スポット（`name`、`area`、`category`、`description`、`address`、営業時間・定休日・電話・駐車場・URL、写真2枚、緯度・経度） |
| scene_spot | スポットの利用シーン（`spot_id`、`scene`）。1つのスポットに複数登録でき、同じ組み合わせは重複しない |
| favorites | お気に入り（`user_id`、`spot_id`）。同じ組み合わせは重複しない |
| reviews | 口コミ（`user_id`、`spot_id`、`rating`、`body`）。同じ組み合わせは重複しない |

`users` を削除すると紐づく `favorites` と `reviews` が、`spots` を削除すると紐づく `favorites`・`reviews`・`scene_spot` が、あわせて削除されます。

### ER図

```mermaid
erDiagram
    users ||--o{ favorites : "お気に入り登録"
    spots ||--o{ favorites : "登録される"
    users ||--o{ reviews : "投稿"
    spots ||--o{ reviews : "投稿される"
    spots ||--o{ scene_spot : "利用シーン"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "user または admin"
    }
    spots {
        bigint id PK
        string name
        string category
        string area
        text description
        string address
        string image_path "写真1"
        string image_path_2 "写真2"
        decimal latitude
        decimal longitude
        string business_hours
        string closed_days
        string phone
        string parking
        string website_url
    }
    favorites {
        bigint id PK
        bigint user_id FK "spot_idとの組で一意"
        bigint spot_id FK
    }
    reviews {
        bigint id PK
        bigint user_id FK "spot_idとの組で一意"
        bigint spot_id FK
        tinyint rating "1〜5"
        text body
    }
    scene_spot {
        bigint id PK
        bigint spot_id FK
        string scene "spot_idとの組で一意"
    }
```

※ 主なテーブルとカラムのみを掲載しています。

## セットアップ

Docker と、Composer が使える環境が必要です。以下はローカル開発用の設定です。

```bash
git clone https://github.com/yukari246ra/shinshu-odekake-app.git
cd shinshu-odekake-app
cp .env.example .env
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

起動後、ブラウザで http://localhost を開きます。

- `db:seed` で、ローカル開発用のアカウントが作られます。管理者は `admin@example.com`、パスワードは `password` です。動作確認用のため、公開環境では使わないでください。
- `db:seed` で、動作確認用のサンプルスポット5件も作られます（写真は付いていないため「画像なし」の画像が表示されます）。スポットは、管理者でログインして画面から追加できます。

### テストの実行

開発用DBのデータを消さないよう、テスト用のDBを指定して実行します。

```bash
./vendor/bin/sail exec -e DB_DATABASE=testing laravel.test php artisan test
```

## 出典・クレジット

- 天気データ：[Open-Meteo](https://open-meteo.com/)（CC BY 4.0）。広告や課金のない非営利のポートフォリオとして利用しています。
- 地図：Googleマップ
- 写真：長野県観光機構（[GoNAGANO](https://www.go-nagano.net/)）の提供写真、[写真AC](https://www.photo-ac.com/) の素材、生成AIで作成した画像を使用しています。イメージ写真のため、実際のスポットと異なる場合があります。