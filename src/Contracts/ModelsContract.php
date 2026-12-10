<?php

namespace gcgov\ollama\Contracts;

use gcgov\ollama\Responses\Models\CreateModelResponse;
use gcgov\ollama\Responses\Models\ListModelsResponse;
use gcgov\ollama\Responses\Models\ListRunningModelsResponse;
use gcgov\ollama\Responses\Models\PullModelResponse;
use gcgov\ollama\Responses\Models\PushModelResponse;
use gcgov\ollama\Responses\Models\ShowModelResponse;
use gcgov\ollama\Responses\StreamResponse;

interface ModelsContract
{
    public function list(): ListModelsResponse;

    public function show(string $modelName, bool $verbose = false): ShowModelResponse;

    public function create(array $parameters): CreateModelResponse;

    public function createStreamed(array $parameters): StreamResponse;

    public function copy(string $source, string $destination): bool;

    public function delete($modelName): bool;

    public function pull(string $modelName, bool $insecure = false): PullModelResponse;

    public function pullStreamed(string $modelName, bool $insecure = false): StreamResponse;

    public function push(string $modelName, bool $insecure = false): PushModelResponse;

    public function pushStreamed(string $modelName, bool $insecure = false): StreamResponse;

    public function runningList(): ListRunningModelsResponse;
}
