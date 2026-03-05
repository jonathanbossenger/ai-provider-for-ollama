<?php

declare(strict_types=1);

namespace WordPress\OllamaAiProvider\Metadata;

use WordPress\AiClient\Messages\Enums\ModalityEnum;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiBasedModelMetadataDirectory;
use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\DTO\Response;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\Http\Exception\ResponseException;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;
use WordPress\OllamaAiProvider\Provider\OllamaProvider;

/**
 * Class for the Ollama model metadata directory.
 *
 * Discovers models available on the Ollama server via the /api/tags endpoint.
 *
 * @since 1.0.0
 *
 * @phpstan-type OllamaModelsResponseData array{
 *     models: list<array{
 *         model: string,
 *         name: string,
 *         size?: int,
 *         digest?: string,
 *         modified_at?: string
 *     }>
 * }
 */
class OllamaModelMetadataDirectory extends AbstractApiBasedModelMetadataDirectory
{
    /**
     * Sends the API request to list models from Ollama.
     *
     * @since 1.0.0
     *
     * @return array<string, ModelMetadata> Map of model ID to model metadata.
     */
    protected function sendListModelsRequest(): array
    {
        $httpTransporter = $this->getHttpTransporter();

        // Create request to Ollama's /api/tags endpoint.
        $request = new Request(
            HttpMethodEnum::GET(),
            OllamaProvider::url($this->getModelsApiPath()),
            [],
            null
        );

        // Add authentication.
        $request = $this->getRequestAuthentication()->authenticateRequest($request);

        // Send the request.
        $response = $httpTransporter->send($request);

        // Parse the response.
        $modelsMetadata = $this->parseResponseToModelMetadataList($response);

        // Convert to map.
        $modelMetadataMap = [];
        foreach ($modelsMetadata as $modelMetadata) {
            $modelMetadataMap[$modelMetadata->getId()] = $modelMetadata;
        }

        return $modelMetadataMap;
    }

    /**
     * Parse the Ollama API response to a list of model metadata.
     *
     * @since 1.0.0
     *
     * @param Response $response HTTP response from Ollama.
     * @return ModelMetadata[] List of model metadata.
     * @throws ResponseException If response is invalid.
     */
    protected function parseResponseToModelMetadataList(Response $response): array
    {
        /** @var OllamaModelsResponseData $responseData */
        $responseData = $response->getData();

        if (!isset($responseData['models']) || !$responseData['models']) {
            throw ResponseException::fromMissingData('Ollama', 'models');
        }

        // Ollama supports text generation for all models.
        $ollamaCapabilities = [
            CapabilityEnum::textGeneration(),
            CapabilityEnum::chatHistory(),
        ];

        // Define supported options for Ollama models.
        $ollamaOptions = [
            new SupportedOption(OptionEnum::systemInstruction()),
            new SupportedOption(OptionEnum::maxTokens()),
            new SupportedOption(OptionEnum::temperature()),
            new SupportedOption(OptionEnum::topP()),
            new SupportedOption(OptionEnum::stopSequences()),
            new SupportedOption(OptionEnum::customOptions()),
            new SupportedOption(OptionEnum::inputModalities(), [[ModalityEnum::text()]]),
            new SupportedOption(OptionEnum::outputModalities(), [[ModalityEnum::text()]]),
        ];

        $modelsMetadata = [];
        foreach ($responseData['models'] as $model) {
            $modelId = $model['name'];

            $modelsMetadata[] = new ModelMetadata(
                $modelId,
                $modelId,
                $ollamaCapabilities,
                $ollamaOptions
            );
        }

        return $modelsMetadata;
    }

    /**
     * Get the API path for listing models.
     *
     * @since 1.0.0
     *
     * @return string API path.
     */
    protected function getModelsApiPath(): string
    {
        return '/api/tags';
    }
}
