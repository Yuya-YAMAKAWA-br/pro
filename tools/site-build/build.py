import re, sys, os
from bs4 import BeautifulSoup, Comment
sys.path.insert(0, os.path.dirname(__file__))
from icons import svg, for_emoji, CHANNEL

SRC = sys.argv[1]; OUT = sys.argv[2]
PAGES = ['index','services','service-01-marketing','service-02-digital','service-03-seo','service-04-lpo',
 'service-05-content','service-06-sns','service-07-email','service-08-inhouse','service-09-sales',
 'service-10-branding','cases','case-smartphone-howto','case-incident-handbook','download','company','contact']
NOINDEX = {'cases','case-smartphone-howto','case-incident-handbook'}   # 公開の了承が出るまで検索除外
from service_render import BY_KEY, SHORT, render as render_service, render_index, static_link
from case_render import CASE_BY_KEY, INDEX as CASES_INDEX, render_cases_index, render_case
SERVICES = [(k, SHORT[k]) for k in ['service-10-branding','service-01-marketing','service-03-seo','service-05-content','service-04-lpo','service-02-digital','service-06-sns','service-07-email','service-08-inhouse','service-09-sales']]
DESC = {
 'index':'BRAIDEA（ブレイディア）は、戦略立案から広告運用・サイト改善・生成AI導入まで、成果にコミットする伴走型マーケティング支援会社です。',
}

COLOR_MAP = [
 (r'#1a1a2e\b','#151E32'),(r'#4a6cf7\b','#345B8C'),(r'#667eea\b','#345B8C'),(r'#a78bfa\b','#345B8C'),
 (r'#7b1fa2\b','#345B8C'),(r'#2d3a6e\b','#203B5C'),(r'#0f3460\b','#203B5C'),(r'#0a0a1a\b','#0E1524'),
 (r'#f8f9fa\b','#F4F6F9'),(r'#f0f2f5\b','#F4F6F9'),(r'#eef0fe\b','#EAF0F7'),(r'#f0f4ff\b','#EAF0F7'),
 (r'#f3e5f5\b','#EAF0F7'),(r'#e65100\b','#C2410C'),(r'#ff7043\b','#C2410C'),
 (r'#555\b','#475569'),(r'#666\b','#475569'),(r'#777\b','#475569'),(r'#444\b','#334155'),
 (r'#888\b','#64748B'),(r'#999\b','#64748B'),(r'#aaa\b','#94A3B8'),(r'#333\b','#1E293B'),(r'#111\b','#0F172A'),
 (r'#eee\b','#E2E8F0'),(r'#f0f0f0\b','#EEF2F6'),
 (r'rgba\(26,\s*26,\s*46','rgba(21,30,50'),(r'rgba\(10,\s*10,\s*26','rgba(14,21,36'),
]
def recolor(css):
    for a,b in COLOR_MAP: css = re.sub(a, b, css, flags=re.I)
    css = re.sub(r'font-family:\s*"Helvetica Neue"[^;]*;', '', css)
    return css

LOGO_MARK = ('<svg class="logo-mark" viewBox="0 0 32 32" aria-hidden="true">'
 '<path d="M4 8c8 0 8 16 16 16h8" fill="none" stroke="#345B8C" stroke-width="2.4" stroke-linecap="round"/>'
 '<path d="M4 24c8 0 8-16 16-16h8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>'
 '<circle cx="28" cy="16" r="2.6" fill="#F97316"/></svg>')

NAV = [('services','サービス','services.html'),('flow','ご支援の流れ','index.html#flow'),
       ('download','資料ダウンロード','download.html'),('company','会社情報','company.html')]
def header(page):
    cur = {'services':'services','download':'download','company':'company'}.get(page)
    if page.startswith('service-'): cur='services'
    links=''.join(f'<a href="{h}"{" aria-current=\"page\"" if k==cur else ""}>{t}</a>' for k,t,h in NAV)
    return (f'<header class="site-header" id="site-header">'
      f'<a href="index.html" class="logo" aria-label="BRAIDEA トップへ">{LOGO_MARK}<span>BRAIDEA</span></a>'
      f'<button class="nav-toggle" aria-label="メニューを開く" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>'
      f'<nav class="site-nav" id="site-nav" aria-label="メインメニュー">{links}<a href="contact.html" class="nav-cta">お問い合わせ</a></nav></header>')

