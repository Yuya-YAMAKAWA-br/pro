# BRAIDEA サイト リニューアル 第一版（静的HTML）

- `wireframes/` のワイヤーフレーム16ページを、新デザインシステムで組み直したもの。
- 再生成: `python3 tools/site-build/build.py wireframes site`（`assets/css/theme.css` と `assets/js/main.js` は手書き、ほかは生成物）
- デザイン方針: 紺 #151E32 × オレンジ #F97316（CTAは紺文字）、補助色の青 #345B8C、Noto Sans JP × Manrope、64pxグリッドと「編み込み」線のモチーフ。
- 背景動画: `assets/video/hero.mp4` を置くとPCのみ自動再生。スマホとモーション軽減設定では静止画。
- 導入事例の本文は `content/case_studies.py`（正）。静的版は noindex。WordPress では固定ページ cases を公開した時だけメニューに「導入事例」が出る。数値とお客様の声は、根拠と公開の許可があるものだけを載せる。
