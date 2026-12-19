<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cv;

use App\Actions\Cv\RefineCvTextAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cv\RefineCvTextRequest;
use Illuminate\Http\JsonResponse;

final class RefineCvTextController extends Controller
{
    public function __invoke(RefineCvTextRequest $request, RefineCvTextAction $action): JsonResponse
    {
        $targets = [];
        foreach ($request->validated('targets') as $target) {
            $targets[] = [
                'key' => (string) $target['key'],
                'text' => (string) $target['text'],
            ];
        }

        $result = $action->handle(
            $targets,
            (string) $request->validated('language'),
            (string) $request->ip(),
        );

        if (! ($result['ok'] ?? false)) {
            $payload = [
                'success' => false,
                'code' => (string) ($result['code'] ?? 'error'),
                'message' => (string) ($result['message'] ?? 'Gagal memproses koreksi.'),
            ];

            if (isset($result['quota'])) {
                $payload['quota'] = $result['quota'];
            }

            return response()->json($payload, (int) ($result['status'] ?? 500));
        }

        return response()->json([
            'success' => true,
            'targets' => $result['targets'],
            'quota' => $result['quota'],
        ]);
    }
}