def footer():
    svc=''.join(f'<li><a href="{s}.html">{t}</a></li>' for s,t in SERVICES)
    return ('<footer class="site-footer"><div class="footer-inner">'
     f'<div class="footer-brand"><a href="index.html" class="logo">{LOGO_MARK}<span>BRAIDEA</span></a>'
     '<p>AI時代に、選ばれ続ける企業をつくる。<br>ブランディングとマーケティングを、戦略から実行・内製化まで伴走します。</p></div>'
     f'<div class="footer-col"><h3>SERVICES</h3><ul>{svc}</ul></div>'
     '<div class="footer-col"><h3>RESOURCES</h3><ul><li><a href="services.html">サービス一覧</a></li><li><a href="download.html">資料ダウンロード</a></li><li><a href="index.html#flow">ご支援の流れ</a></li></ul></div>'
     '<div class="footer-col"><h3>COMPANY</h3><ul><li><a href="company.html">会社概要</a></li><li><a href="contact.html">お問い合わせ</a></li><li><a href="privacy.html">プライバシーポリシー</a></li></ul></div>'
     '</div><div class="footer-bottom"><span>© 2026 BRAIDEA Inc. All rights reserved.</span><a href="#site-header">ページの先頭へ ↑</a></div></footer>')

def make_braid(w=900, h=600):
    """3本の束が編み込まれながら左から右へ流れるモチーフ。
    周期の倍数ぶん左にはみ出して描き、CSSで1周期ずつ横に流すと継ぎ目なくループする。"""
    import math
    lam = 450                      # 1周期の幅
    amp = 165                      # 振れ幅
    cy = h/2
    x0 = -lam*2; x1 = w + lam      # 余白込みの描画範囲
    def wave(phase, off):
        pts=[]
        x=x0
        while x<=x1:
            y = cy + amp*math.sin(2*math.pi*x/lam + phase) + off*(1+0.15*math.cos(2*math.pi*x/lam + phase))
            pts.append(f"{x:.0f} {y:.1f}")
            x+=15
        return 'M'+' L'.join(pts)
    paths=[]
    strands=[(0,'#FFFFFF'),(2*math.pi/3,'#8FB0D9'),(4*math.pi/3,'#FFFFFF')]
    for si,(ph,col) in enumerate(strands):
        for k,off in enumerate([-18,-9,0,9,18]):
            accent = (si==1 and k==2)
            op = 0.75 if accent else (0.42 if k==2 else 0.22)
            sw = 1.8 if accent else (1.2 if k==2 else 0.9)
            c = '#F97316' if accent else col
            paths.append(f'<path class="{"accent" if accent else ""}" d="{wave(ph,off)}" stroke="{c}" stroke-opacity="{op}" stroke-width="{sw}"/>')
            if accent:
                paths.append(f'<path class="glint" d="{wave(ph,off)}" stroke="#FDBA74" stroke-width="2.6"/>')
    return (f'<svg class="hero-braid" viewBox="0 0 {w} {h}" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">'
            '<defs><linearGradient id="braidFade" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".35" stop-color="#fff" stop-opacity="1"/></linearGradient>'
            f'<mask id="braidMask"><rect width="{w}" height="{h}" fill="url(#braidFade)"/></mask></defs>'
            '<g mask="url(#braidMask)"><g class="braid-flow">'+''.join(paths)+'</g></g></svg>')
BRAID = make_braid()

