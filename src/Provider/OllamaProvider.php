<?php

declare(strict_types=1);

namespace WordPress\OllamaAiProvider\Provider;

use WordPress\AiClient\Common\Exception\RuntimeException;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\ApiBasedImplementation\ListModelsApiBasedProviderAvailability;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\OllamaAiProvider\Metadata\OllamaModelMetadataDirectory;
use WordPress\OllamaAiProvider\Models\OllamaTextGenerationModel;

/**
 * Class for the Ollama provider.
 *
 * Ollama is an AI model server that runs models like Llama, Mistral, and others
 * locally or via Ollama Cloud.
 *
 * @since 1.0.0
 */
class OllamaProvider extends AbstractApiProvider
{
    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function baseUrl(): string
    {
        // Check deployment mode.
        $deployment_mode = get_option('wp_ollama_model_provider_ollama_deployment_mode', 'local');

        if ('cloud' === $deployment_mode) {
            /**
             * Filter the Ollama Cloud base URL.
             *
             * @since 1.0.0
             *
             * @param string $base_url Default Ollama Cloud base URL.
             */
            return apply_filters('wp_ai_client_ollama_cloud_base_url', 'https://ollama.com');
        }

        /**
         * Filter the Ollama base URL.
         *
         * @since 1.0.0
         *
         * @param string $base_url Default Ollama base URL.
         */
        return apply_filters('wp_ai_client_ollama_base_url', 'http://localhost:11434');
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createModel(
        ModelMetadata $modelMetadata,
        ProviderMetadata $providerMetadata
    ): ModelInterface {
        $capabilities = $modelMetadata->getSupportedCapabilities();
        foreach ($capabilities as $capability) {
            if ($capability->isTextGeneration()) {
                return new OllamaTextGenerationModel($modelMetadata, $providerMetadata);
            }
        }

        throw new RuntimeException(
            'Unsupported model capabilities: ' . implode(', ', $capabilities)
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createProviderMetadata(): ProviderMetadata
    {
        return new ProviderMetadata(
            'ollama',
            'Ollama',
            ProviderTypeEnum::server(),
            null // No credentials URL needed for local server.
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createProviderAvailability(): ProviderAvailabilityInterface
    {
        return new ListModelsApiBasedProviderAvailability(
            static::modelMetadataDirectory()
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface
    {
        return new OllamaModelMetadataDirectory();
    }
}
