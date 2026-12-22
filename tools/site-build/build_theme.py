"""静的版(site/)から WordPress クラシックテーマを生成する。
usage: python3 build_theme.py site wp-theme/braidea-2026
"""
import re, os, sys, shutil
from bs4 import BeautifulSoup
SITE, OUT = sys.argv[1], sys.argv[2]

# 静的ファイル名 -> (WPスラッグ, 親スラッグ)
PAGES = {
 'index': ('', None),
 'services': ('services', None),
 'service-01-marketing': ('marketing', 'services'),
 'service-02-digital': ('digital', 'services'),
 'service-03-seo': ('seo', 'services'),
 'service-04-lpo': ('lpo', 'services'),
 'service-05-content': ('content-marketing', 'services'),
 'service-06-sns': ('sns', 'services'),
 'service-07-email': ('email-marketing', 'services'),
 'service-08-inhouse': ('inhouse', 'services'),
 'service-09-sales': ('sales', 'services'),
 'service-10-branding': ('branding', 'services'),
 'cases': ('cases', None),
 'case-smartphone-howto': ('smartphone-howto', 'cases'),
 'case-incident-handbook': ('incident-handbook', 'cases'),
 'download': ('download', None),
 'company': ('company', None),
 'contact': ('contact', None),
}
def path_of(page):
    slug, parent = PAGES[page]
    if page=='index': return '/'
    return f'/{parent}/{slug}/' if parent else f'/{slug}/'

def php_url(href):
    m = re.match(r'^([\w-]+)\.html(#[\w-]+)?$', href)
    if m and m.group(1) in PAGES:
        return "<?php echo esc_url( home_url( '%s' ) ); ?>%s" % (path_of(m.group(1)), m.group(2) or '')
    m = re.match(r'^privacy\.html$', href)
    if m: return "<?php echo esc_url( home_url( '/information-security-policy/' ) ); ?>"
    if href.startswith('assets/'):
        return "<?php echo esc_url( get_theme_file_uri( '%s' ) ); ?>" % href
    return href

def convert(html):
    # href/src/data-src を PHP に
    def rep(m):
        attr, q, val = m.group(1), m.group(2), m.group(3)
        return f'{attr}={q}{php_url(val)}{q}'
    return re.sub(r'\b(href|src|data-src)=(["\'])([^"\']*)\2', rep, html)

if os.path.exists(OUT): shutil.rmtree(OUT)
os.makedirs(OUT+'/assets/css/pages'); os.makedirs(OUT+'/assets/js')
shutil.copy(SITE+'/assets/css/base.css', OUT+'/assets/css/base.css')
shutil.copy(SITE+'/assets/css/theme.css', OUT+'/assets/css/theme.css')
shutil.copy(SITE+'/assets/js/main.js', OUT+'/assets/js/main.js')
shutil.copytree(SITE+'/assets/favicon', OUT+'/assets/favicon')
shutil.copytree(SITE+'/assets/img', OUT+'/assets/img')
os.makedirs(OUT+'/assets/video', exist_ok=True)
open(OUT+'/assets/video/README.txt','w').write('hero.mp4 (と任意で hero-poster.jpg) をここに置くと、トップの背景動画として再生されます。\n')

def wp_path(href):
    m = re.match(r'^([\w-]+)\.html(#[\w-]+)?$', href)
    if m and m.group(1) in PAGES: return path_of(m.group(1)) + (m.group(2) or '')
    if href == 'privacy.html': return '/information-security-policy/'
    return href
def convert_wp(html):
    return re.sub(r'\b(href)=(["\'])([^"\']*)\2', lambda m: f'{m.group(1)}={m.group(2)}{wp_path(m.group(3))}{m.group(2)}', html)
EXPORT = os.path.join(os.path.dirname(os.path.abspath(OUT)), '..', 'dist', 'wp-page-content')
os.makedirs(EXPORT, exist_ok=True)