OWN_MEDIA = """<section class="section own-media">
  <div class="section-inner">
    <div class="section-label">OUR OWN MEDIA</div>
    <h2 class="section-title">オウンドメディアは、自社でも立ち上げ・運営しています。</h2>
    <p class="section-text">BRAIDEAは、グループで運営するデータ復旧サービス「データスマート」の領域で、オウンドメディアを自ら企画・構築し、運営しています。支援先にご提供するノウハウは、この実運用で検証したものです。</p>
    <div class="own-media-grid">
      <div class="own-media-step"><span class="own-media-num">01</span><h3>メディア設計</h3><p>読者・テーマ・カテゴリ設計、編集方針、KPI設計</p></div>
      <div class="own-media-step"><span class="own-media-num">02</span><h3>CMS構築</h3><p>WordPressの設計・構築、テンプレート、計測環境の整備</p></div>
      <div class="own-media-step"><span class="own-media-num">03</span><h3>記事制作・運用</h3><p>キーワード設計、構成、執筆・編集、公開後のリライト</p></div>
      <div class="own-media-step"><span class="own-media-num">04</span><h3>AI検索への最適化</h3><p>構造化・一次情報・専門性の示し方まで、LLMOを見据えて改善</p></div>
    </div>
    <div class="own-media-links">
      <a class="own-media-link" href="https://www.datasmart.co.jp/smartphone-howto/" target="_blank" rel="noopener"><span class="own-media-tag">BtoC</span><strong>スマホお助けガイド</strong><span class="own-media-url">datasmart.co.jp/smartphone-howto/</span></a>
      <a class="own-media-link" href="https://www.datasmart.co.jp/incident/" target="_blank" rel="noopener"><span class="own-media-tag">BtoB</span><strong>情報漏えい・社内不正 初動ハンドブック</strong><span class="own-media-url">datasmart.co.jp/incident/</span></a>
    </div>
  </div>
</section>"""

CHALLENGES = """<section class="challenges-ed" id="challenges">
  <div class="ed-inner">
    <div class="ed-head">
      <div class="section-label">CHALLENGES</div>
      <h2 class="section-title">こんな課題は<br>ありませんか？</h2>
      <p class="section-text">マーケティング施策の断片的な運用では、成果は最大化できません。</p>
    </div>
    <ol class="ed-list">
      <li><span class="ed-num">01</span><div><h3>広告費をかけているが、成果が見えない</h3><p>運用型広告のROIが不透明で、投資判断ができない。</p></div></li>
      <li><span class="ed-num">02</span><div><h3>SEO対策が追いつかない</h3><p>LLMO時代の検索最適化に、既存の手法では対応しきれない。</p></div></li>
      <li><span class="ed-num">03</span><div><h3>生成AIを活用したいが、何から始めるべきか</h3><p>導入は検討中だが、自社に合った活用法がわからない。</p></div></li>
    </ol>
  </div>
</section>"""

METHOD = """<section class="method" id="method">
  <div class="method-inner">
    <div class="method-text">
      <div class="section-label">BRAIDEA METHOD</div>
      <h2 class="section-title"><span class="nb">施策を増やすのではなく、</span><br><span class="nb">成果が生まれる</span><span class="nb">構造をつくる。</span></h2>
      <p class="section-text">ブランド、広告、SEO・AI検索、サイト改善、AI活用、営業。ばらばらに動きがちな施策を、事業のゴールから逆算して一本に編み上げます。戦略を描いて終わりではなく、実行に入り込み、最後は貴社のチームが自走できる状態まで伴走します。</p>
    </div>
    <div class="method-diagram" aria-label="戦略設計、実行支援、内製化支援の3段階">
      <svg class="method-lines" viewBox="0 0 600 360" aria-hidden="true">
        <path d="M0 40 C150 40 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".35"/>
        <path d="M0 110 C150 110 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".5"/>
        <path d="M0 180 C150 180 150 180 300 180 S450 180 600 180" stroke="#F97316" stroke-width="2"/>
        <path d="M0 250 C150 250 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".5"/>
        <path d="M0 320 C150 320 150 180 300 180 S450 180 600 180" stroke="#345B8C" stroke-opacity=".35"/>
      </svg>
      <ol class="method-steps">
        <li><span class="method-num">01</span><span class="method-en">STRATEGY</span><strong>戦略設計</strong><p>事業目標からKGI・KPIを逆算し、施策の優先順位を決める。</p></li>
        <li><span class="method-num">02</span><span class="method-en">EXECUTION</span><strong>実行支援</strong><p>広告・SEO/LLMO・サイト改善・AI導入をワンチームで回す。</p></li>
        <li><span class="method-num">03</span><span class="method-en">ENABLEMENT</span><strong>内製化支援</strong><p>仕組みとノウハウを残し、自走できる組織をつくる。</p></li>
      </ol>
    </div>
  </div>
</section>"""

