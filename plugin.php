<?php
/**
 * Plugin Name: AI Provider for Ollama
 * Plugin URI: https://github.com/jonathanbossenger/ai-provider-for-ollama
 * Description: AI Provider for Ollama for the WordPress AI Client.
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Version: 1.0.0
 * Author: Jonathan Bossenger
 * Author URI: https://developer.developer.developer.developer.jonathanbossenger.com/
 * License: GPL-2.0-or-later
 * License URI: https://spdx.org/licenses/GPL-2.0-or-later.html
 * Text Domain: ai-provider-for-ollama
 *
 * @package WordPress\OllamaAiProvider
 */

declare(strict_types=1);

namespace WordPress\OllamaAiProvider;

use WordPress\AiClient\AiClient;
use WordPress\OllamaAiProvider\Authentication\ApiKeyRequestAuthentication;
use WordPress\OllamaAiProvider\Authentication\NoAuthRequestAuthentication;
use WordPress\OllamaAiProvider\Provider\OllamaProvider;

if (!defined('ABSPATH')) {
    return;
}

require_once __DIR__ . '/src/autoload.php';

/**
 * Registers the AI Provider for Ollama with the AI Client.
 *
 * @since 1.0.0
 *
 * @return void
 */
function register_provider(): void
{
    if (!class_exists(AiClient::class)) {
        return;
    }

    $registry = AiClient::defaultRegistry();

    if ($registry->hasProvider(OllamaProvider::class)) {
        return;
    }

    $registry->registerProvider(OllamaProvider::class);

    // Set authentication based on deployment mode.
    $deployment_mode = get_option('wp_ollama_model_provider_ollama_deployment_mode', 'local');

    if ('cloud' === $deployment_mode) {
        $api_key = get_option('wp_ollama_model_provider_ollama_api_key', '');
        if (!empty($api_key)) {
            $auth = new ApiKeyRequestAuthentication($api_key);
            $registry->setProviderRequestAuthentication('ollama', $auth);
        }
    } else {
        $no_auth = new NoAuthRequestAuthentication();
        $registry->setProviderRequestAuthentication('ollama', $no_auth);
    }
}

add_action('init', __NAMESPACE__ . '\\register_provider', 5);
