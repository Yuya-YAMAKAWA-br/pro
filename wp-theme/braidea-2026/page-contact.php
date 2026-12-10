<?php
/**
 * contact（静的版 site/contact.html から生成）
 */
get_header();
?>


<div class="page-hero">
<div class="label">CONTACT</div>
<h1>お問い合わせ</h1>
<p>サービスのご相談・お見積りは無料です。<br/>
     まずはお気軽にご連絡ください。<br/>
<strong style="color:#151E32;">通常2営業日以内にご返信いたします。</strong></p>
</div>
<div class="contact-layout">
<div class="contact-info">
<div class="info-block">
<h3>ご相談の流れ</h3>
<ul class="step-list">
<li>
<div class="step-num">1</div>
<div class="step-text">
<strong>フォームを送信</strong>
<span>右のフォームに必要事項を入力し、送信してください。</span>
</div>
</li>
<li>
<div class="step-num">2</div>
<div class="step-text">
<strong>担当者からご連絡（2営業日以内）</strong>
<span>内容を確認後、担当者よりメールにてご連絡します。</span>
</div>
</li>
<li>
<div class="step-num">3</div>
<div class="step-text">
<strong>オンライン無料相談（30〜60分）</strong>
<span>現状の課題や目標をヒアリング。Zoom / Google Meetにて実施。</span>
</div>
</li>
<li>
<div class="step-num">4</div>
<div class="step-text">
<strong>ご提案・お見積り</strong>
<span>ヒアリング内容をもとに、具体的な支援プランをご提案します。</span>
</div>
</li>
</ul>
</div>
<div class="info-block">
<h3>サービスページ</h3>
<p style="margin-bottom:16px;">ご相談前に各サービスの詳細をご確認いただけます。</p>
<ul class="service-links"><li><a href="<?php echo esc_url( home_url( '/services/branding/' ) ); ?>">ブランディング <span>→</span></a></li><li><a href="<?php echo esc_url( home_url( '/services/marketing/' ) ); ?>">マーケティング伴走支援 <span>→</span></a></li><li><a href="<?php echo esc_url( home_url( '/services/seo/' ) ); ?>">SEO・AI検索対策 <span>→</span></a></li><li><a href="<?php echo esc_url( home_url( '/services/content-marketing/' ) ); ?>">コンテンツ・オウンドメディア <span>→</span></a></li><li><a href="<?php echo esc_url( home_url( '/services/sales/' ) ); ?>">営業支援 <span>→</span></a></li><li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス一覧 <span>→</span></a></li></ul>
</div>
<div class="info-block">
<h3>直接のお問い合わせ</h3>
<p>メールでのご連絡も受け付けております。</p>
<p style="margin-top:12px;font-size:16px;font-weight:700;color:#151E32;">
        info@braidea.com
      </p>
<p style="margin-top:8px;font-size:13px;color:#64748B;">
        ※ 返信まで2営業日程度いただく場合があります。
      </p>
</div>
</div>
<div class="contact-form-wrap">
<div class="form-heading">無料相談を申し込む</div>
<div class="form-lead">フォームに入力後、担当者よりご連絡いたします。<br/>すべての相談・見積りは無料です。</div>
<?php if ( shortcode_exists( 'mwform_formkey' ) ) : echo do_shortcode( '[mwform_formkey key="' . BRAIDEA_FORM_KEY . '"]' ); else : ?><form id="contactForm" onsubmit="handleSubmit(event)">
<div class="field-group">
<label>会社名 <span class="req">必須</span></label>
<input placeholder="株式会社〇〇" required="" type="text"/>
</div>
<div class="field-group">
<label>お名前 <span class="req">必須</span></label>
<input placeholder="山田 太郎" required="" type="text"/>
</div>
<div class="field-group">
<label>メールアドレス <span class="req">必須</span></label>
<input placeholder="taro@example.com" required="" type="email"/>
</div>
<div class="field-group">
<label>電話番号 <span class="opt">任意</span></label>
<input placeholder="03-0000-0000" type="tel"/>
</div>
<div class="field-group">
<label>ご相談内容 <span class="req">必須</span><span class="opt">（複数選択可）</span></label>
<div class="checkbox-group"><label class="checkbox-item"><input type="checkbox"/> ブランディング</label><label class="checkbox-item"><input type="checkbox"/> マーケティング伴走支援</label><label class="checkbox-item"><input type="checkbox"/> 組織づくり・内製化</label><label class="checkbox-item"><input type="checkbox"/> SEO・AI検索対策</label><label class="checkbox-item"><input type="checkbox"/> コンテンツ・オウンドメディア</label><label class="checkbox-item"><input type="checkbox"/> Webサイト・LP改善</label><label class="checkbox-item"><input type="checkbox"/> 運用型広告</label><label class="checkbox-item"><input type="checkbox"/> SNS運用</label><label class="checkbox-item"><input type="checkbox"/> メール・MA／CRM</label><label class="checkbox-item"><input type="checkbox"/> 営業支援</label><label class="checkbox-item"><input type="checkbox"/> その他・まだ決まっていない</label></div>
</div>
<div class="field-group">
<label>ご予算感 <span class="opt">任意</span></label>
<div class="radio-group">
<label class="radio-item"><input name="budget" type="radio"/> 〜50万円 / 月</label>
<label class="radio-item"><input name="budget" type="radio"/> 50〜100万円 / 月</label>
<label class="radio-item"><input name="budget" type="radio"/> 100万円〜 / 月</label>
<label class="radio-item"><input name="budget" type="radio"/> 未定・まず相談したい</label>
</div>
</div>
<div class="field-group">
<label>ご連絡内容 <span class="opt">任意</span></label>
<textarea placeholder="現状の課題や、お問い合わせの背景などをご記入ください。"></textarea>
</div>
<button class="btn-submit" type="submit">送信する →</button>
<div class="submit-note">
        送信することで<a href="<?php echo esc_url( home_url( '/information-security-policy/' ) ); ?>" style="color:#64748B;">プライバシーポリシー</a>に同意したものとみなします。
      </div>
</form><?php endif; ?>
<div class="form-complete" id="formComplete">
<div class="check-icon has-svg"><span class="icon-mark"><svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 24 24" width="22"><circle cx="12" cy="12" r="9"></circle><path d="M8 12l3 3 5-6"></path></svg></span></div>
<h3>送信が完了しました</h3>
<p>お問い合わせありがとうございます。<br/>
         2営業日以内に担当者よりご連絡いたします。<br/><br/>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#345B8C;font-weight:600;">トップページへ戻る</a>
</p>
</div>
</div>
</div>



<?php get_footer();
