<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CodeRunnerController extends Controller
{
    public function run(Request $request): JsonResponse
    {
        $data = $request->validate([
            'language' => ['required', 'in:java,python,javascript'],
            'code'     => ['required', 'string', 'max:20000'],
        ]);

        $response = Http::timeout(10)->post(config('services.code_runner.url'), [
            'language' => $data['language'],
            'version'  => '*',
            'files'    => [
                [
                    'name'    => $data['language'] === 'java' ? 'Main.java' : 'script',
                    'content' => $data['code'],
                ],
            ],
        ]);

        if ($response->failed()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Error al comunicarse con el motor de ejecución.',
            ], 502);
        }

        $payload = $response->json();

        return response()->json([
            'ok'     => true,
            'output' => data_get($payload, 'run.stdout', ''),
            'error'  => data_get($payload, 'run.stderr', '') ?: data_get($payload, 'compile.stderr', ''),
            'code'   => data_get($payload, 'run.code', 0),
        ]);
    }
}