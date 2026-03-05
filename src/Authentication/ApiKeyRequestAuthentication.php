<?php

declare(strict_types=1);

namespace WordPress\OllamaAiProvider\Authentication;

use WordPress\AiClient\Providers\Http\Contracts\RequestAuthenticationInterface;
use WordPress\AiClient\Providers\Http\DTO\Request;

/**
 * Class for HTTP requests that require API key authentication.
 *
 * This is used for Ollama Cloud that requires API key authentication.
 *
 * @since 1.0.0
 */
class ApiKeyRequestAuthentication implements RequestAuthenticationInterface
{
    /**
     * The API key for authentication.
     *
     * @var string
     */
    private string $apiKey;

    /**
     * Constructor.
     *
     * @since 1.0.0
     *
     * @param string $apiKey The API key for authentication.
     */
    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Authenticates an HTTP request by adding the API key header.
     *
     * @since 1.0.0
     *
     * @param Request $request The request to authenticate.
     * @return Request The authenticated request.
     */
    public function authenticateRequest(Request $request): Request
    {
        $headers = $request->getHeaders();
        $headers['Authorization'] = ['Bearer ' . $this->apiKey];

        $data = $request->getData();
        if ($request->getMethod()->isGet()) {
            $data = null;
        } elseif (null === $data) {
            $data = $request->getBody();
        }

        return new Request(
            $request->getMethod(),
            $request->getUri(),
            $headers,
            $data,
            $request->getOptions()
        );
    }

    /**
     * Get the JSON schema for this authentication method.
     *
     * @since 1.0.0
     *
     * @return array<string, mixed> JSON schema for API key authentication.
     */
    public static function getJsonSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'api_key' => [
                    'type'        => 'string',
                    'description' => 'API key for Ollama Cloud authentication',
                ],
            ],
            'required' => ['api_key'],
        ];
    }
}
