<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Chat\ChatResponse;
use gcgov\ollama\Responses\StreamResponse;

interface ChatContract
{
    public function create(array $parameters): ChatResponse;

    public function createStreamed(array $parameters): StreamResponse;
}
