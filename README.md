# AI Provider for Ollama

An AI Provider for Ollama for the [PHP AI Client](https://github.com/WordPress/php-ai-client) SDK. Works as both a Composer package and a WordPress plugin.

## Requirements

- PHP 7.4 or higher
- When using with WordPress, requires WordPress 7.0 or higher
    - If using an older WordPress release, the [wordpress/php-ai-client](https://github.com/WordPress/php-ai-client) package must be installed
- Ollama installed locally or an Ollama Cloud API key

## Installation

### As a WordPress Plugin

1. Download the plugin files
2. Upload to `/wp-content/plugins/ai-provider-for-ollama/`
3. Ensure the PHP AI Client plugin is installed and activated
4. Activate the plugin through the WordPress admin

## Usage

### With WordPress

The provider automatically registers itself with the PHP AI Client on the `init` hook. Simply ensure both plugins are active:

```php
// Local Ollama (no API key needed)
$result = AiClient::prompt('Hello, world!')
    ->usingProvider('ollama')
    ->generateTextResult();
```

### Deployment Modes

The provider supports two deployment modes:

- **Local**: Connects to `http://localhost:11434` with no authentication required
- **Cloud**: Connects to Ollama Cloud with Bearer token authentication

The deployment mode and API key are configured via WordPress options (typically managed by the WP Ollama Model Provider plugin).

### Customizing the Base URL

You can override the default base URLs using filters:

```php
// Override local Ollama URL
add_filter('wp_ai_client_ollama_base_url', function () {
    return 'http://my-ollama-server:11434';
});

// Override Ollama Cloud URL
add_filter('wp_ai_client_ollama_cloud_base_url', function () {
    return 'https://my-ollama-cloud-endpoint.example.com';
});
```

## Supported Models

Available models are dynamically discovered from the Ollama API via the `/api/tags` endpoint. Any model pulled to your local Ollama installation or available via Ollama Cloud will be automatically detected.

Popular models include Llama, Mistral, CodeLlama, Phi, and many more. See the [Ollama library](https://ollama.com/library) for the full list of available models.

## License

GPL-2.0-or-later
