"""content/case_studies.py の本文データから、導入事例の一覧と詳細の本文HTMLを生成する。"""
import os, sys, html as H
sys.path.insert(0, os.path.join(os.path.dirname(__file__), '..', '..', 'content'))
from case_studies import INDEX, CASES
from service_render import SHORT

CASE_BY_KEY = {c['key']: c for c in CASES}
KIND = {'own': '自社事例', 'client': 'お客様事例'}

def e(s): return H.escape(s, quote=False)
def a(s): return H.escape(s, quote=True)

def tags(c):
    return (f'<div class="cs-tags"><span class="cs-kind cs-kind-{c["kind"]}">{KIND[c["kind"]]}</span>'
            + ''.join(f'<span>{e(t)}</span>' for t in c['tags']) + '</div>')

def card(c, link):
    return (f'<a class="cs-card" href="{link(c["key"])}"><img src="{c["image"]}" alt="{a(c["image_alt"])}" width="1488" height="562" loading="lazy">'
            f'<div class="cs-card-body">{tags(c)}<h2>{e(c["title"])}</h2><p>{e(c["summary"])}</p>'
            '<span class="cs-more">事例を読む →</span></div></a>')

def cta(link, heading, back=None):
    second = (f'<a class="btn-ghost" href="{link("cases")}">事例一覧に戻る</a>' if back
              else f'<a class="btn-ghost" href="{link("services")}">サービス一覧を見る</a>')
    return f'''<div class="cta-block" id="cta">
<h2>{heading}</h2>
<p>施策が決まっていない段階でも構いません。現状の整理からお手伝いします。</p>
<div class="cta-buttons">
<a class="btn-white" href="{link('contact')}">無料相談を申し込む</a>
{second}
</div>
</div>'''

def render_cases_index(link):
    ordered = [c for c in CASES if c['kind'] == 'client'] + [c for c in CASES if c['kind'] != 'client']
    return f'''<div class="page-hero cs-hero">
<div class="label">CASE STUDIES</div>
<h1>{e(INDEX['title'])}</h1>
<p class="lead">{e(INDEX['lead'])}</p>
</div>
<section class="section"><div class="section-inner"><div class="cs-grid">
{''.join(card(c, link) for c in ordered)}
</div></div></section>
{cta(link, 'まずは無料でご相談ください')}'''

def render_case(c, link):
    facts = ''.join(f'<div><dt>{e(k)}</dt><dd>{e(v)}</dd></div>' for k, v in c['facts'])
    design = ''.join(f'<li><span class="ed-num">{i:02d}</span><div><h3>{e(h)}</h3><p>{e(t)}</p></div></li>' for i, (h, t) in enumerate(c['design'], 1))
    built = ''.join(f'<li>{e(t)}</li>' for t in c['built'])
    others = [o for o in CASES if o['key'] != c['key']][:2]
    media = (f'<p class="cs-visit"><a class="btn-outline" href="{a(c["media_url"])}" target="_blank" rel="noopener">{e(c["media_name"])}を見る</a></p>'
             if c.get('media_url') else '')
    return f'''<div class="page-hero cs-hero">
<p class="breadcrumb"><a href="{link('top')}">TOP</a> &gt; <a href="{link('cases')}">導入事例</a> &gt; {e(c.get('media_name') or c['title'])}</p>
{tags(c)}
<h1>{e(c['title'])}</h1>
<p class="lead">{e(c['lead'])}</p>
</div>
<section class="section cs-overview"><div class="section-inner">
<img class="cs-visual" src="{c['image']}" alt="{a(c['image_alt'])}" width="1488" height="562">
<dl class="cs-facts">{facts}</dl>
{media}
</div></section>
<section class="section section-alt"><div class="section-inner cs-narrow">
<div class="section-label">CHALLENGE</div>
<h2 class="section-title">{e(c['challenge_title'])}</h2>
{''.join(f'<p class="section-text">{e(t)}</p>' for t in c['challenge'])}
</div></section>
<section class="section"><div class="section-inner cs-narrow">
<div class="section-label">DESIGN</div>
<h2 class="section-title">設計の考え方</h2>
<ol class="ed-list">{design}</ol>
</div></section>
<section class="section section-alt"><div class="section-inner cs-two">
<div><div class="section-label">DELIVERABLES</div><h2 class="section-title">つくったもの</h2><ul class="cs-built">{built}</ul></div>
<div><div class="section-label">FIT</div><h2 class="section-title">この考え方が合う会社</h2><p class="section-text">{e(c['fit'])}</p>
<a class="service-link" href="{link(c['service'])}">関連サービス: {e(SHORT[c['service']])} →</a></div>
</div></section>
<section class="section"><div class="section-inner">
<div class="section-label">OTHER CASES</div>
<h2 class="section-title">ほかの事例</h2>
<div class="cs-grid">{''.join(card(o, link) for o in others)}</div>
</div></section>
{cta(link, '同じような課題があれば、ご相談ください', back=True)}'''
