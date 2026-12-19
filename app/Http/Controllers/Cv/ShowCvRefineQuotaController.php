<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cv;

use App\Actions\Cv\Ai\CvRefineQuota;
use App\Actions\Cv\RefineCvTextAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ShowCvRefineQuotaController extends Controller
{
    public function __invoke(
        Request $request,
        RefineCvTextAction $refineAction,
        CvRefineQuota $quota,
    ): JsonResponse {
        $enabled = $refineAction->isAvailable();

        return response()->json([
            'success' => true,
            'enabled' => $enabled,
            'quota' => $enabled ? $quota->snapshot((string) $request->ip()) : null,
        ]);
    }
}
