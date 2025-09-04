# ピグリー
このアプリケーションは、体重管理アプリです。会員登録をすることで、ご利用頂けます。日々の体重や運動習慣などを記録し、一覧表示することができます。また、目標体重も設定することができるため、自分の理想に向かって、日々の変化を可視化しながらモチベーションを維持することができます。

## 環境構築
**Dockerビルド**
1. `git clone git@github.com:yuto982/test3.git`
2. DockerDesktopアプリを立ち上げる
3. `docker-compose up -d --build`

> *MacのM1・M2チップのPCの場合、`no matching manifest for linux/arm64/v8 in the manifest list entries`のメッセージが表示されビルドができないことがあります。
エラーが発生する場合は、docker-compose.ymlファイルの「mysql」内に「platform」の項目を追加で記載してください*
``` bash
mysql:
    platform: linux/x86_64(この文追加)
    image: mysql:8.0.26
    environment:
```

**Laravel環境構築**
1. `docker-compose exec php bash`
2. `composer install`
3. 「.env.example」ファイルを 「.env」ファイルに命名を変更。または、新しく.envファイルを作成
4. .envに以下の環境変数を追加
``` text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
5. アプリケーションキーの作成
``` bash
php artisan key:generate
```

6. マイグレーションの実行
``` bash
php artisan migrate
```

7. シーディングの実行
``` bash
php artisan db:seed
```

## 使用技術(実行環境)
- PHP8.1.33
- Laravel8.83.29
- MySQL8.0.26

## ER図
![alt](er.drawio.png)

## URL
- 開発環境：http://localhost:81/
- phpMyAdmin:：http://localhost:8080/