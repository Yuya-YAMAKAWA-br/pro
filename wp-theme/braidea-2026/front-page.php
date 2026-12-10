<?php
/**
 * index（静的版 site/index.html から生成）
 */
get_header();
?>


<section class="hero" id="hero">
<div class="hero-media">
<div class="hero-poster"></div>
<!-- 背景動画: assets/video/hero.mp4 と hero-poster.jpg を置くと自動で再生（スマホ・モーション軽減設定では静止画） -->
<video class="hero-video" data-src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero.mp4' ) ); ?>" loop="" muted="" playsinline="" poster="" preload="none"></video>
</div>
<div class="hero-overlay"></div>
<div class="hero-grid"></div>
<svg aria-hidden="true" class="hero-braid" preserveaspectratio="xMaxYMid meet" viewbox="0 0 900 600"><path class="" d="M0 70 C198 70 252 530 450 530 S648 265 900 265" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="1.0"></path><path class="" d="M0 116 C198 116 252 484 450 484 S648 272 900 272" stroke="#8FB0D9" stroke-opacity="0.32" stroke-width="1.0"></path><path class="" d="M0 162 C198 162 252 438 450 438 S648 279 900 279" stroke="#FFFFFF" stroke-opacity="0.42" stroke-width="1.0"></path><path class="accent" d="M0 208 C198 208 252 392 450 392 S648 286 900 286" stroke="#F97316" stroke-opacity="0.90" stroke-width="1.8"></path><path class="" d="M0 254 C198 254 252 346 450 346 S648 293 900 293" stroke="#FFFFFF" stroke-opacity="0.62" stroke-width="1.0"></path><path class="" d="M0 300 C198 300 252 300 450 300 S648 300 900 300" stroke="#8FB0D9" stroke-opacity="0.72" stroke-width="1.0"></path><path class="" d="M0 346 C198 346 252 254 450 254 S648 307 900 307" stroke="#FFFFFF" stroke-opacity="0.62" stroke-width="1.0"></path><path class="" d="M0 392 C198 392 252 208 450 208 S648 314 900 314" stroke="#8FB0D9" stroke-opacity="0.52" stroke-width="1.0"></path><path class="" d="M0 438 C198 438 252 162 450 162 S648 321 900 321" stroke="#FFFFFF" stroke-opacity="0.42" stroke-width="1.0"></path><path class="" d="M0 484 C198 484 252 116 450 116 S648 328 900 328" stroke="#8FB0D9" stroke-opacity="0.32" stroke-width="1.0"></path><path class="" d="M0 530 C198 530 252 70 450 70 S648 335 900 335" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="1.0"></path></svg>
<div aria-hidden="true" class="hero-wordmark">BR<span class="ai">AI</span>DEA</div>
<div class="hero-content">
<p class="hero-eyebrow">INTEGRATED MARKETING PARTNER</p>
<h1><span class="nb">AI時代に、</span><br/><span class="nb">選ばれ続ける</span><span class="nb">企業をつくる。</span></h1>
<p class="hero-lead">戦略から実行、そして内製化まで。<br/>ブランド・マーケティング・営業を横断し、企業が自ら成長できる仕組みをつくります。</p>
<div class="hero-buttons">
<a class="btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">マーケティングの課題を相談する</a>
<a class="btn-secondary" href="<?php echo esc_url( home_url( '/download/' ) ); ?>">資料ダウンロード</a>
</div>
<p class="hero-note">具体的な施策が決まっていない段階でも、お気軽にご相談ください。</p>
</div>
<div aria-hidden="true" class="hero-scroll">SCROLL</div>
<button aria-label="背景動画を停止" class="hero-video-toggle" type="button"></button>
</section>
<section class="challenges-ed" id="challenges">
<div class="ed-inner">
<div class="ed-head">
<div class="section-label">CHALLENGES</div>
<h2 class="section-title">こんな課題は<br/>ありませんか？</h2>
<p class="section-text">マーケティング施策の断片的な運用では、成果は最大化できません。</p>
</div>
<ol class="ed-list">
<li><span class="ed-num">01</span><div><h3>広告費をかけているが、成果が見えない</h3><p>運用型広告のROIが不透明で、投資判断ができない。</p></div></li>
<li><span class="ed-num">02</span><div><h3>SEO対策が追いつかない</h3><p>LLMO時代の検索最適化に、既存の手法では対応しきれない。</p></div></li>
<li><span class="ed-num">03</span><div><h3>生成AIを活用したいが、何から始めるべきか</h3><p>導入は検討中だが、自社に合った活用法がわからない。</p></div></li>
</ol>
</div>
</section><section class="method" id="method">
<div class="method-inner">
<div class="method-text">
<div class="section-label">BRAIDEA METHOD</div>
<h2 class="section-title"><span class="nb">施策を増やすのではなく、</span><br/><span class="nb">成果が生まれる</span><span class="nb">構造をつくる。</span></h2>
<p class="section-text">ブランド、広告、SEO・AI検索、サイト改善、AI活用、営業。ばらばらに動きがちな施策を、事業のゴールから逆算して一本に編み上げます。戦略を描いて終わりではなく、実行に入り込み、最後は貴社のチームが自走できる状態まで伴走します。</p>
</div>
<div aria-label="戦略設計、実行支援、内製化支援の3段階" class="method-diagram">
<svg aria-hidden="true" class="method-lines" viewbox="0 0 600 360">
<path d="M0 40 C150 40 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".35"></path>
<path d="M0 110 C150 110 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".5"></path>
<path d="M0 180 C150 180 150 180 300 180 S450 180 600 180" stroke="#F97316" stroke-width="2"></path>
<path d="M0 250 C150 250 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".5"></path>
<path d="M0 320 C150 320 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".35"></path>
</svg>
<ol class="method-steps">
<li><span class="method-num">01</span><span class="method-en">STRATEGY</span><strong>戦略設計</strong><p>事業目標からKGI・KPIを逆算し、施策の優先順位を決める。</p></li>
<li><span class="method-num">02</span><span class="method-en">EXECUTION</span><strong>実行支援</strong><p>広告・SEO/LLMO・サイト改善・AI導入をワンチームで回す。</p></li>
<li><span class="method-num">03</span><span class="method-en">ENABLEMENT</span><strong>内製化支援</strong><p>仕組みとノウハウを残し、自走できる組織をつくる。</p></li>
</ol>
</div>
</div>
</section>
<section class="services" id="services">
<div class="section-label">SERVICES</div>
<h2 class="section-title">サービス</h2>
<p class="section-subtitle" style="margin: 0 auto 60px;">
    戦略から実行まで、一気通貫で支援します。
  </p>
