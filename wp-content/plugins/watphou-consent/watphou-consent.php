<?php
/**
 * Plugin Name: Watphou Cookie Consent
 * Description: Cookie banner for European visitors (Google Consent Mode) and the Google Analytics line on the Privacy Policy. Deactivate to remove both.
 * Version: 1.0.1
 * Author: Watphou Travels
 */

defined( 'ABSPATH' ) || exit;

/** Same condition as the Analytics tag in watphou-core: live site with a valid ID. */
function watphou_consent_active(): bool {
	if ( function_exists( 'watphou_is_non_production' ) && watphou_is_non_production() ) {
		return false;
	}
	return (bool) preg_match( '/^G-[A-Z0-9]+$/i', trim( (string) get_option( 'watphou_ga4_id', '' ) ) );
}

/** French pages get French; English and Thai pages get English (no machine-translated Thai). */
function watphou_consent_is_fr(): bool {
	return function_exists( 'watphou_core_current_lang_slug' ) && 'fr' === watphou_core_current_lang_slug();
}

// Must run before the Analytics tag (wp_head priority 2).
add_action( 'wp_head', function () {
	if ( ! watphou_consent_active() ) {
		return;
	}
	?>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
// One test for both the banner and the default: a European time zone means no analytics cookie before "Accept".
window.watphouConsentNeeded=(function(){try{return /^(Europe\/|Arctic\/|Atlantic\/(Canary|Madeira|Azores|Reykjavik|Faroe))/.test(Intl.DateTimeFormat().resolvedOptions().timeZone||'');}catch(e){return true;}})();
gtag('consent','default',{analytics_storage:window.watphouConsentNeeded?'denied':'granted',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
try{var w=localStorage.getItem('watphou_consent');if(w==='granted'||w==='denied'){gtag('consent','update',{analytics_storage:w});}}catch(e){}
</script>
	<?php
}, 1 );

add_action( 'wp_footer', function () {
	if ( ! watphou_consent_active() ) {
		return;
	}
	$fr      = watphou_consent_is_fr();
	$text    = $fr ? 'Nous utilisons des cookies Google Analytics pour mesurer la fréquentation de ce site.' : 'We use Google Analytics cookies to measure visits to this website.';
	$accept  = $fr ? 'Accepter' : 'Accept';
	$decline = $fr ? 'Refuser' : 'Decline';
	$more    = $fr ? 'Politique de confidentialité' : 'Privacy Policy';
	$policy  = function_exists( 'watphou_page_url' ) ? watphou_page_url( 'privacy-policy' ) : home_url( '/privacy-policy/' );
	?>
<style>
#watphou-consent{position:fixed;left:0;right:0;bottom:0;z-index:100000;display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:center;padding:14px 16px;background:#1f1f1f;color:#fff;font-size:15px;line-height:1.4;box-shadow:0 -2px 10px rgba(0,0,0,.25)}
#watphou-consent[hidden]{display:none}
#watphou-consent a{color:#fff;text-decoration:underline}
#watphou-consent button{min-width:110px;padding:9px 18px;border:2px solid #fff;border-radius:4px;background:#fff;color:#1f1f1f;font:inherit;font-weight:600;cursor:pointer}
</style>
<div id="watphou-consent" role="region" aria-label="Cookies" hidden>
	<span><?php echo esc_html( $text ); ?> <a href="<?php echo esc_url( $policy ); ?>"><?php echo esc_html( $more ); ?></a></span>
	<button type="button" data-consent="denied"><?php echo esc_html( $decline ); ?></button>
	<button type="button" data-consent="granted"><?php echo esc_html( $accept ); ?></button>
</div>
<script>
(function(){
	var box=document.getElementById('watphou-consent'),key='watphou_consent';
	function stored(){try{return localStorage.getItem(key);}catch(e){return null;}}
	function dropCookies(){document.cookie.split(';').forEach(function(c){var n=c.split('=')[0].trim();if(n.indexOf('_ga')!==0){return;}var h=location.hostname.replace(/^www\./,'');['','; domain=.'+h,'; domain='+location.hostname].forEach(function(d){document.cookie=n+'=; Max-Age=0; path=/'+d;});});}
	if(!stored()&&window.watphouConsentNeeded){box.hidden=false;}
	document.addEventListener('click',function(e){
		var choice=e.target.closest('#watphou-consent [data-consent]');
		if(choice){
			var v=choice.getAttribute('data-consent');
			try{localStorage.setItem(key,v);}catch(err){}
			if(window.gtag){gtag('consent','update',{analytics_storage:v});}
			if(v==='denied'){dropCookies();}
			box.hidden=true;
			return;
		}
		if(e.target.closest('[data-watphou-cookie-settings]')){box.hidden=false;}
	});
})();
</script>
	<?php
}, 30 );

// The Analytics sentence on the Privacy Policy (English and French pages).
add_filter( 'the_content', function ( $content ) {
	if ( ! watphou_consent_active() || ! is_privacy_policy() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$lang = function_exists( 'watphou_core_current_lang_slug' ) ? watphou_core_current_lang_slug() : 'en';
	if ( 'th' === $lang ) {
		return $content;
	}
	$fr     = 'fr' === $lang;
	$line   = $fr ? 'Nous utilisons Google Analytics, qui dépose des cookies, pour mesurer la fréquentation de ce site.' : 'We use Google Analytics, which sets cookies, to measure visits to this website.';
	$button = $fr ? 'Gérer les cookies' : 'Cookie settings';
	return $content . '<p>' . esc_html( $line ) . '</p><p><button type="button" class="wp-element-button" data-watphou-cookie-settings>' . esc_html( $button ) . '</button></p>';
}, 20 );
