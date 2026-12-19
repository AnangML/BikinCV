<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cv;

use App\Actions\Cv\NormalizeCvTextAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cv\NormalizeCvTextRequest;
use Illuminate\Http\JsonResponse;

final class NormalizeCvTextController extends Controller
{
    public function __invoke(NormalizeCvTextRequest $request, NormalizeCvTextAction $action): JsonResponse
    {
        $targets = [];
        foreach ($request->validated('targets') as $target) {
            $targets[] = [
                'key' => (string) $target['key'],
                'text' => (string) $target['text'],
            ];
        }

        return response()->json([
            'success' => true,
            'targets' => $action->handle($targets),
        ]);
    }
}
