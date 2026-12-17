# ブレイディア自社サイトリニューアル 引き継ぎ資料

作成日: 2026-12-17(旧プロジェクト「ブレイディアサイトリニューアル」から新プロジェクトへの移行用)

> **新プロジェクトのClaudeへ:** この資料だけで作業を続けられるように書いています。旧プロジェクトのメモ・ファイル・会話は引き継がれません。まず「6. 未完了の作業」を確認し、ユーザーにどれから進めるか聞いてください。ユーザーとは日本語でやり取りします(音声入力が多いので、聞き間違いらしき語は文脈で補ってください)。パスワード等の秘密情報はこの資料に書いていません。ログインはユーザー本人が行います。

---

## 1. 目的と前提

- **目的:** 株式会社ブレイディア(BRAIDEA)の自社サイト https://www.braidea.com/ を、マーケター兼ブランドデザイナーの視点で改善する。
- **主軸の事業:** 「デジタルマーケティング伴走支援」+ブランディング。AI検索(Gemini・ChatGPT等)に推薦される会社になることが大きな狙い(顧客企業がGeminiに薦められて依頼先を変えた実例がある)。
- **トップコピー(決定):** 「AI時代に、選ばれ続ける企業をつくる。」
- **FV(決定):** サブコピー「戦略から実行、そして内製化まで…」、CTA「マーケティングの課題を相談する」。METHOD セクションの文言もOK済み。
- **別ブランドの扱い(決定):** データ復旧(DATASMART https://www.datasmart.co.jp/ )とスマホ修理(SMARTFIX)は別ブランド。本サイトはマーケ支援に一本化し、会社情報などから別ブランドへリンク。旧ページは301転送の方針(スマホ修理の転送先URLは未回答)。
- **オウンドメディアの見せ方(ユーザー要望):** DATASMART配下で運営しているメディアを自社事例として「オウンドメディア構築もできる」と見せる。
  - スマホお助けガイド https://www.datasmart.co.jp/smartphone-howto/ (BtoC)
  - 情報漏えい・社内不正 初動ハンドブック https://www.datasmart.co.jp/incident/ (BtoB)
  - 公開できる数値(PV・記事数等)は現時点でなし → 設計の考え方と実物リンクで見せる。

## 2. ブランド・デザイン方針

- 色: 紺 `#151E32` × オレンジ `#F97316`(オレンジのCTAボタンの文字は紺)、補助色の青 `#345B8C`
- フォント: Noto Sans JP × Manrope
- 64pxグリッド、「編み込み(braid)」の線モチーフ
- トップFV右側: 3本の束が編み込まれながら左→右へゆっくり流れる線。オレンジの線に光が走る。静止すると「玉ねぎに見える」とユーザー指摘があり、動きありの形に作り直し済み。`prefers-reduced-motion` では静止。
- FV背景に大きく薄い「BRAIDEA」を敷き、**AIの2文字だけオレンジ**にする演出(ロゴ自体は変えない、とユーザーと合意)。
- ファビコン: 紺タイル+白/青の編み込み+オレンジのドット(12/15作成、12/17公開)。
- 実績の数値は載せない方針(根拠のある数字が出るまで)。
- 参考: AI検索対策の提案(要点)= 構造化データ以上に「何の会社かを一文で固定する」「数字つきの事例を出す」「外部での言及を増やす」が効く。meta description / OGP / JSON-LD / FAQ が未整備。

## 3. サイト構成

### 公開中(新テーマ braidea-2026、2026-12-11 公開)
| ページ | URL | 備考 |
|---|---|---|
| トップ | `/` | front-page.php |
| サービス一覧 | `/services/` | WP page ID 176 |
| サービス10本 | `/services/marketing/` `digital/` `seo/` `lpo/` `content-marketing/` `sns/` `email-marketing/` `inhouse/` `sales/` `branding/` | 子ページ。sales は旧「採用マーケ」(page 194)を改名、branding は page 212 新規 |
| 会社概要 | `/company/` | **内容はテーマの page-company.php に直書き**(WP本文を編集しても反映されない) |
| 資料ダウンロード | `/download/` | 資料がないため「準備中」表示 |
| お問い合わせ | `/contact/`(page 30)+確認/エラー/完了 | MW WP Form key=202 |

### 非公開
- 事例一覧 `/cases/`(page 196)、事例詳細 `/case-detail/`(noindex、ナビ外)。ユーザー決定で非公開維持(出せる事例はいくつかある)。

### 問題のある旧ページ
- `/aboutus/` が公開中で、本文が意味のない一文だけ(会社情報なし)。→ 6章の判断待ち。

### サービス本文
- 正は リポジトリの `content/service_pages.py`。WP各ページの本文に投入済み(テーマは本文があればそれを表示)。
- 推測で書いた箇所(料金・期間・対応範囲・ツール名)は `docs/service-pages-assumptions.md` に列挙。ユーザーの事実確認がまだ。
- 料金目安: 伴走支援 月15万円〜、運用型広告 初期5万円〜+広告費15〜20%、SEO・AI検索 月10万円〜、Web/LP改善 スポット8万円〜、コンテンツ 月10万円〜(推測)、他は個別見積り。

### 将来の構成案(第一版、ユーザー未確定)
- コラム `/column/{カテゴリ}/{記事}/`(ユーザー提示の19カテゴリ・約140項目のマーケティングツリーを記事カテゴリに使う)、事例 `/case/`、資料 `/download/`。
- ユーザー決定: **事例は独立して作る。コラムは事例の施策や考え方を具体的に解説する記事にし、記事下に関連事例をぶら下げる。** 一般論の量産記事は不要。
- `/service/content/owned-media/` 新設案(上記メディアを事例に)。

## 4. リポジトリ

- GitHub: `Yuya-YAMAKAWA-br/pro`(リポ名に braidea は入っていない)。**現在は公開(public)設定。ユーザーは非公開にしたい**(6章)。

| ブランチ | 中身 |
|---|---|
| `main` | 旧サイトの top.html, service.html(2026-03) |
| `claude/website-redesign-planning-GPEIQ` | `docs/design-brief-for-claude-design.md`(デザインブリーフ)、`wireframes/`(16ページ)、`content/services.md` |
| `claude/site-renewal-v1` | 新サイト一式(静的版・テーマ生成ツール・テーマ)。12/12 FV線アニメまで |
| **`claude/project-thread-n2utu0`** | **最新。** site-renewal-v1 + スマホメニュー修正 + ファビコン(12/15)。**公開中のサーバーと一致するのはこのブランチ** |
| `claude/project-thread-1ml0zx` | この引き継ぎ資料(`docs/handoff.md`)を追加したブランチ(最新ブランチから派生) |

### 主要ファイル(最新ブランチ)
- `site/` … 静的HTML版16ページ。`site/assets/css/theme.css` と `site/assets/js/main.js` は手書き、他は生成物。再生成: `python3 tools/site-build/build.py wireframes site`
- `tools/site-build/build_theme.py` … `site/` から WordPress クラシックテーマを生成。`python3 tools/site-build/build_theme.py site wp-theme/braidea-2026`(BeautifulSoup 必要)
- `wp-theme/braidea-2026/` … 生成済みテーマ(page-{slug}.php がページごとにある)
- `content/service_pages.py` … サービス10本の本文(正)。`dist/wp-page-content/*.html` が投入用HTML
- `dist/braidea-2026-files.zip` … テーマ一式のzip、`dist/braidea-2026-patch-menu-favicon.zip` … 12/15差分
- `tools/braidea-mail-log.php` / `dist/mu-plugins.zip` … フォーム調査用の一時メールログ(6章で削除予定)
- **修正の流れ:** `site/` を直す → `build_theme.py` でテーマ再生成 → 変更ファイルだけサーバーへ上書き(テーマ直編集で済ませた場合も `site/` 側に戻しておくこと)

## 5. WordPress / Xserver / ドメイン

- WP管理画面: https://www.braidea.com/wp-admin/ (ユーザーがログイン)
- Xserverサーバーパネル: https://secure.xserver.ne.jp/xapanel/xserver/index (ユーザーがログイン。ログイン画面にCAPTCHAあり)
- 有効テーマ: **BRAIDEA 2026**(`wp-content/themes/braidea-2026`)。旧テーマ「Braidea_Theme」も残っており、戻すときは 外観 > テーマ で有効化。
- 12/11実施済み(ユーザー承認): PHP 5.3→8.3(braidea.comのみ)、WP 5.1→7.2、プラグイン全件更新。古い証明書で更新DLが失敗したため `wp-includes/certificates` を差し替え。停止中の Revolution Slider / Huge IT Slider / Contact Form 7 / Hello Dolly は削除済み。
- フォーム: **MW WP Form のみ使用。** 新フォーム「お問い合わせ（2026リニューアル用）」key=202 を新テーマが使用(page-contact / -confirm / -error / -thanks.php)。既存 key=86 は旧テーマ用なので触らない。MW WP Form CAPTCHA 1.3.2 は古いまま。通知先 team@braidea.com、自動返信は送信者宛(テストでは yamakawa@)。
- メール: Google Workspace(MX 5件)。
- ドメイン: 登録はお名前.com、ネームサーバーは現在 Xserver(ns1〜5.xserver.jp)のはず。Cloudflare(Free)に braidea.com を追加済みで DNS も Xserver と一致確認済み(割当NS: chin / jake .ns.cloudflare.com)。**NS切り替えはお名前.comへのログイン待ちのまま止まっている(完了報告なし、要確認)。**

### サーバーへのファイル配置方法
- **基本(今後):** ユーザーが Xserver のファイルマネージャで `wp-content/themes/braidea-2026/` を開き、変更ファイルをアップロードで上書きする。上書き前に既存ファイルをダウンロードして控えると安全。12/17 のスマホメニュー・ファビコン修正はこの方法で反映済み。
- 以前の方法: ファイルマネージャで GitHub raw の zip をJSで入力欄に渡して展開(zip名のフォルダが作られる仕様なので zip名=フォルダ名にする)。**リポジトリを非公開にすると raw URL が使えなくなるので、この方法は使えなくなる。**
- WP管理画面からページを更新する時の注意: 親ページが非公開だと親ドロップダウンに出ず parent が0になる → 子ページは parent_id=176 を明示する。
- MW WP Form がクエリを消してリダイレクトするため、カスタマイザーでは問い合わせ系ページをプレビューできない。

## 6. 未完了の作業(優先度順の目安)

1. **会社紹介ページ `/aboutus/` の対応(ユーザー判断待ち)** — 公開中だが中身がない。選択肢:
   - (推奨)aboutus を非公開にし、`/aboutus/` → `/company/` へ301転送(会社情報を1ページに集約、旧URLの評価を生かす)
   - 非公開にするだけ(旧URLは404)
   - 代表メッセージ等で独自ページとして作り直す
   - 併せて、`/company/` をWP本文から編集できる作りにするかも確認。
2. **フォーム送信メールが Gmail に届かない** — サーバーの wp_mail は「送信成功」、バウンスなし、SPF問題なし。Google Workspace 側の隔離/なりすまし判定の疑い。ユーザーに管理コンソールの「隔離」に件名「お問い合わせがありました」「お問い合わせありがとうございます」が入っていないか確認を依頼したまま。解決策候補: 隔離の許可設定、送信元アドレスの見直し、SMTP(Google Workspace経由)送信プラグインの導入、DKIM/DMARC確認。
   - **調査後に必ず削除:** 一時ログ `wp-content/mu-plugins/braidea-mail-log.php` と、出力ファイル `/home/braidea/braidea.com/braidea-maillog.txt`(メールアドレス等が残るため)。
3. **導入事例ページを作りたい(ユーザー意向)** — `/cases/` と `/case-detail/` は非公開のまま。出せる事例はいくつかあるとのこと。事例の中身(業種・課題・施策・成果の出し方)をユーザーから聞き取り、上記2メディアの自社事例も含めて作成 → 公開前に確認。
4. **リポジトリの非公開化** — API不可のためユーザーが GitHub の Settings > 一番下 Change visibility > Private で行う。非公開後は raw 経由の配置が使えなくなる点に注意。
5. **Cloudflare へのネームサーバー切り替え** — お名前.com でNSを chin/jake.ns.cloudflare.com に変更。メール(MX)に影響するので実施前に確認。急ぎではない。
6. **トップのタイトルタグ** — タブ/検索結果のタイトルが旧キャッチ「株式会社ブレイディア – Webマーケティングと事業開発を行っている会社です。」のまま(12/12時点)。新コピー等への変更をユーザーに提案済み、回答待ち。
7. **サービス本文の事実確認** — `docs/service-pages-assumptions.md` の推測箇所(料金・期間・対応範囲・ツール)。
8. その他: 旧テーマの contact テンプレート上部に `ob_start(); var_dump($_SERVER)…` が表示されていた(旧テーマなので現状影響なし)。meta description / OGP / JSON-LD / FAQ の整備(AI検索対策)。資料ダウンロードの資料作成。スマホ修理の転送先URL。

## 7. 作業上の注意

- **公開サイトに影響する操作(テーマ有効化、ページ公開、ファイル上書き、DNS、プラグイン削除など)は必ず事前にユーザーの了承を取る。** 下書き・非公開での準備は先に進めてよい。
- 旧プロジェクトでは、アカウントが「信頼済みデバイス」必須の設定のため、ユーザーのPCのブラウザ(Xserver・WP管理画面)を操作できなかった。新プロジェクト(Claudeデスクトップアプリの非公開プロジェクト)で接続できれば、ユーザーがログインしたブラウザで作業できる。接続できない場合はユーザーにアップロードしてもらう。
- クラウド環境の bash/curl からは braidea.com にプロキシで接続できなかった。公開サイトの確認はブラウザ(クラウドブラウザ等)で行う。
- ChatGPT への相談はユーザーのChrome経由で、と依頼されたことがある。ChatGPT入力欄に下書きが残っていることがあるので空を確認してから入力する。
- ブラウザのキャッシュで古いファビコン等が見えることがある(再読み込みを案内)。
- 旧プロジェクトの成果物(claude.ai 上の資料、新プロジェクトから見られない可能性あり): AI検索対策提案書v1 https://claude.ai/artifact/Dry9PZMTUo1JWnrvsqtS61 、サイト構成設計書 第一版 https://claude.ai/artifact/WBbcPdPMAGTi3d2o6iV4Kn
