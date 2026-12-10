<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Embed\EmbedResponse;

interface EmbedContract
{
    /**
     * @param array $parameters
     * @return EmbedResponse
     */
    public function create(array $parameters): EmbedResponse;
}
