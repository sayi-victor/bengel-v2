<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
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
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $start = isset($validated['start']) ? Carbon::parse((string) $validated['start']) : null;
        $end = isset($validated['end']) ? Carbon::parse((string) $validated['end']) : null;

        if ($start && $end && $end->lt($start)) {
            throw ValidationException::withMessages([
                'end' => 'The end time must be after or equal to the start time.',
            ]);
        }

        $payments = Payment::query()
            ->when($start, fn (Builder $query) => $query->where('paid_at', '>=', $start))
            ->when($end, fn (Builder $query) => $query->where('paid_at', '<=', $end))
            ->latest('paid_at')
            ->paginate((int) ($validated['per_page'] ?? 10))
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $payments->items(),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
                'last_page' => $payments->lastPage(),
                'from' => $payments->firstItem(),
                'to' => $payments->lastItem(),
            ],
            'links' => [
                'first' => $payments->url(1),
                'prev' => $payments->previousPageUrl(),
                'next' => $payments->nextPageUrl(),
                'last' => $payments->url($payments->lastPage()),
            ],
        ]);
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
