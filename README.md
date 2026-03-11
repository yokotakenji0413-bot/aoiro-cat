# お問い合わせフォーム

## アプリケーション概要

ユーザーがお問い合わせ内容を入力し、確認画面を経て送信できるお問い合わせフォームアプリです。
また、管理画面ではお問い合わせの一覧表示・検索・削除・エクスポート機能を利用できます。

---

## 環境構築

### Dockerビルド

```bash
git clone git@github.com:yokotakenji0413-bot/aoiro_cat.git
cd aoiro_cat
docker-compose up -d --build
```

---

### Laravel環境構築

```bash
docker-compose exec php bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

---

## 使用技術（実行環境）

* PHP 8.x
* Laravel 8.x
* MySQL 8.x
* nginx
* Docker / Docker Compose

---

## ER図

categoriesテーブルとcontactsテーブルは以下の関係になっています。

```
categories
──────────────
id
content

      │ 1
      │
      │
      │ N
contacts
────────────────
id
category_id
first_name
last_name
gender
email
tell
address
building
detail
```

---

## URL

* 開発環境：<http://localhost/>
* phpMyAdmin：<http://localhost:8080/>

---

## 機能一覧

* お問い合わせ入力
* 確認画面表示
* お問い合わせ送信
* サンクスページ表示
* 管理画面
* お問い合わせ検索
* お問い合わせ削除
* CSVエクスポート

---

## 作成者

横田 憲治
