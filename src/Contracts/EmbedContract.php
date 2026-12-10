<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Embed\EmbedResponse;

interface EmbedContract
{
    public function create(array $parameters): EmbedResponse;
}
