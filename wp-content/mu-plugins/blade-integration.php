<?php
/**
 * Plugin Name: Integração Laravel Blade (Acorn)
 */

if (! defined('ABSPATH')) {
    exit;
}

add_shortcode('teste_blade', function ($atts) {
    $dados = shortcode_atts([
        'mensagem'     => 'Acorn ativo no WordPress!',
        'mostrar_site' => 'sim',
    ], $atts, 'teste_blade');

    $hora = (int) current_time('H');

    return \Roots\view('teste', [
        'mensagem'    => $dados['mensagem'],
        'mostrarSite' => $dados['mostrar_site'] === 'sim',
        'nomeSite'    => html_entity_decode(get_bloginfo('name'), ENT_QUOTES, 'UTF-8'),
        'saudacao'    => $hora < 12 ? 'Bom dia' : ($hora < 18 ? 'Boa tarde' : 'Boa noite'),
        'metricas'    => [
            'Versão do PHP'    => PHP_VERSION,
            'Tema Ativo'       => wp_get_theme()->get('Name'),
            'Páginas no WP'    => wp_count_posts('page')->publish,
            'Horário Servidor' => current_time('H:i:s'),
        ],
    ])->render();
});