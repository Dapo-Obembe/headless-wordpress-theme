<?php
/**
 * VeloceWP Cookie Consent
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inject Google Consent Mode v2 Defaults early in the <head>
 */
add_action(
	'wp_head',
	function () {
		if ( ! get_field( 'cc_enable_ga4', 'option' ) ) {
			return;
		}

		// Set default state to denied for legal strictness before user interaction
		?>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		
		// Read existing cookie preference early if it exists
		(function() {
			var stored = localStorage.getItem('velocewp_cookie_consent');
			var consentState = 'denied';
			if (stored) {
				try {
					var data = JSON.parse(stored);
					if (data && data.value === 'all' && Date.now() < data.expiry) {
						consentState = 'granted';
					}
				} catch(e){}
			}
			
			gtag('consent', 'default', {
				'analytics_storage': consentState,
				'ad_storage': consentState,
				'ad_user_data': consentState,
				'ad_personalization': consentState,
				'wait_for_update': 500
			});
		})();
	</script>
		<?php
	},
	1
);

/**
 * Enqueue Consent Management Script and configuration parameters
 */
add_action(
	'wp_footer',
	function () {
		// Gather all fields safely with fallbacks
		$message       = get_field( 'cc_message', 'option' ) ?: 'We use cookies.';
		$accept_label  = get_field( 'cc_accept_label', 'option' ) ?: 'Accept All';
		$decline_label = get_field( 'cc_decline_label', 'option' ) ?: 'Essential Only';
		$privacy_url   = get_field( 'cc_privacy_url', 'option' ) ?: '/privacy-policy/';

		$ga4_enabled = get_field( 'cc_enable_ga4', 'option' ) ? true : false;
		$ga4_id      = esc_js( get_field( 'cc_ga4_id', 'option' ) );

		$clarity_enabled = get_field( 'cc_enable_clarity', 'option' ) ? true : false;
		$clarity_id      = esc_js( get_field( 'cc_clarity_id', 'option' ) );

		?>
	<script>
	class WordPressConsentEngine {
		constructor(config) {
			this.config = {
				storageKey: 'velocewp_cookie_consent',
				delay: 1500,
				durations: { all: 365, essential: 180, dismissed: 1 }, // Max 1 day if simply dismissed
				...config
			};
			this.init();
		}

		init() {
			// Setup dynamic revocation badge to avoid lawsuits (allow changing mind anytime)
			this.injectRevocationBadge();

			const stored = localStorage.getItem(this.config.storageKey);
			if (stored) {
				try {
					const data = JSON.parse(stored);
					if (data && data.expiry && Date.now() < data.expiry) {
						// If they accepted previously, initialize scripts immediately
						if (data.value === 'all') this.fireConsentedScripts();
						return;
					}
					localStorage.removeItem(this.config.storageKey);
				} catch (e) {
					localStorage.removeItem(this.config.storageKey);
					return;
				}
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', () => this.setup());
			} else {
				this.setup();
			}
		}

		setup() {
			this.createPopup();
			setTimeout(() => {
				const popup = document.getElementById('wp-consent-popup');
				if (popup) popup.classList.add('active');
			}, this.config.delay);
		}

		createPopup() {
			if (document.getElementById('wp-consent-popup')) return;
			const div = document.createElement('div');
			div.id = 'wp-consent-popup';
			div.className = 'consent-wrapper';
			
			div.innerHTML = `
				<div class="consent-inner">
					<div class="consent-card flex flex-col justify-between items-center max-w-4xl mx-auto bg-secondary">
						<button id="wp-consent-btn-close" class="consent-close hover:bg-primary" title="Dismiss Layer">
							<?php
								echo the_svg(
									'close',
									array(
										'class' => 'w-4 h-4 text-white',
										'title' => 'Close icon',
									)
								);
							?>
						</button>
						<div class="consent-content flex flex-col lg:flex-row  justify-center items-center mt-4">
							<div class="text-sm text-white [&_a]:text-primary text-center">
							<div class="consent-icon bg-primary w-fit mx-auto p-2 rounded mb-4">
								<?php
								echo the_svg(
									'cookie',
									array(
										'class' => 'w-6 h-6 text-secondary',
										'title' => 'Cookie icon',
									)
								);
								?>
							</div>
							<p class="max-w-3xl mx-auto">${this.config.message} <a href="${this.config.privacyUrl}">Privacy Policy</a></p>

							<div class="consent-btns mt-4 flex flex-wrap justify-center gap-2 items-center">
								<button id="wp-consent-btn-decline" class="btn-consent-outline secondary-button text-sm! border border-gray-400!">${this.config.declineLabel}</button>
								<button id="wp-consent-btn-accept" class="btn-consent-solid primary-button text-sm!">${this.config.acceptLabel}</button>
							</div>

							</div>
						</div>
						
					</div>
				</div>
			`;
			document.body.appendChild(div);

			document.getElementById('wp-consent-btn-accept').onclick = () => this.dismiss('all');
			document.getElementById('wp-consent-btn-decline').onclick = () => this.dismiss('essential');
			document.getElementById('wp-consent-btn-close').onclick = () => this.dismiss('dismissed');
		}

		injectRevocationBadge() {
			if (document.getElementById('wp-consent-revoke-badge')) return;
			const btn = document.createElement('button');
			btn.id = 'wp-consent-revoke-badge';
			btn.className = 'consent-revocation-trigger';
			btn.setAttribute('title', 'Privacy & Cookie Settings');
			btn.innerHTML = `<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"/></svg>`;
			btn.onclick = () => {
				this.setup();
				const popup = document.getElementById('wp-consent-popup');
				if (popup) popup.classList.add('active');
			};
			document.body.appendChild(btn);
		}

		dismiss(choice) {
			const days = this.config.durations[choice] || 365;
			const expiry = Date.now() + (days * 24 * 60 * 60 * 1000);
			
			const storageData = { value: choice, expiry: expiry };
			localStorage.setItem(this.config.storageKey, JSON.stringify(storageData));
			
			const popup = document.getElementById('wp-consent-popup');
			if (popup) popup.classList.remove('active');
			
			if (choice === 'all') {
				this.fireConsentedScripts();
			} else {
				this.restrictScripts();
			}

			setTimeout(() => { if(popup) popup.remove(); }, 500);
		}

		fireConsentedScripts() {
			// Update Google Consent Mode v2 cleanly
			if (typeof gtag === 'function' && this.config.integrations.ga4.enabled) {
				gtag('consent', 'update', {
					'analytics_storage': 'granted',
					'ad_storage': 'granted',
					'ad_user_data': 'granted',
					'ad_personalization': 'granted'
				});
				
				// Lazy-load GA4 library script safely if not yet available
				if (!window.ga4ScriptLoaded) {
					let s = document.createElement('script');
					s.async = true;
					s.src = `https://www.googletagmanager.com/gtag/js?id=${this.config.integrations.ga4.id}`;
					document.head.appendChild(s);
					gtag('js', new Date());
					gtag('config', this.config.integrations.ga4.id);
					window.ga4ScriptLoaded = true;
				}
			}

			// Lazy-load Microsoft Clarity
			if (this.config.integrations.clarity.enabled && !window.clarityScriptLoaded) {
				(function(c,l,a,r,i,t,y){
					c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
					t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
					y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
				})(window,document,"clarity","script",this.config.integrations.clarity.id);
				window.clarityScriptLoaded = true;
			}
		}

		restrictScripts() {
			if (typeof gtag === 'function') {
				gtag('consent', 'update', {
					'analytics_storage': 'denied',
					'ad_storage': 'denied',
					'ad_user_data': 'denied',
					'ad_personalization': 'denied'
				});
			}
		}
	}

	// Initialize the engine inside WordPress securely using the compiled variables
	window.WP_Consent_Manager = new WordPressConsentEngine({
		message: "<?php echo esc_js( $message ); ?>",
		acceptLabel: "<?php echo esc_js( $accept_label ); ?>",
		declineLabel: "<?php echo esc_js( $decline_label ); ?>",
		privacyUrl: "<?php echo esc_url( $privacy_url ); ?>",
		integrations: {
			ga4: {
				enabled: <?php echo $ga4_enabled ? 'true' : 'false'; ?>,
				id: "<?php echo $ga4_id; ?>"
			},
			clarity: {
				enabled: <?php echo $clarity_enabled ? 'true' : 'false'; ?>,
				id: "<?php echo $clarity_id; ?>"
			}
		}
	});
	</script>
		<?php
	},
	9999
);
