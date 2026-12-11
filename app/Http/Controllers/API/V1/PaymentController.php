<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function mockPayments()
    {
        return collect([
            [
                "id" => 1,
                "pid" => 1001,
                "amount" => 1500,
                "name" => "John Arko",
                "method" => "bank",
                "description" => "any optional text"
            ],
            [
                "id" => 2,
                "pid" => 1002,
                "amount" => 2500,
                "name" => "Mary Arko",
                "method" => "bank",
                "description" => "any optional text"
            ],
            [
                "id" => 3,
                "pid" => 1003,
                "amount" => 3500,
                "name" => "Peter Arko",
                "method" => "bank",
                "description" => "any optional text"
            ],
        ]);
    }

    public function index()
    {
        return response()->json([
            "success" => true,
            "data" => $this->mockPayments()
                ->take(20)
                ->values(),
        ]);
    }

    
    public function show($id)
    {
        $payment = $this->mockPayments()
            ->firstWhere("id", (int) $id);

        if (!$payment) {
            return response()->json([
                "success" => false,
                "message" => "Payment not found",
            ], 404);
        }

        return response()->json([
            "success" => true,
            "data" => $payment,
        ]);
    }
}