header_html = footer_html = None
templates = {}
for page in PAGES:
    soup = BeautifulSoup(open(f'{SITE}/{page}.html', encoding='utf-8').read(), 'html.parser')
    css = '\n'.join(s.get_text() for s in soup.head.find_all('style'))
    open(f'{OUT}/assets/css/pages/{page}.css','w').write(css)
    body = soup.body
    for s in body.find_all('script'): s.decompose()
    h = body.find('header'); f = body.find('footer')
    if page == 'services':  # 共通部品は任意の1ページから取る
        header_html, footer_html = str(h), str(f)
    h.decompose(); f.decompose()
    templates[page] = convert(body.decode_contents())
    if page.startswith('service-'):
        # WordPress 固定ページ本文用（編集はテキストタブで）。本文が入っていればテンプレートはそちらを表示する
        open(os.path.join(EXPORT, PAGES[page][0] + '.html'), 'w', encoding='utf-8').write(convert_wp(body.decode_contents()).strip() + '\n')
        templates[page] = "<?php if ( braidea_use_page_body() ) : while ( have_posts() ) : the_post(); the_content(); endwhile; else : ?>\n" + templates[page] + "\n<?php endif; ?>"


# --- header.php / footer.php ---
hdr = convert(header_html)
# 現在ページのハイライトは WP 側で付ける
hdr = hdr.replace(' aria-current="page"', '')
# 「導入事例」は、固定ページ cases が公開されている間だけメニューに出す（非公開に戻せば自動で消える）
CASES_NAV = "<?php if ( function_exists( 'braidea_cases_public' ) && braidea_cases_public() ) : ?><a href=\"<?php echo esc_url( home_url( '/cases/' ) ); ?>\">導入事例</a><?php endif; ?>"
anchor = '">サービス</a>'
assert hdr.count(anchor) == 1
hdr = hdr.replace(anchor, anchor + CASES_NAV)
open(OUT+'/header.php','w').write('''<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
''' + hdr + '\n')
open(OUT+'/footer.php','w').write(convert(footer_html).replace('© 2026', '© <?php echo esc_html( date_i18n( \'Y\' ) ); ?>') + '\n<?php wp_footer(); ?>\n</body>\n</html>\n')

# --- page templates ---
for page, content in templates.items():
    slug, parent = PAGES[page]
    fname = 'front-page.php' if page=='index' else f'page-{slug}.php'
    extra = ''
    if page == 'contact':
        # MW WP Form（フォーム識別子は functions.php の BRAIDEA_FORM_KEY）を表示。プラグインが無ければ静的フォーム
        content = re.sub(r'(<form id="contactForm".*?</form>)',
            lambda m: "<?php if ( shortcode_exists( 'mwform_formkey' ) ) : echo do_shortcode( '[mwform_formkey key=\"' . BRAIDEA_FORM_KEY . '\"]' ); else : ?>" + m.group(1) + "<?php endif; ?>",
            content, flags=re.S)
        # 確認・エラー・完了画面（MW WP Form の遷移先 /contact-confirm/ 等）
        for sub, label, h1, lead, heading in [
            ('confirm', 'CONFIRM', '入力内容のご確認', '入力内容をご確認のうえ、「送信する」を押してください。', '入力内容の確認'),
            ('error', 'CONTACT', '入力内容をご確認ください', '未入力または正しくない項目があります。赤字の項目を修正してください。', '無料相談を申し込む'),
            ('thanks', 'THANK YOU', '送信が完了しました', 'お問い合わせありがとうございました。<br/>通常2営業日以内に、担当者よりご連絡いたします。', '送信完了'),
        ]:
            c = re.sub(r'(<div class="page-hero">\s*<div class="label">)CONTACT(</div>\s*<h1>)お問い合わせ(</h1>\s*<p>).*?(</p>)',
                       lambda m: m.group(1)+label+m.group(2)+h1+m.group(3)+lead+m.group(4), content, count=1, flags=re.S)
            c = re.sub(r'<div class="form-heading">.*?</div>', f'<div class="form-heading">{heading}</div>', c, count=1, flags=re.S)
            c = re.sub(r'<div class="form-lead">.*?</div>', '', c, count=1, flags=re.S)
            if sub == 'thanks':
                c = c.replace("<?php endif; ?>", "<?php endif; ?><p class=\"thanks-back\"><a class=\"btn-secondary\" href=\"<?php echo esc_url( home_url( '/' ) ); ?>\">トップページへ戻る</a></p>", 1)
            open(f'{OUT}/page-contact-{sub}.php','w').write(
                f"<?php\n/**\n * contact-{sub}（page-contact.php と同じ構成）\n */\nget_header();\n?>\n{c}\n<?php get_footer();\n")
    open(f'{OUT}/{fname}','w').write(
        f"<?php\n/**\n * {page}（静的版 site/{page}.html から生成）\n */\nget_header();\n?>\n{content}\n<?php get_footer();\n")

