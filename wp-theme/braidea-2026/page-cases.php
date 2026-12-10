<?php
/**
 * cases（静的版 site/cases.html から生成）
 */
get_header();
?>


<div class="page-hero">
<div class="label">CASE STUDIES</div>
<h1>支援事例</h1>
<p>クライアントの課題と成果を、数字でお伝えします。<br/>
     再現性のあるマーケティング支援を行っています。</p>
</div>
<div class="filter-bar">
<a class="filter-btn active" href="#">すべて</a>
<a class="filter-btn" href="#">総合マーケティング伴走</a>
<a class="filter-btn" href="#">デジタル集客</a>
<a class="filter-btn" href="#">サイト改善 / LLMO / SEO</a>
<a class="filter-btn" href="#">LPO / UI・UX / AI導入</a>
</div>
<section class="cases-section">
<div class="cases-grid">
<a class="case-card" href="<?php echo esc_url( home_url( '/cases/case-detail/' ) ); ?>">
<div class="case-thumbnail">
        クライアントのキービジュアル<br/>（ロゴ・サービス画像など）
      </div>
<div class="case-body">
<div class="case-tags">
<span class="case-tag">デジタル集客</span>
<span class="case-tag tag-04">LPO / UI・UX</span>
</div>
<div class="case-client">株式会社PRODIG</div>
<div class="case-title">中古スマートフォン EC事業の<br/>広告ROAS改善と購入CVR向上</div>
<div class="case-summary">
          リユースモバイル市場で急成長するPRODIG社のEC・BtoB事業に対し、
          Google広告の構造改善とLPOを組み合わせ、費用対効果を大幅に改善。
        </div>
<div class="case-metrics">
<div class="metric">
<div class="metric-value">3.4<span>x</span></div>
<div class="metric-label">広告ROAS改善</div>
</div>
<div class="metric">
<div class="metric-value">+<span>180</span>%</div>
<div class="metric-label">月間問い合わせ数</div>
</div>
<div class="metric">
<div class="metric-value">2.1<span>x</span></div>
<div class="metric-label">CVR向上</div>
</div>
</div>
<div class="case-link">事例の詳細を見る →</div>
</div>
</a>
<a class="case-card" href="<?php echo esc_url( home_url( '/cases/case-detail/' ) ); ?>">
<div class="case-thumbnail">
        クライアントのキービジュアル<br/>（ロゴ・サービス画像など）
      </div>
<div class="case-body">
<div class="case-tags">
<span class="case-tag tag-03">サイト改善 / SEO</span>
<span class="case-tag">デジタル集客</span>
</div>
<div class="case-client">アイリボンテラキ</div>
<div class="case-title">EC専門店のオーガニック流入を<br/>SEO・コンテンツ戦略で3倍増</div>
<div class="case-summary">
          1951年創業の老舗手芸資材専門店。EC化以降の集客課題に対し、
          コンテンツSEO戦略の抜本的な見直しとサイト構造改善を実施。
        </div>
<div class="case-metrics">
<div class="metric">
<div class="metric-value">+<span>320</span>%</div>
<div class="metric-label">オーガニック流入</div>
</div>
<div class="metric">
<div class="metric-value">+<span>85</span>%</div>
<div class="metric-label">EC月間売上</div>
</div>
<div class="metric">
<div class="metric-value">40<span>語</span></div>
<div class="metric-label">検索1位獲得数</div>
</div>
</div>
<div class="case-link">事例の詳細を見る →</div>
</div>
</a>
</div>
</section>
<section class="bottom-cta">
<h2>あなたの課題も、数字に変えませんか。</h2>
<p>まずは貴社の現状課題を聞かせてください。<br/>初回相談は無料です。</p>
<div class="cta-buttons">
<a class="btn-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">無料相談を申し込む</a>
<a class="btn-outline-white" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス一覧を見る</a>
</div>
</section>


<?php get_footer();
