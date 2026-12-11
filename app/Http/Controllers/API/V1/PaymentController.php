<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\v1\PaymentResource;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * List payments with pagination and an optional start/end time filter.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $start = isset($validated["start"]) ? Carbon::parse((string) $validated["start"]) : null;
        $end = isset($validated["end"]) ? Carbon::parse((string) $validated["end"]) : null;
        $limit = (int) ($validated["per_page"] ?? 10);

        if ($start && $end && $end->lt($start)) {
            throw ValidationException::withMessages([
                "end" => "The end time must be after or equal to the start time.",
            ]);
        }

        $payments = Payment::query()
            ->when($start, fn (Builder $query) => $query->where("paid_at", ">=", $start))
            ->when($end, fn (Builder $query) => $query->where("paid_at", "<=", $end))
            ->latest("paid_at")
            ->paginate($limit);

        return PaymentResource::collection($payments);
    }

    /**
     * Show a single payment.
     */
    public function show(string $id): JsonResponse
    {
        $payment = Payment::query()->find($id);

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $payment,
        ]);
    }
}