# --- functions.php ---
page_map = ',\n'.join(f"\t\t'{('front' if p=='index' else PAGES[p][0])}' => '{p}'" for p in PAGES)
page_map += ",\n\t\t'contact-confirm' => 'contact',\n\t\t'contact-error' => 'contact',\n\t\t'contact-thanks' => 'contact'"
open(OUT+'/functions.php','w').write(f"""<?php
/**
 * BRAIDEA 2026 theme
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BRAIDEA_VER', '1.0.9' );\n/** お問い合わせ用 MW WP Form のフォーム識別子（2026リニューアル用フォーム） */\nif ( ! defined( 'BRAIDEA_FORM_KEY' ) ) define( 'BRAIDEA_FORM_KEY', '202' );

add_action( 'after_setup_theme', function () {{
\tadd_theme_support( 'title-tag' );
\tadd_theme_support( 'post-thumbnails' );
\tadd_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}} );

/** 現在ページに対応する静的版ページ名 */
function braidea_page_key() {{
\tif ( is_front_page() ) return 'index';
\t$map = array(
{page_map}
\t);
\tif ( is_page() ) {{
\t\t$slug = get_post_field( 'post_name', get_queried_object_id() );
\t\tif ( isset( $map[ $slug ] ) ) return $map[ $slug ];
\t}}
\treturn '';
}}

/** 導入事例の一覧（固定ページ cases）が公開されているか */
function braidea_cases_public() {{
\t$page = get_page_by_path( 'cases' );
\treturn $page && 'publish' === get_post_status( $page );
}}

/** サービスページ: 固定ページ本文が入っていれば、テンプレートの静的本文の代わりに表示する */
function braidea_use_page_body() {{
	if ( ! is_page() ) return false;
	if ( strpos( braidea_page_key(), 'service-' ) !== 0 ) return false;
	return trim( (string) get_post_field( 'post_content', get_queried_object_id() ) ) !== '';
}}
add_action( 'wp', function () {{
	if ( braidea_use_page_body() ) {{
		remove_filter( 'the_content', 'wpautop' );
		remove_filter( 'the_content', 'wptexturize' );
	}}
}} );

add_action( 'wp_enqueue_scripts', function () {{
\t$uri = get_template_directory_uri();
\twp_enqueue_style( 'braidea-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Noto+Sans+JP:wght@400;500;700&display=swap', array(), null );
\twp_enqueue_style( 'braidea-base', $uri . '/assets/css/base.css', array(), BRAIDEA_VER );
\t$deps = array( 'braidea-base' );
\t$key = braidea_page_key();
\tif ( $key && file_exists( get_template_directory() . '/assets/css/pages/' . $key . '.css' ) ) {{
\t\twp_enqueue_style( 'braidea-page', $uri . '/assets/css/pages/' . $key . '.css', $deps, BRAIDEA_VER );
\t\t$deps[] = 'braidea-page';
\t}}
\twp_enqueue_style( 'braidea-theme', $uri . '/assets/css/theme.css', $deps, BRAIDEA_VER );
\twp_enqueue_style( 'braidea-style', get_stylesheet_uri(), array( 'braidea-theme' ), BRAIDEA_VER );
\twp_enqueue_script( 'braidea-main', $uri . '/assets/js/main.js', array(), BRAIDEA_VER, true );
}} );

add_action( 'wp_head', function () {{
\techo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\\n";
\techo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\\n";
\techo '<meta name="theme-color" content="#151E32">' . "\\n";
\t// ファビコン（管理画面でサイトアイコンが設定されていればそちらを優先）
\tif ( ! has_site_icon() ) {{
\t\t$fav = get_theme_file_uri( 'assets/favicon' );
\t\techo '<link rel="icon" href="' . esc_url( $fav . '/favicon.ico' ) . '" sizes="48x48">' . "\\n";
\t\techo '<link rel="icon" href="' . esc_url( $fav . '/favicon.svg' ) . '" type="image/svg+xml">' . "\\n";
\t\techo '<link rel="apple-touch-icon" href="' . esc_url( $fav . '/apple-touch-icon.png' ) . '">' . "\\n";
\t}}
\t// 旧ひな型のページは検索除外
\tif ( is_page( 'case-detail' ) ) echo '<meta name="robots" content="noindex">' . "\\n";
}}, 1 );

/** /favicon.ico への直接アクセスも WordPress の既定アイコンではなくブランドのアイコンを返す */
add_action( 'do_favicon', function () {{
\tif ( has_site_icon() ) return;
\twp_safe_redirect( get_theme_file_uri( 'assets/favicon/favicon.ico' ), 301 );
\texit;
}}, 1 );

add_filter( 'body_class', function ( $classes ) {{
\tif ( is_front_page() ) $classes[] = 'is-top';
\treturn $classes;
}} );

/** wp_body_open は WP 5.2 以降。5.1 でも動くように補う */
if ( ! function_exists( 'wp_body_open' ) ) {{
\tfunction wp_body_open() {{ do_action( 'wp_body_open' ); }}
}}
""")

