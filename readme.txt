=== AI Provider for Ollama ===
Contributors: developer-developer-developer
Tags: ai, ollama, llama, artificial-intelligence, connector
Requires at least: 6.9
Tested up to: 7.0
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI Provider for Ollama for the PHP AI Client SDK.

== Description ==

This plugin provides Ollama integration for the PHP AI Client SDK. It enables WordPress sites to use Ollama models for text generation, supporting both local Ollama servers and Ollama Cloud.

**Features:**

* Text generation with any Ollama model (Llama, Mistral, Phi, CodeLlama, etc.)
* Support for local Ollama servers and Ollama Cloud
* OpenAI-compatible API endpoint support
* Automatic provider registration
* Dynamic model discovery via the Ollama API

**Requirements:**

* PHP 7.4 or higher
* For WordPress 6.9, the [wordpress/php-ai-client](https://github.com/WordPress/php-ai-client) package must be installed
* For WordPress 7.0 and above, no additional changes are required
* Ollama installed locally or an Ollama Cloud API key

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/ai-provider-for-ollama/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. For local usage, ensure Ollama is running on your machine
4. For Ollama Cloud, configure your API key via the WP Ollama Model Provider settings

== Frequently Asked Questions ==

= How do I install Ollama locally? =

Visit [ollama.com](https://ollama.com) to download and install Ollama. After installation, pull a model with `ollama pull llama3.2`.

= Does this plugin work without the PHP AI Client? =

No, this plugin requires the PHP AI Client plugin to be installed and activated. It provides the Ollama-specific implementation that the PHP AI Client uses.

= Can I use both local and cloud Ollama? =

Yes, the deployment mode can be configured via the WP Ollama Model Provider plugin settings to switch between local and Ollama Cloud.

== Changelog ==

= 1.0.0 =

* Initial release
* Support for text generation with Ollama models
* Support for local Ollama servers and Ollama Cloud
* Dynamic model discovery via /api/tags endpoint
* OpenAI-compatible API endpoint support
