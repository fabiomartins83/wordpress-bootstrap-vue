<?php
/**
 * Plugin Name: Carregador Global de Assets (Bootstrap + CSS + Vue.js 3)
 * Description: Carrega Bootstrap 5, style.css próprio e Vue.js 3 de forma independente do tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function projeto_carregar_assets_globais() {
	$bootstrap_deps = array();

	// Garante que o Bootstrap carregue depois do estilo base do Kadence, se estiver ativo
	if ( wp_style_is( 'kadence-global', 'registered' ) ) {
		$bootstrap_deps[] = 'kadence-global';
	}

	// 1. Bootstrap 5.3 CSS
	wp_enqueue_style(
		'bootstrap-css',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		$bootstrap_deps,
		'5.3.3'
	);

	// 2. Seu style.css próprio (sempre por último)
	$custom_css_file = WPMU_PLUGIN_DIR . '/assets/style.css';
	if ( file_exists( $custom_css_file ) ) {
		wp_enqueue_style(
			'projeto-custom-css',
			WPMU_PLUGIN_URL . '/assets/style.css',
			array( 'bootstrap-css' ),
			filemtime( $custom_css_file )
		);
	}

	// 3. Bootstrap 5.3 JS (Bundle com Popper)
	wp_enqueue_script(
		'bootstrap-js',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);

	// 4. Vue.js 3 (versão global de produção)
	wp_enqueue_script(
		'vue-js',
		'https://unpkg.com/vue@3/dist/vue.global.prod.js',
		array(),
		'3.5.13',
		true
	);

	// 5. App Vue próprio (depende do Vue.js 3 e do Bootstrap JS)
	$custom_js_file = WPMU_PLUGIN_DIR . '/assets/vue.js';
	if ( file_exists( $custom_js_file ) ) {
		wp_enqueue_script(
			'projeto-vue-app',
			WPMU_PLUGIN_URL . '/assets/vue.js',
			array( 'vue-js', 'bootstrap-js' ), // Garante carregamento após o Vue e o Bootstrap
			filemtime( $custom_js_file ),
			true
		);

		// Ponte segura para passar dados do WordPress (PHP) para o Vue (JS)
		wp_localize_script(
			'projeto-vue-app',
			'wpDadosProjeto',
			array(
				'siteNome' => get_bloginfo( 'name' ),
				'restUrl'  => esc_url_raw( rest_url() ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'projeto_carregar_assets_globais', 99 );