<?php

namespace gcgov\ollama\Responses\Models;

use gcgov\ollama\Contracts\ResponseContract;

class ListRunningModelsResponse implements ResponseContract
{
    private function __construct(
        public readonly array $models,
    ) {}

    public static function from(array $attributes): ListRunningModelsResponse
    {
        return new self(
            models: array_map(
                fn (array $model) => ListRunningModelsModelResponse::from($model),
                $attributes['models'],
            ),
        );
    }

    public function toArray(): array
    {
        return [
            'models' => array_map(
                static fn (ListRunningModelsModelResponse $model) => $model->toArray(),
                $this->models,
            ),
        ];
    }
}