def top_hero():
    return f'''<section class="hero" id="hero">
  <div class="hero-media">
    <div class="hero-poster"></div>
    <!-- 背景動画: assets/video/hero.mp4 と hero-poster.jpg を置くと自動で再生（スマホ・モーション軽減設定では静止画） -->
    <video class="hero-video" muted loop playsinline preload="none" poster="" data-src="assets/video/hero.mp4"></video>
  </div>
  <div class="hero-overlay"></div>
  <div class="hero-grid"></div>
  {BRAID}
  <div class="hero-wordmark" aria-hidden="true">BR<span class="ai">AI</span>DEA</div>
  <div class="hero-content">
    <p class="hero-eyebrow">INTEGRATED MARKETING PARTNER</p>
    <h1><span class="nb">AI時代に、</span><br><span class="nb">選ばれ続ける</span><span class="nb">企業をつくる。</span></h1>
    <p class="hero-lead">戦略から実行、そして内製化まで。<br>ブランド・マーケティング・営業を横断し、企業が自ら成長できる仕組みをつくります。</p>
    <div class="hero-buttons">
      <a href="contact.html" class="btn-primary">マーケティングの課題を相談する</a>
      <a href="download.html" class="btn-secondary">資料ダウンロード</a>
    </div>
    <p class="hero-note">具体的な施策が決まっていない段階でも、お気軽にご相談ください。</p>
  </div>
  <div class="hero-scroll" aria-hidden="true">SCROLL</div>
  <button class="hero-video-toggle" type="button" aria-label="背景動画を停止">❚❚</button>
</section>'''

base_css = recolor(open(os.path.join(SRC,'style.css')).read())
os.makedirs(os.path.join(OUT,'assets/css'), exist_ok=True)
open(os.path.join(OUT,'assets/css/base.css'),'w').write('/* ワイヤーフレーム由来のレイアウト（配色は新デザインに置換済み） */\n'+base_css)

