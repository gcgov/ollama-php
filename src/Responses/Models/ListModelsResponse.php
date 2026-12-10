<?php

namespace gcgov\ollama\Responses\Models;

use gcgov\ollama\Contracts\ResponseContract;

class ListModelsResponse implements ResponseContract
{
    private function __construct(
        public readonly array $models,
    ) {}

    public static function from(array $attributes): ListModelsResponse
    {
        return new self(
            models: array_map(
                fn (array $model) => ListModelsModelResponse::from($model),
                $attributes['models'],
            ),
        );
    }

    public function toArray(): array
    {
        return [
            'models' => array_map(
                static fn (ListModelsModelResponse $model) => $model->toArray(),
                $this->models,
            ),
        ];
    }
}
