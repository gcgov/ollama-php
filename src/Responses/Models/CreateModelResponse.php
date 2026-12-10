<?php

namespace gcgov\ollama\Responses\Models;

use gcgov\ollama\Contracts\ResponseContract;

class CreateModelResponse implements ResponseContract
{
    private function __construct(
        public readonly string $status,
    ) {}

    public static function from(array $attributes): CreateModelResponse
    {
        return new self(
            status: $attributes['status'],
        );
    }

    /**
     * @return string[]
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
        ];
    }
}
