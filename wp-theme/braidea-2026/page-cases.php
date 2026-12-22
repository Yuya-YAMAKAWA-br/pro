<?php
/**
 * cases（静的版 site/cases.html から生成）
 */
get_header();
?>

<div class="page-hero cs-hero">
<div class="label">CASE STUDIES</div>
<h1>導入事例</h1>
<p class="lead">課題をどう捉え、何を設計し、何をつくったか。BRAIDEAの仕事を、考え方と実物でご紹介します。</p>
</div>
<section class="section"><div class="section-inner"><div class="cs-grid">
<a class="cs-card" href="<?php echo esc_url( home_url( '/cases/smartphone-howto/' ) ); ?>"><img alt="スマホお助けガイドのトップページ。検索窓と困りごと別のカテゴリが並ぶ" height="562" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/case-smartphone-howto.jpg' ) ); ?>" width="1488"/><div class="cs-card-body"><div class="cs-tags"><span class="cs-kind cs-kind-own">自社事例</span><span>BtoC</span><span>オウンドメディア</span></div><h2>「困った」の言葉から探せる、スマホの手順メディア</h2><p>機能の名前ではなく困りごとで分類し、要点を先に、根拠を最後に示す。日常の困りごとから出会えるメディアの設計です。</p><span class="cs-more">事例を読む →</span></div></a><a class="cs-card" href="<?php echo esc_url( home_url( '/cases/incident-handbook/' ) ); ?>"><img alt="情報漏えい・社内不正 初動ハンドブックのトップページ。最初にやる4つのことが並ぶ" height="562" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/case-incident-handbook.jpg' ) ); ?>" width="1488"/><div class="cs-card-body"><div class="cs-tags"><span class="cs-kind cs-kind-own">自社事例</span><span>BtoB</span><span>オウンドメディア</span></div><h2>専任者がいない会社のための、情報漏えい初動メディア</h2><p>用語の解説ではなく、いま起きている状況から手順にたどり着ける。専門性の高いテーマで信頼されるための設計です。</p><span class="cs-more">事例を読む →</span></div></a>
</div></div></section>
<div class="cta-block" id="cta">
<h2>まずは無料でご相談ください</h2>
<p>施策が決まっていない段階でも構いません。現状の整理からお手伝いします。</p>
<div class="cta-buttons">
<a class="btn-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">無料相談を申し込む</a>
<a class="btn-ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス一覧を見る</a>
</div>
</div>


<?php get_footer();
