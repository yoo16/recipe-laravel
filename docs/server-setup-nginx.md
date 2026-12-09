# サーバー側の設定メモ（EC2 / Nginx）

IaaS（EC2）での構築。サーバー側の設定は教員が行う。授業資料（`recipe-project-summary.html`）には載せない。

## 全体像

| 項目 | 内容 |
|---|---|
| API | `recipe-api.example.com` → Laravel（PHP-FPM） |
| 学生サイト | `recipe-sXX.example.com` → `/var/www/students/sXX/dist`（React のビルド済みファイル） |
| DNS | Cloudflare。`*.example.com` のワイルドカードを EC2 の IP に向ける |
| HTTPS | ワイルドカード証明書（Let's Encrypt の DNS-01 認証）、または Cloudflare のプロキシ |
| 学生の追加 | `/var/www/students/sXX/dist` を置くだけ。Nginx の設定変更は不要 |

## DNS（Cloudflare）

- `*.example.com` を A レコードで EC2 の IP に向ける（1件だけ）。
- 学生ごとのレコード登録は不要。振り分けは Nginx が行う。
- 個別に登録する場合は、Cloudflare の API をスクリプトで呼ぶ。

## Nginx

OS は EC2 の Ubuntu。`sites-available/` に置いて、`sites-enabled/` にシンボリックリンクを作る。

### 学生サイト（1ファイルで全員分）

```nginx
# /etc/nginx/sites-available/recipe-students
server {
    listen 80;
    server_name ~^recipe-(?<student>[a-z0-9]+)\.example\.com$;

    root  /var/www/students/$student/dist;
    index index.html;

    location / {
        try_files $uri /index.html;   # React のルーティング用
    }
}
```

### API（Laravel）

```nginx
# /etc/nginx/sites-available/recipe-api
server {
    listen 80;
    server_name recipe-api.example.com;
    root /var/www/recipe/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php-fpm.sock;   # 環境により異なる
    }
}
```

### 有効化と反映

```sh
sudo ln -s /etc/nginx/sites-available/recipe-students /etc/nginx/sites-enabled/
sudo ln -s /etc/nginx/sites-available/recipe-api /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## 本サーバーの構成の候補

学生には講義しない。学生が見るのは API の URL と JSON の形だけなので、中の実装は後から変えられる。

| 候補 | 内容 |
|---|---|
| A. Laravel のみ（標準） | 管理画面も公開 API も Laravel（PHP-FPM） |
| B. Laravel × Rust | 管理画面と DB のマイグレーションは Laravel、公開の読み取り API だけ Rust（Axum など）。Nginx で `/api/public/` を Rust に振り分ける |

- **API の互換:** 候補が変わっても、エンドポイントの URL、JSON の項目名、CORS、写真の URL の形を揃える。学生の React は変更不要。
- **仕様書:** 先に OpenAPI などで API の仕様を決めておくと、どちらにも合わせられる。
- **DB:** 候補 B は、2つのプロセスが同じ DB を使うので **PostgreSQL** にする（SQLite は不向き）。テーブルの作成は Laravel 側に1本化し、Rust は読むだけにする。学生のPCは SQLite のままでよい。

### 候補 B の Nginx（抜粋）

```nginx
server {
    listen 80;
    server_name recipe-api.example.com;

    # 公開の読み取り API は Rust へ
    location /api/public/ {
        proxy_pass http://127.0.0.1:8080;   # Rust のポートは仮
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    # それ以外（管理画面など）は Laravel へ
    root /var/www/recipe/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php-fpm.sock;
    }
}
```

- Rust のプロセスは、`systemd` のサービスとして常駐させる。
- Rust への CORS の設定は、Rust 側のミドルウェアで行う（Laravel の `config/cors.php` は効かない）。

## 注意点

- **API の名前:** `recipe-api` は学生用の正規表現にも一致するが、Nginx は完全一致の `server_name` を正規表現より優先するため、API 側に振り分けられる。
- **学生名の文字種:** `[a-z0-9]+` に限り、`../` のような不正な名前を受け付けない。
- **dist の置き場所:** ホーム以外（`/var/www/students/`）にする。ホームだと Nginx が読めるよう権限の調整が必要になる。
- **HTTPS:** 証明書の設定後、`listen 443 ssl;` の server ブロックを追加し、80 番は 443 番へリダイレクトする。
- **CORS:** Laravel 側で、学生サイトのドメイン（`recipe-*.example.com`）からのアクセスを許可する。

## SSH 鍵の登録

1. 学生が自分のPCで `ssh-keygen -t ed25519` を実行し、公開鍵（`.pub` の中身）を Teams の Forms で提出する。
2. 教員が回答を集め、EC2 の該当ユーザーの `~/.ssh/authorized_keys` に登録する。
3. 秘密鍵が混ざって届いたら、その回答を削除し、学生に鍵を作り直してもらう。

## 授業後

公開を止め、サブドメインを閉じる。登録した公開鍵とユーザーを削除する。
