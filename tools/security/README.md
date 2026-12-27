# サイトの安全対策（braidea.com）

| ファイル | 置き場所 | 戻し方 |
|---|---|---|
| `braidea-security.php` | `wp-content/mu-plugins/` | ファイルを削除 |
| `htaccess-braidea-security.txt` | `public_html/.htaccess` の先頭に貼り付け（既存の行は変えない） | `# BEGIN` から `# END Braidea Security` までを削除 |

- `xmlrpc.php` は SiteGuard の「XML-RPC 防御」を「XML-RPC 無効化」にして閉じる。
- SiteGuard の「REST API 無効化」は使わない。編集画面や今後の連携を止めるおそれがあるため、ユーザー一覧だけを `braidea-security.php` で閉じる。
- HSTS は 1 週間（604800 秒）から始め、問題がなければ 1 年に延ばす。ブラウザに残る設定なので、行を消しても期限までは効く。サブドメインには適用しない。
- CSP は埋め込みの制限と古い形式の禁止だけ。読み込めるスクリプトは制限していない。

## 確認したこと

- WordPress 6.6 と Apache の試験サイト: ログイン名とバージョンが出る経路が閉じること、ログイン後の記事投稿と管理画面が動くこと。
- 本番（WordPress 7.2、2026-12-27 に反映）: 同じ経路が閉じたこと、主なページと会社概要の地図、フォームの確認画面、管理画面とカスタマイザーが動くこと。フォームの送信は試していない。
