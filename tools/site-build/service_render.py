"""content/service_pages.py の本文データから、サービスページの本文HTMLを生成する。
静的版（.html リンク）と WordPress 固定ページ本文（/services/... リンク）の両方に使う。
"""
import os, sys, html as H
sys.path.insert(0, os.path.join(os.path.dirname(__file__), '..', '..', 'content'))
from service_pages import PAGES, COMMON_FLOW

BY_KEY = {p['key']: p for p in PAGES}
SHORT = {
 'service-01-marketing': 'マーケティング伴走支援', 'service-02-digital': '運用型広告',
 'service-03-seo': 'SEO・AI検索対策', 'service-04-lpo': 'Webサイト・LP改善',
 'service-05-content': 'コンテンツ・オウンドメディア', 'service-06-sns': 'SNS運用',
 'service-07-email': 'メール・MA／CRM', 'service-08-inhouse': '組織づくり・内製化',
 'service-09-recruit': '採用マーケティング', 'service-10-branding': 'ブランディング',
}

def static_link(target):
    return {'services': 'services.html', 'contact': 'contact.html', 'download': 'download.html',
            'top': 'index.html'}.get(target, target + '.html')

def wp_link(target, slugs):
    if target in ('services', 'contact', 'download'): return f'/{target}/'
    if target == 'top': return '/'
    return f'/services/{slugs[target]}/'

def e(s): return H.escape(s, quote=False)

def render(p, link, own_media_html=''):
    o = []
    o.append(f'''<div class="page-hero">
<p class="breadcrumb"><a href="{link('top')}">TOP</a> &gt; <a href="{link('services')}">サービス</a> &gt; {e(SHORT[p['key']])}</p>
<div class="service-tag">{p['tag']}</div>
<h1>{e(p['title'])}</h1>
<p class="lead">{e(p['lead'])}</p>
<div class="hero-cta-wrap">
<a class="btn-primary" href="{link('contact')}">この内容で相談する</a>
<a class="btn-outline" href="{link('download')}">資料ダウンロード</a>
</div>
</div>''')
    cards = ''.join(f'<div class="challenge-card"><h3>{e(h)}</h3><p>{e(t)}</p></div>' for h, t in p['challenges'])
    o.append(f'''<section class="section challenges"><div class="section-inner">
<div class="section-label">CHALLENGES</div>
<h2 class="section-title">{e(p['challenges_title'])}</h2>
<p class="section-text">{e(p['challenges_intro'])}</p>
<div class="challenge-grid">{cards}</div>
</div></section>''')
    paras = ''.join(f'<p>{e(t)}</p>' for t in p['what'])
    cyc = '<div class="cycle-arrow">↓</div>'.join(
        f'<div class="cycle-item"><div class="cycle-num">{i}</div><span>{e(s)}</span></div>' for i, s in enumerate(p['cycle'], 1))
    o.append(f'''<section class="section"><div class="section-inner">
<div class="section-label">WHAT WE DO</div>
<h2 class="section-title">{e(p['what_title'])}</h2>
<div class="what-grid"><div class="what-text">{paras}</div>
<div class="what-visual"><h4>進め方の全体像</h4><div class="cycle">{cyc}</div></div></div>
</div></section>''')
    if p.get('own_media') and own_media_html:
        o.append(own_media_html)
    scope = ''.join(f'<div class="scope-item"><div class="scope-check"></div><div><h4>{e(h)}</h4><p>{e(t)}</p></div></div>' for h, t in p['scope'])
    o.append(f'''<section class="section section-alt"><div class="section-inner">
<div class="section-label">SCOPE OF SUPPORT</div>
<h2 class="section-title">支援内容</h2>
<div class="scope-list">{scope}</div>
</div></section>''')
    feats = ''.join(f'<div class="feature-card"><div class="approach-num">{i:02d}</div><h3>{e(h)}</h3><p>{e(t)}</p></div>' for i, (h, t) in enumerate(p['features'], 1))
    o.append(f'''<section class="section features"><div class="section-inner">
<div class="section-label">OUR APPROACH</div>
<h2 class="section-title">{e(p['features_title'])}</h2>
<div class="features-grid features-3">{feats}</div>
</div></section>''')
    flow = ''.join(f'<div class="flow-step"><div class="flow-step-num">{i}</div><h4>{e(h)}</h4><p>{e(t)}</p></div>' for i, (h, t) in enumerate(COMMON_FLOW, 1))
    o.append(f'''<section class="section"><div class="section-inner">
<div class="section-label">FLOW</div>
<h2 class="section-title">ご支援の流れ</h2>
<div class="flow-steps">{flow}</div>
<div class="price-box"><div class="price-label">料金の目安</div><p>{e(p['price'])}</p></div>
</div></section>''')
    faq = ''.join(f'<div class="faq-item"><div class="faq-q">{e(q)}</div><div class="faq-a">{e(a)}</div></div>' for q, a in p['faq'])
    o.append(f'''<section class="section faq"><div class="section-inner">
<div class="section-label">FAQ</div>
<h2 class="section-title">よくある質問</h2>
<div class="faq-list">{faq}</div>
</div></section>''')
    rel = ''.join(f'<a class="related-service" href="{link(k)}"><span class="related-tag">{BY_KEY[k]["tag"]}</span><strong>{e(SHORT[k])}</strong><span class="related-arrow">→</span></a>' for k in p['related'])
    o.append(f'''<section class="section section-alt related-services"><div class="section-inner">
<div class="section-label">RELATED</div>
<h2 class="section-title">あわせて検討されることが多い支援</h2>
<div class="related-grid">{rel}</div>
</div></section>''')
    o.append(f'''<div class="cta-block" id="cta">
<h2>まずは無料でご相談ください</h2>
<p>施策が決まっていない段階でも構いません。現状の整理からお手伝いします。</p>
<div class="cta-buttons">
<a class="btn-white" href="{link('contact')}">無料相談を申し込む</a>
<a class="btn-ghost" href="{link('download')}">資料ダウンロード</a>
</div>
</div>''')
    return '\n'.join(o)

