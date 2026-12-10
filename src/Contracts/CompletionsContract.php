<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Completions\CompletionResponse;
use gcgov\ollama\Responses\StreamResponse;

interface CompletionsContract
{
    /**
     * Create a new completion.
     *
     * @param array $parameters
     * @return CompletionResponse
     */
    public function create(array $parameters): CompletionResponse;

    /**
     * Create a new completion and stream the response.
     *
     * @param array $parameters
     *
     * @return StreamResponse
     */
    public function createStreamed(array $parameters): StreamResponse;
}
