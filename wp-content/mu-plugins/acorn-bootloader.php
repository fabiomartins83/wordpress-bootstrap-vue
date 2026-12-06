<?php
/**
 * Plugin Name: Roots Acorn Bootloader
 * Description: Inicializa o Roots Acorn no ciclo de vida do WordPress.
 */

use Roots\Acorn\Application;

if (! defined('ABSPATH')) {
    exit;
}

// Garante que o autoloader da raiz foi carregado (caso o wp-config.php ainda não o tenha feito)
$autoloader = dirname(ABSPATH) . '/vendor/autoload.php';
if (file_exists($autoloader)) {
    require_once $autoloader;
}

add_action('after_setup_theme', function () {
    Application::configure()
        ->withProviders([
            // Registre aqui seus Service Providers customizados, ex:
            // App\Providers\ThemeServiceProvider::class,
        ])
        ->withRouting(
            // Opcional: habilite se quiser usar rotas estilo Laravel (routes/web.php)
            // web: dirname(ABSPATH) . '/routes/web.php',
        )
        ->boot();
}, 0);