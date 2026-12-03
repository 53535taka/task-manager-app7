# COACHTECH タスク管理アプリ（7周目）

## 概要

ユーザーがログインし、自分のタスクを登録・管理できるアプリケーションです。タスクはカテゴリごとに分類でき、優先度を設定できます。また、タスク一覧・詳細を取得できる公開APIを実装しています。

## 作成者

五味 孝興

## リポジトリ

https://github.com/53535taka/task-manager-app7

## 使用技術

- PHP 8.5.13
- Laravel 10.50.5
- Laravel Fortify 1.36.2
- MySQL 8.4
- Docker
- Tailwind CSS 3.4.19
- Vite 5
- Node.js 24.22.3
- npm 12.2.3

## ER図

```mermaid
erDiagram
    users ||--o{ tasks : "has"
    categories ||--o{ tasks : "has"

    users {
        bigint id PK
    }

    categories {
        bigint id PK
        string name
        timestamp created_at
        timestamp updated_at
    }

    tasks {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string title
        text description
        tinyint priority
        timestamp created_at
        timestamp updated_at
    }
```

## 開発環境

- アプリケーション：http://localhost
- phpMyAdmin：http://localhost:8080
- Vite（開発サーバー起動時）：http://localhost:5173

## 環境構築

### 前提条件

以下をインストールしておいてください。

- Docker Desktop
- Git
- Composer

また、GitHubのプライベートリポジトリにアクセスできるよう、SSH接続の設定が必要です。

### 1. リポジトリをクローンする

ターミナルを開き、次のコマンドを1行ずつ実行します。

```bash
git clone git@github.com:53535taka/task-manager-app7.git
```

```bash
cd task-manager-app7
```

### 2. 環境設定ファイルを作成する

```bash
cp .env.example .env
```

### 3. データベース接続設定を変更する

`.env` ファイルを開き、データベースの設定を以下のように変更します。

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. Composerパッケージをインストールする

```bash
composer install
```

### 5. Dockerコンテナを起動する

```bash
./vendor/bin/sail up -d
```

### 6. アプリケーションキーを作成する

```bash
./vendor/bin/sail artisan key:generate
```

### 7. データベースのテーブルを作成する

```bash
./vendor/bin/sail artisan migrate
```

### 8. npmパッケージをインストールする

```bash
./vendor/bin/sail npm install
```

### 9. フロントエンドのファイルをビルドする

```bash
./vendor/bin/sail npm run build
```

開発中にViteの開発サーバーを使用する場合は、別のターミナルを開き、以下を実行します。

```bash
./vendor/bin/sail npm run dev
```

開発サーバーを停止するときは、ターミナルで `Ctrl + C` を押します。

### 10. アプリケーションにアクセスする

ブラウザを開き、以下のURLにアクセスします。

- **アプリケーション**
  http://localhost

- **phpMyAdmin**
  http://localhost:8080

アプリケーションのトップページからログイン画面へ進み、ユーザー登録またはログインを行います。

## テスト

以下のコマンドでテストを実行できます。

```bash
./vendor/bin/sail test
```

## 主な機能

- ユーザー登録・ログイン・ログアウト
- カテゴリの登録・一覧・詳細・編集・削除
- タスクの登録・一覧・詳細・編集・削除
- タスクの優先度設定
- ログインユーザー本人のタスクのみ操作できるアクセス制御
- 公開APIによるタスク一覧・詳細取得

## APIエンドポイント

| メソッド | エンドポイント      | 内容           |
| -------- | ------------------- | -------------- |
| GET      | `/api/tasks`        | タスク一覧取得 |
| GET      | `/api/tasks/{task}` | タスク詳細取得 |

※タスク取得APIは認証不要です。

## Dockerコンテナの停止

開発を終了するときは、プロジェクトのディレクトリで以下を実行します。

```bash
./vendor/bin/sail down
```
