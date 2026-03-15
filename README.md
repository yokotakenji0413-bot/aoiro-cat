# お問い合わせフォーム（COACHTECH確認テスト）

## アプリケーション概要

お問い合わせ内容を送信できるお問い合わせフォームアプリです。
入力画面 → 確認画面 → 送信 → サンクスページ の流れでお問い合わせを送信できます。
また管理画面では保存されたお問い合わせ内容を一覧で確認できます。

---

# 作成した目的

COACHTECH確認テスト課題としてLaravelのMVC構造を理解し、
お問い合わせフォームアプリケーションを構築するため。

---

# アプリケーション機能

* お問い合わせ入力
* 入力内容確認
* お問い合わせ送信（DB保存）
* サンクスページ表示
* 管理画面
* お問い合わせ一覧表示

---

# 使用技術（実行環境）

| 技術      | バージョン |
| ------- | ----- |
| PHP     | 8.4   |
| Laravel | 12    |
| MySQL   | 8.0   |
| nginx   | 1.21  |
| Docker  | 最新    |

---

# ER図

```
+----------------+
|   categories   |
+----------------+
| id             |
| name           |
| created_at     |
| updated_at     |
+----------------+
        │
        │ 1
        │
        │ N
+----------------+
|    contacts    |
+----------------+
| id             |
| category_id    |
| last_name      |
| first_name     |
| gender         |
| email          |
| tel            |
| address        |
| building       |
| detail         |
| created_at     |
| updated_at     |
+----------------+

+----------------+
|      users     |
+----------------+
| id             |
| name           |
| email          |
| password       |
| created_at     |
| updated_at     |
+----------------+
```

## テーブル構造

### contacts

| カラム         | 型         |
| ----------- | --------- |
| id          | bigint    |
| category_id | bigint    |
| last_name   | varchar   |
| first_name  | varchar   |
| gender      | tinyint   |
| email       | varchar   |
| tel         | varchar   |
| address     | varchar   |
| building    | varchar   |
| detail      | text      |
| created_at  | timestamp |
| updated_at  | timestamp |

---

# URL設計

| URL       | 機能         |
| --------- | ---------- |
| /         | お問い合わせ入力画面 |
| /confirm  | 確認画面       |
| /contacts | お問い合わせ保存   |
| /thanks   | サンクスページ    |
| /admin    | 管理画面       |

---

# 環境構築

## リポジトリをクローン

```
git clone https://github.com/yokotakenji0413-bot/aoiro-cat.git
```

## ディレクトリ移動

```
cd aoiro-cat
```

## Dockerコンテナ作成

```
docker-compose up -d --build
```

---

# Laravel環境構築

## PHPコンテナへ入る

```
docker-compose exec php bash
```

## Composerインストール

```
composer install
```

## .envファイル作成

```
cp .env.example .env
```

## アプリケーションキー作成

```
php artisan key:generate
```

## マイグレーション実行

```
php artisan migrate
```

---

# フォルダ構成

```
aoiro_cat
│
├ docker
├ docker-compose.yml
├ README.md
│
└ src
   │
   ├ app
   │   ├ Http
   │   │   └ Controllers
   │   │
   │   └ Models
   │
   ├ database
   │   └ migrations
   │
   ├ public
   │   └ css
   │
   ├ resources
   │   └ views
   │       ├ contact
   │       ├ admin
   │       └ layouts
   │
   └ routes
```

---

# 作成者

横田 憲治
