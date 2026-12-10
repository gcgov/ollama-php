<?php

use gcgov\ollama\Ollama;
use gcgov\ollama\Resources\Blobs;
use gcgov\ollama\Resources\Chat;
use gcgov\ollama\Resources\Completions;
use gcgov\ollama\Resources\Embed;
use gcgov\ollama\Resources\Models;

it('may create a client', function () {
    $client = Ollama::client();

    expect($client)->toBeInstanceOf(Ollama::class);
});

it('may create a client with custom host', function () {
    $client = Ollama::client('http://localhost:11435');

    expect($client)->toBeInstanceOf(Ollama::class);
});

it('has blobs', function () {
    $client = Ollama::client();

    expect($client->blobs())->toBeInstanceOf(Blobs::class);
});

it('has chat', function () {
    $client = Ollama::client();

    expect($client->chat())->toBeInstanceOf(Chat::class);
});

it('has completions', function () {
    $client = Ollama::client();

    expect($client->completions())->toBeInstanceOf(Completions::class);
});

it('has embed', function () {
    $client = Ollama::client();

    expect($client->embed())->toBeInstanceOf(Embed::class);
});

it('has models', function () {
    $client = Ollama::client();

    expect($client->models())->toBeInstanceOf(Models::class);
});

it('can tell when ollama is running', function () {
    $client = Ollama::client();

    expect($client->isRunning())->toBeTrue();
})->group('integration');

it('can tell when ollama is not running', function () {
    $client = Ollama::client('http://localhost:9999/not_ollama');

    expect($client->isRunning())->toBeFalse();
});
