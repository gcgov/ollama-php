<?php

namespace gcgov\ollama\Contracts;

interface ResponseContract
{
    /**
     * Returns the array representation of the Response.
     */
    public function toArray(): array;
}
