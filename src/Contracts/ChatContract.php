<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Chat\ChatResponse;
use gcgov\ollama\Responses\StreamResponse;

interface ChatContract
{

    /**
     * @param array $parameters
     * @return ChatResponse
     */
    public function create(array $parameters): ChatResponse;

    /**
     * @param array $parameters
     * @return StreamResponse
     */
    public function createStreamed(array $parameters): StreamResponse;
}