for page in PAGES:
    is_case = page=='cases' or page in CASE_BY_KEY
    src_page = 'service-01-marketing' if page in BY_KEY or is_case else page   # サービスページは共通の枠を使い、本文は content/service_pages.py から生成
    raw = open(os.path.join(SRC, src_page+'.html'), encoding='utf-8').read()
    # 壊れたコメント(実績数値)の残骸を除去: <!-- 実績...--> の直後に残る number-item 群を numbers-bar ごと消す
    raw = re.sub(r'<!-- NUMBERS BAR -->.*?(?=<!-- CHALLENGES|<section)', '', raw, flags=re.S)
    soup = BeautifulSoup(raw, 'html.parser')
    for c in soup.find_all(string=lambda t: isinstance(t, Comment)): c.extract()
    for el in soup.select('.wf-note, .wireframe-note, .numbers-bar, .numbers, .results-bar, .number-item'):
        el.decompose()
    # title / head
    t = soup.title.string if soup.title else 'BRAIDEA'
    t = re.sub(r'\s*ワイヤーフレーム\s*','',t).strip()
    m = re.match(r'BRAIDEA - (.*)', t)
    if m: t = f'{m.group(1)} | BRAIDEA'
    if page=='index': t='BRAIDEA（ブレイディア）| AI時代に、選ばれ続ける企業をつくる。'
    if page in BY_KEY: t=f"{BY_KEY[page]['title']} | BRAIDEA"
    if page=='cases': t=f"{CASES_INDEX['title']} | BRAIDEA"
    if page in CASE_BY_KEY: t=f"{CASE_BY_KEY[page]['title']} | BRAIDEA"
    page_css = '\n'.join(recolor(s.get_text()) for s in soup.head.find_all('style'))
    if page=='index':
        page_css = re.sub(r'\.hero[^{]*\{[^}]*\}', '', page_css)  # 新ヒーローに置換
    lead = soup.select_one('.page-hero .lead, .page-hero p.sub, .hero-content p')
    desc = (BY_KEY[page]['lead'][:120] if page in BY_KEY else CASE_BY_KEY[page]['lead'][:120] if page in CASE_BY_KEY else CASES_INDEX['lead'] if page=='cases' else None) or DESC.get(page) or (re.sub(r'\s+','',lead.get_text())[:120] if lead else 'BRAIDEAの伴走型マーケティング支援。')
    head = f'''<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{t}</title>
<meta name="description" content="{desc}">
{'<meta name="robots" content="noindex">' if page in NOINDEX else ''}
<meta property="og:title" content="{t}">
<meta property="og:description" content="{desc}">
<meta property="og:type" content="{'website' if page=='index' else 'article'}">
<meta name="theme-color" content="#151E32">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Noto+Sans+JP:wght@400;500;700&display=swap">
<link rel="stylesheet" href="assets/css/base.css">
<style>
{page_css}
</style>
<link rel="stylesheet" href="assets/css/theme.css">
</head>'''
    body = soup.body
    # header/footer
    for h in body.find_all('header', recursive=True): h.replace_with(BeautifulSoup(header(page),'html.parser'))
    for f in body.find_all('footer'): f.replace_with(BeautifulSoup(footer(),'html.parser'))
    if page=='index':
        hero = body.select_one('section.hero')
        hero.replace_with(BeautifulSoup(top_hero(),'html.parser'))
        probs = body.select_one('section.problems')
        if probs:
            probs.replace_with(BeautifulSoup(CHALLENGES + METHOD,'html.parser'))
        body['class'] = (body.get('class') or []) + ['is-top']
    if page in BY_KEY or page=='services' or is_case:
        hdr = body.find('header'); ftr = body.find('footer')
        for el in list(hdr.find_next_siblings()):
            if el is ftr: break
            el.extract()
        if page in BY_KEY: new = render_service(BY_KEY[page], static_link, OWN_MEDIA)
        elif page in CASE_BY_KEY: new = render_case(CASE_BY_KEY[page], static_link)
        elif page=='cases': new = render_cases_index(static_link)
        else: new = render_index(static_link)
        hdr.insert_after(BeautifulSoup(new,'html.parser'))
    # 絵文字アイコンを線アイコンへ
    for el in body.select('[class*="icon"]'):
        cls = ' '.join(el.get('class', []))
        txt = el.get_text(strip=True)
        if 'channel-icon' in cls:
            ab = next((v for k,v in CHANNEL.items() if txt.startswith(k)), txt[:2])
            el.clear(); el.append(BeautifulSoup(f'<span class="channel-abbr">{ab}</span>','html.parser')); continue
        name = for_emoji(txt) if txt else None
        if name:
            el.clear(); el['class'] = el.get('class', []) + ['has-svg']
            el.append(BeautifulSoup(f'<span class="icon-mark">{svg(name)}</span>','html.parser'))
    # 残りの装飾絵文字（見出し・タグ内）を除去
    EMO = re.compile('[\U0001F300-\U0001FAFF☀-➿️‍]')
    for s in body.find_all(string=True):
        if EMO.search(s) and s.parent.name not in ('script','style'):
            s.replace_with(EMO.sub('', s))
    # ブランド方針: データ復旧・修理などの自社事業は別ブランド扱いのため、事例から外す
    for card in body.select('.case-card, .related-card'):
        if '自社事業' in card.get_text(): card.decompose()
    for s_ in body.find_all(string=re.compile('自社事業での実績も含め、')):
        s_.replace_with(s_.replace('自社事業での実績も含め、',''))
    # オウンドメディア構築の訴求（自社運営メディアを実例として見せる）
    if page=='service-05-content' and page not in BY_KEY:
        wd = next((sec for sec in body.find_all('section') if 'WHAT WE DO' in sec.get_text()), None)
        if wd: wd.insert_after(BeautifulSoup(OWN_MEDIA,'html.parser'))
    if page=='index':
        for card in body.select('.service-card'):
            if 'LLMO' in card.get_text():
                tags = card.select_one('.service-tags')
                if tags:
                    for sp in tags.find_all('span'):
                        if sp.get_text()=='コンテンツマーケ': sp.string='オウンドメディア構築'
    if page=='download':
        # 資料は未作成のため、公開時は「準備中」表示にする（2026-12-11）
        hero = body.select_one('.page-hero p')
        if hero:
            hero.clear(); hero.append(BeautifulSoup('マーケティング担当者・事業責任者に向けた実践資料を準備しています。<br/>公開まで、ご相談はお問い合わせフォームから承ります。','html.parser'))
        wp = body.select_one('section.wp-section')
        if wp:
            wp.replace_with(BeautifulSoup('<section class="section"><div class="section-inner" style="max-width:720px;text-align:center"><div class="section-label">COMING SOON</div><h2 class="section-title">資料は準備中です</h2><p>SEO・AI検索対策、運用型広告、ブランディングなどのテーマで、実務にすぐ使える資料を順次公開します。資料の公開前でも、課題に合わせたご説明が可能です。</p></div></section>','html.parser'))
        for a in body.select('.bottom-cta a.btn-dark'):
            a['href']='contact.html'
        for h in body.select('.bottom-cta h2'):
            h.string='資料の公開前でも、ご相談いただけます'
    if page=='company':
        for tr in body.select('tr'):
            th = tr.select_one('th')
            if not th: continue
            if th.get_text(strip=True)=='主要取引先': tr.decompose()
            elif th.get_text(strip=True)=='事業内容':
                td = tr.select_one('td'); td.clear()
                td.append(BeautifulSoup('・ブランディング、マーケティング戦略の伴走支援<br/>・SEO・AI検索対策、コンテンツ・オウンドメディア<br/>・Webサイト・LP改善、運用型広告、SNS、メール・MA<br/>・営業支援、マーケティング組織の内製化支援','html.parser'))
        ph = body.select_one('.ceo-photo')
        if ph:
            inner = ph.parent; ph.decompose()
            inner['style'] = 'grid-template-columns:1fr;max-width:760px'
        mp = body.select_one('.map-placeholder')
        if mp:
            mp.replace_with(BeautifulSoup('<div class="map-embed" style="border-radius:12px;overflow:hidden;min-height:320px"><iframe title="株式会社ブレイディアの地図" src="https://www.google.com/maps?q=%E6%9D%B1%E4%BA%AC%E9%83%BD%E4%B8%AD%E5%A4%AE%E5%8C%BA%E6%97%A5%E6%9C%AC%E6%A9%8B%E5%B0%8F%E8%88%9F%E7%94%BA8-6&amp;output=embed" width="100%" height="360" style="border:0;display:block" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>','html.parser'))
        for item in body.select('.map-info-item'):
            h4 = item.select_one('h4')
            if h4 and h4.get_text(strip=True)=='最寄り駅': item.decompose()
        for a in body.select('a.btn-map'): a['href']='contact.html'
    if page=='contact':
        ul = body.select_one('ul.service-links')
        if ul:
            ul.clear()
            for k in ['service-10-branding','service-01-marketing','service-03-seo','service-05-content','service-09-sales']:
                ul.append(BeautifulSoup(f'<li><a href="{k}.html">{SHORT[k]} <span>→</span></a></li>','html.parser'))
            ul.append(BeautifulSoup('<li><a href="services.html">サービス一覧 <span>→</span></a></li>','html.parser'))
        grp = body.select_one('.checkbox-item')
        if grp:
            grp = grp.parent
            opts = ['ブランディング','マーケティング伴走支援','組織づくり・内製化','SEO・AI検索対策','コンテンツ・オウンドメディア','Webサイト・LP改善','運用型広告','SNS運用','メール・MA／CRM','営業支援','その他・まだ決まっていない']
            grp.clear()
            for o in opts:
                grp.append(BeautifulSoup(f'<label class="checkbox-item"><input type="checkbox"/> {o}</label>','html.parser'))
    # inline style の色も置換
    for el in body.select('[style]'): el['style'] = recolor(el['style'])
    # 内部リンクの # を補正
    for a in body.find_all('a', href=True):
        if a['href'] in ('#contact','#cta') and not body.select_one(a['href']): a['href']='contact.html'
        if a['href']=='#' and 'プライバシー' in a.get_text(): a['href']='privacy.html'
        if a['href']=='#' and ('問い合わせ' in a.get_text() or '相談' in a.get_text()): a['href']='contact.html'
        if a['href']=='#' and '資料' in a.get_text(): a['href']='download.html'
    body.append(BeautifulSoup('<script src="assets/js/main.js" defer></script>','html.parser'))
    html = '<!DOCTYPE html>\n<html lang="ja">\n' + head + '\n' + str(body) + '\n</html>\n'
    open(os.path.join(OUT, page+'.html'),'w',encoding='utf-8').write(html)
    print('built', page)