<div class="services-grid">
<div class="service-card">
<div class="service-num">01</div>
<h3>総合マーケティング伴走</h3>
<p>戦略設計から施策実行・効果測定まで、マーケティングの全体最適をワンチームで伴走。</p>
<div class="service-tags">
<span>戦略立案</span>
<span>KPI設計</span>
<span>施策管理</span>
<span>PDCA運用</span>
</div>
<a class="service-link" href="<?php echo esc_url( home_url( '/services/marketing/' ) ); ?>">詳しく見る →</a>
</div>
<div class="service-card">
<div class="service-num">02</div>
<h3>デジタル集客</h3>
<p>リスティング広告・SNS広告・運用型広告を最適配分し、効率的にリードを獲得。</p>
<div class="service-tags">
<span>Google広告</span>
<span>Meta広告</span>
<span>LINE広告</span>
<span>運用最適化</span>
</div>
<a class="service-link" href="<?php echo esc_url( home_url( '/services/digital/' ) ); ?>">詳しく見る →</a>
</div>
<div class="service-card">
<div class="service-num">03</div>
<h3>サイト改善（LLMO/SEO）</h3>
<p>生成AI時代の検索最適化に対応。コンテンツ戦略からテクニカルSEOまで包括的に支援。</p>
<div class="service-tags">
<span>LLMO</span>
<span>SEO</span>
<span>オウンドメディア構築</span>
<span>記事制作</span>
</div>
<a class="service-link" href="<?php echo esc_url( home_url( '/services/seo/' ) ); ?>">詳しく見る →</a>
</div>
<div class="service-card">
<div class="service-num">04</div>
<h3>LPO / UI・UX / 解析 / AI導入</h3>
<p>データに基づくLP最適化・UI改善で CVRを向上。生成AIの業務導入も支援。</p>
<div class="service-tags">
<span>LPO</span>
<span>UI/UXデザイン</span>
<span>GA4解析</span>
<span>生成AI導入</span>
</div>
<a class="service-link" href="<?php echo esc_url( home_url( '/services/lpo/' ) ); ?>">詳しく見る →</a>
</div>
</div>
</section>
<section class="wp-cta" id="wp">
<div class="section-label">WHITEPAPER</div>
<h2 class="section-title">お役立ち資料</h2>
<p class="section-subtitle" style="margin: 0 auto 60px;">
    マーケティング課題を解決するためのノウハウを無料で公開中。
  </p>
