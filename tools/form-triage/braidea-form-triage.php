<?php
/**
 * Plugin Name: Braidea Form Triage
 * Description: お問い合わせフォーム（MW WP Form 202）に「ご用件」の選択欄と案内文を加え、営業・提携の連絡の通知メールに印を付けます。受信を止めたり削除したりはしません。
 *
 * 設置場所: wp-content/mu-plugins/ （削除すれば元に戻ります。フォームの設定は変更しません）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BRAIDEA_TRIAGE_FORM    = 'mw-wp-form-202';
const BRAIDEA_TRIAGE_FIELD   = 'ご用件';
const BRAIDEA_TRIAGE_CONSULT = 'ご相談・お見積り';
const BRAIDEA_TRIAGE_SALES   = '営業・提携のご案内';
const BRAIDEA_TRIAGE_META    = 'braidea_input_seconds';

/** この点数以上で「営業の可能性」と判定する。下げると営業を多く拾えるが、相談の誤判定も増える。 */
const BRAIDEA_TRIAGE_THRESHOLD = 5;

/** 点数の付け方。[理由, 点数, 正規表現]。マイナスは相談らしい表現で、誤判定を防ぐために点数を下げる。 */
function braidea_triage_rules() {
	return array(
		array( '日程調整リンク', 3, '/timerex\.net|calendly\.com|eeasy\.jp|spirinc\.com|jicoo\.com|youcanbook\.me|meetings\.hubspot\.com|calendar\.app\.google/i' ),
		array( '案内停止の文言', 3, '/配信停止|配信を?希望(され|し)ない|今後.{0,12}(案内|連絡).{0,6}不要/u' ),
		array( '「突然のご連絡」', 1, '/突然の(ご連絡|お問い?合わ?せ|メール|お願い)/u' ),
		array( '代理店・提携・掲載・M&Aなどの打診', 2, '/代理店として|成果(単価|報酬)|アフィリエイト|M&A|(業務|資本)提携|協業|掲載企業|ご?掲載いただ|パートナー(様|企業|として)|営業代行(サービス|を?ご)|テレアポ/iu' ),
		array( '興味の有無をたずねる文言', 2, '/(興味|関心).{0,12}(ましたら|いただけ|頂け|あれば)/u' ),
		array( '商談のお願い', 1, '/(打ち?合わ?せ|MTG|ミーティング|面談|商談|説明の機会|お時間).{0,20}(いただ|頂|お願い|ください|下さい)/iu' ),
		array( '料金・実績の売り込み', 1, '/月額|初期費用|無料で|費用は一切|導入実績|実績(が|も)?(多|豊富)|費用感/u' ),
		array( '自社サービスの紹介', 1, '/(弊社|当社|私ども).{0,80}(支援し|提供し|ご提案|強みと|得意と|専門と)/u' ),
		array( '「貴社・ご担当者様」宛ての定型文', 1, '/貴社|御社|ご担当者?様|(ホームページ|サイト|HP)を拝見/u' ),
		array( '相談・依頼の表現', -2, '/(相談|依頼|お願い|発注|見積(もり|り)?)(を|が)?.{0,4}(したい|したく|できますか|できますでしょうか|可能でしょうか)|見積(もり|り)?.{0,6}(お願い|いただけ|ください)|教えて(ほしい|いただ|ください)/u' ),
		array( '自社の困りごとの記述', -2, '/困って|悩んで|課題(を|に|と)(感じ|抱え|なって)|うまくいか|伸び悩|増えな|減って|(増やし|改善し|見直し|強化し|リニューアルし)たい|人手が足り/u' ),
	);
}

/** フォームの値を文字列にする（チェックボックスなどは配列で届く）。 */
function braidea_triage_value( $data, $key ) {
	$value = isset( $data[ $key ] ) ? $data[ $key ] : '';
	if ( is_array( $value ) ) {
		$value = isset( $value['data'] ) ? $value['data'] : $value;
		$value = is_array( $value ) ? implode( '、', array_filter( $value, 'is_scalar' ) ) : $value;
	}
	return trim( (string) $value );
}

/**
 * 本文から営業らしさを点数にする。
 *
 * @return array{score:int, reasons:string[], is_sales:bool}
 */
function braidea_triage_classify( $data ) {
	// 全角の英数字・記号と半角カナをそろえ、文中の改行や空白で表現が切れないようにする。
	$body = mb_convert_kana( braidea_triage_value( $data, 'ご連絡内容' ), 'asKV', 'UTF-8' );
	$body = (string) preg_replace( '/\s+/u', '', $body );

	$score   = 0;
	$reasons = array();
	foreach ( braidea_triage_rules() as $rule ) {
		if ( preg_match( $rule[2], $body ) ) {
			$score    += $rule[1];
			$reasons[] = $rule[0] . '(' . sprintf( '%+d', $rule[1] ) . ')';
		}
	}

	$topics = array_filter( explode( '、', braidea_triage_value( $data, 'ご相談内容' ) ) );
	if ( count( $topics ) >= 9 ) {
		$score    += 2;
		$reasons[] = 'ご相談内容をほぼ全部選択(+2)';
	}

	$budget = braidea_triage_value( $data, 'ご予算感' );
	if ( '' !== $budget && false === mb_strpos( $budget, '未定' ) ) {
		$score    -= 2;
		$reasons[] = '具体的な予算を選択(-2)';
	}

	return array(
		'score'    => $score,
		'reasons'  => $reasons,
		'is_sales' => $score >= BRAIDEA_TRIAGE_THRESHOLD,
	);
}