# --- style.css / fallback templates ---
open(OUT+'/style.css','w').write("""/*
Theme Name: BRAIDEA 2026
Theme URI: https://www.braidea.com/
Author: BRAIDEA
Description: BRAIDEA コーポレートサイト リニューアル用テーマ（静的版から生成）。
Version: 1.0.0
Requires at least: 5.1
Requires PHP: 7.0
Text Domain: braidea
*/
/* 実際のスタイルは assets/css/ 以下。ここは WP 用の補足のみ */
.wp-content { max-width: 800px; margin: 0 auto; padding: 80px 24px; }
.wp-content img { height: auto; }
.wp-content h2 { margin: 2em 0 .8em; font-size: 26px; }
.wp-content h3 { margin: 1.6em 0 .6em; font-size: 20px; }
.wp-content p { margin-bottom: 1.4em; }
.post-list { list-style: none; max-width: 800px; margin: 0 auto; padding: 80px 24px; }
.post-list li { border-bottom: 1px solid var(--line); padding: 20px 0; }
.post-list time { font-family: var(--font-en); color: var(--muted); font-size: 13px; margin-right: 16px; }
.post-list a { color: var(--navy); text-decoration: none; font-weight: 700; }
""")
generic_hero = """<div class="page-hero">
  <div class="label"><?php echo esc_html( %s ); ?></div>
  <h1><?php %s ?></h1>
</div>"""
open(OUT+'/page.php','w').write("<?php get_header(); while ( have_posts() ) : the_post(); ?>\n" + generic_hero % ("'PAGE'", 'the_title();') + "\n<div class=\"wp-content\"><?php the_content(); ?></div>\n<?php endwhile; get_footer();\n")
open(OUT+'/single.php','w').write("<?php get_header(); while ( have_posts() ) : the_post(); ?>\n" + generic_hero % ("get_the_date( 'Y.m.d' )", 'the_title();') + "\n<article class=\"wp-content\"><?php the_content(); ?></article>\n<?php endwhile; get_footer();\n")
open(OUT+'/index.php','w').write("<?php get_header(); ?>\n" + generic_hero % ("'NEWS'", "echo is_home() ? 'お知らせ' : wp_kses_post( get_the_archive_title() );") + """
<ul class="post-list">
<?php while ( have_posts() ) : the_post(); ?>
  <li><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
<?php endwhile; ?>
</ul>
<div class="wp-content"><?php the_posts_pagination(); ?></div>
<?php get_footer();
""")
open(OUT+'/404.php','w').write("<?php get_header(); ?>\n" + generic_hero % ("'404 NOT FOUND'", "echo 'ページが見つかりません';") + """
<div class="wp-content"><p>お探しのページは移動または削除された可能性があります。</p><p><a class="btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップへ戻る</a></p></div>
<?php get_footer();
""")
print('theme written:', OUT, len(templates), 'page templates')
