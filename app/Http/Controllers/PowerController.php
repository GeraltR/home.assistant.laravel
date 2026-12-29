<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PowerController extends Controller
{
    private const CACHE_SECONDS = 10;

    public function __invoke(): JsonResponse
    {
        return response()->json(
            Cache::remember('power', self::CACHE_SECONDS, fn () => $this->readFromHomeAssistant())
        );
    }

    /**
     * @return array<string, float|int>
     */
    private function readFromHomeAssistant(): array
    {
        $baseUrl = config('services.home_assistant.url');
        $token = config('services.home_assistant.token');
        $entities = collect(config('services.home_assistant.entities'));

        $responses = Http::pool(fn ($pool) => $entities
            ->map(fn (string $entityId, string $key) => $pool->as($key)
                ->withToken($token)
                ->get("{$baseUrl}/api/states/{$entityId}"))
            ->all());

        return $entities->keys()->mapWithKeys(function (string $key) use ($responses) {
            $response = $responses[$key] ?? null;
            $state = $response instanceof Response && $response->ok()
                ? $response->json('state')
                : null;

            return [$key => is_numeric($state) ? (float) $state : 0];
        })->all();
    }
}