/** フォームの先頭に「ご用件」と案内文を加える（入力・エラー・確認画面で共通）。 */
add_filter(
	'mwform_post_content_' . BRAIDEA_TRIAGE_FORM,
	function ( $content ) {
		$field = '<div class="field-group"><label>' . BRAIDEA_TRIAGE_FIELD . ' <span class="req">必須</span></label>'
			. '<div class="radio-group">'
			. '[mwform_radio name="' . BRAIDEA_TRIAGE_FIELD . '" children="' . BRAIDEA_TRIAGE_CONSULT . ',' . BRAIDEA_TRIAGE_SALES . '" value="' . BRAIDEA_TRIAGE_CONSULT . '"]'
			. '</div>'
			. '<p class="triage-note">このフォームはご相談窓口のため、売り込みのご連絡はお断りしております。提携などのご案内は「' . BRAIDEA_TRIAGE_SALES . '」をお選びください。ご返信は、当社で必要と判断した場合に限ります。</p>'
			. '</div>'
			. '[mwform_hidden name="' . BRAIDEA_TRIAGE_META . '"]';
		return $field . $content;
	}
);

/** 案内文の見た目。フォーム本文に書くと { } が差し込み項目として消されるため、head に出す。 */
add_action(
	'wp_head',
	function () {
		if ( is_page( array( 'contact', 'contact-confirm', 'contact-error' ) ) ) {
			echo '<style>.triage-note{font-size:12px;line-height:1.8;color:#475569;margin:10px 0 0}.mw_wp_form_confirm .triage-note{display:none}</style>' . "\n";
		}
	}
);

/** 自動送信かどうかの参考に、入力開始から送信までの秒数を隠し項目に入れる。 */
add_action(
	'wp_footer',
	function () {
		if ( ! is_page( array( 'contact', 'contact-error' ) ) ) {
			return;
		}
		?>
<script>
(function () {
	var field = document.querySelector('.mw_wp_form_input input[name="<?php echo esc_js( BRAIDEA_TRIAGE_META ); ?>"]');
	if (!field || !field.form) return;
	var opened = Date.now();
	var before = parseInt(field.value, 10) || 0;
	field.form.addEventListener('submit', function () {
		field.value = before + Math.round((Date.now() - opened) / 1000);
	});
})();
</script>
		<?php
	}
);

/** 社内への通知メール: 件名の先頭に印を付け、判定の理由を本文の末尾に書く。 */
add_filter(
	'mwform_admin_mail_' . BRAIDEA_TRIAGE_FORM,
	function ( $mail, $data ) {
		$type   = braidea_triage_value( $data, BRAIDEA_TRIAGE_FIELD );
		$result = braidea_triage_classify( $data );
		$label  = '';
		if ( BRAIDEA_TRIAGE_SALES === $type ) {
			$label = '【営業・提携】';
		} elseif ( $result['is_sales'] ) {
			$label = '【営業の可能性】';
		}

		$seconds = braidea_triage_value( $data, BRAIDEA_TRIAGE_META );
		$lines   = array(
			'--- 自動判定（参考） ---',
			'ご用件：' . ( '' !== $type ? $type : '（選択なし）' ),
			'営業らしさ：' . $result['score'] . '点（' . BRAIDEA_TRIAGE_THRESHOLD . '点以上で「営業の可能性」）',
			'理由：' . ( $result['reasons'] ? implode( '、', $result['reasons'] ) : 'なし' ),
			'入力時間：' . ( ctype_digit( $seconds ) ? $seconds . '秒' : '記録なし（自動送信の可能性、またはJavaScriptが無効）' ),
		);

		$mail->subject = $label . $mail->subject;
		$mail->body   .= "\n\n" . implode( "\n", $lines );
		return $mail;
	},
	10,
	2
);

/** 自動返信: 本人が「営業・提携」を選んだ場合だけ、折り返しを約束する一文を差し替える。 */
add_filter(
	'mwform_auto_mail_' . BRAIDEA_TRIAGE_FORM,
	function ( $mail, $data ) {
		if ( BRAIDEA_TRIAGE_SALES === braidea_triage_value( $data, BRAIDEA_TRIAGE_FIELD ) ) {
			$mail->body = str_replace(
				'担当者より折り返しご連絡いたします。',
				'当社で必要と判断した場合に限り、担当者よりご連絡いたします。',
				$mail->body
			);
		}
		return $mail;
	},
	10,
	2
);