<div class="wp-cards">
<div class="wp-card">
<div class="wp-card-icon has-svg"><span class="icon-mark"><svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 24 24" width="22"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path></svg></span></div>
<div>
<h4>LLMO/SEO × 生成AI時代の集客戦略</h4>
<p>検索行動の変化に対応する、最新のSEO・LLMO戦略をまとめた資料</p>
</div>
</div>
<div class="wp-card">
<div>
<div class="wp-card-icon has-svg"><span class="icon-mark"><svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 24 24" width="22"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path></svg></span></div>
</div>
<div>
<h4>運用型広告で成果を出す企業がやっていること</h4>
<p>広告費を無駄にしないための運用ノウハウと改善事例集</p>
</div>
</div>
<div class="wp-card">
<div class="wp-card-icon has-svg"><span class="icon-mark"><svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 24 24" width="22"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path></svg></span></div>
<div>
<h4>LPO改善で問い合わせ率を上げる実践ガイド</h4>
<p>CVR改善の具体的手法とA/Bテストの進め方</p>
</div>
</div>
<div class="wp-card">
<div class="wp-card-icon has-svg"><span class="icon-mark"><svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 24 24" width="22"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path></svg></span></div>
<div>
<h4>中小・中堅企業向け 生成AI導入ロードマップ</h4>
<p>業務効率化からマーケ活用まで、段階的な導入ステップを解説</p>
</div>
</div>
</div>
<a class="btn-download" href="<?php echo esc_url( home_url( '/download/' ) ); ?>">資料一覧を見る</a>
</section>
<section class="flow" id="flow">
<div class="section-label">FLOW</div>
<h2 class="section-title">ご支援の流れ</h2>
<p class="section-subtitle" style="margin: 0 auto 60px;">
    お問い合わせから支援開始まで、最短1週間。
  </p>
<div class="flow-steps">
<div class="flow-step">
<div class="flow-step-num">1</div>
<h4>無料相談</h4>
<p>課題・目標を<br/>ヒアリング</p>
</div>
<div class="flow-arrow">→</div>
<div class="flow-step">
<div class="flow-step-num">2</div>
<h4>戦略提案</h4>
<p>最適な施策を<br/>ご提案</p>
</div>
<div class="flow-arrow">→</div>
<div class="flow-step">
<div class="flow-step-num">3</div>
<h4>施策実行</h4>
<p>広告・SEO・<br/>改善を実行</p>
</div>
<div class="flow-arrow">→</div>
<div class="flow-step">
<div class="flow-step-num">4</div>
<h4>効果測定・改善</h4>
<p>データに基づく<br/>PDCA運用</p>
</div>
</div>
</section>
<section class="contact-cta" id="contact">
<h2>まずは無料でご相談ください</h2>
<p>マーケティングの課題整理から、お気軽にどうぞ。</p>
<a class="btn-contact" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a>
</section>


<?php get_footer();
