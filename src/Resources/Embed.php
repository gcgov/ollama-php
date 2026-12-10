<?php

namespace gcgov\ollama\Resources;

use gcgov\ollama\Contracts\EmbedContract;
use gcgov\ollama\OllamaClient;
use gcgov\ollama\Responses\Embed\EmbedResponse;

final class Embed implements EmbedContract
{
    private OllamaClient $ollamaClient;

    public function __construct(OllamaClient $ollamaClient)
    {
        $this->ollamaClient = $ollamaClient;
    }

    public function create(array $parameters): EmbedResponse
    {
        $response = $this->ollamaClient->post('embed', $parameters, false);

        return EmbedResponse::from($response);
    }
}