def faq_jsonld(p):
    import json
    return json.dumps({"@context": "https://schema.org", "@type": "FAQPage",
        "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in p['faq']]},
        ensure_ascii=False)

GROUPS = [
 ("Brand & Strategy", "ブランドと戦略 — 何の会社として選ばれるかを決め、全体を設計する", ['service-10-branding', 'service-01-marketing']),
 ("Growth", "集客と成果 — 検索・AI・広告・コンテンツ・サイトで、見つけられ選ばれる", ['service-03-seo', 'service-05-content', 'service-04-lpo', 'service-02-digital', 'service-06-sns', 'service-07-email']),
 ("Organization", "組織と採用 — 社内で回る体制と、仲間を集める仕組みをつくる", ['service-08-inhouse', 'service-09-recruit']),
]

def render_index(link):
    o = [f'''<div class="page-hero">
<div class="label">SERVICES</div>
<h1>サービス一覧</h1>
<p>BRAIDEAは、AI時代のブランディングとデジタルマーケティングを、戦略づくりから実行、社内体制づくりまで伴走して支援します。<br>一つの施策からでも、全体の設計からでもご相談いただけます。</p>
</div>
<section class="overview" id="services"><div class="overview-arms">''']
    for en, ja, keys in GROUPS:
        o.append(f'<div class="category-header"><h2>{en}</h2><p>{e(ja)}</p></div>')
        for k in keys:
            p = BY_KEY[k]
            first = p['lead'].split('。')[0] + '。'
            o.append(f'<a class="overview-arm" href="{link(k)}"><div class="arm-num">{p["tag"].split()[-1]}</div><h3>{e(SHORT[k])}</h3><p>{e(first)}</p><div class="arm-more">詳細を見る →</div></a>')
    o.append('</div></section>')
    o.append(f'''<div class="cta-block" id="cta">
<h2>どの支援が合うか分からない場合も、お気軽にご相談ください</h2>
<p>現状を伺い、必要な支援と優先順位を一緒に整理します。</p>
<div class="cta-buttons">
<a class="btn-white" href="{link('contact')}">無料相談を申し込む</a>
<a class="btn-ghost" href="{link('download')}">資料ダウンロード</a>
</div>
</div>''')
    return '\n'.join(o)
