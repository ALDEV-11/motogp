<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Order::query()->with(['user', 'voucher'])->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'voucher_id' => ['nullable', 'exists:voucher,id'],
            'total_harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['pending', 'paid'])],
        ]);

        $order = Order::create($validated);

        return response()->json($order->load(['user', 'voucher']), 201);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json($order->load(['user', 'voucher', 'orderDetails']));
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'required', 'exists:users,id'],
            'voucher_id' => ['nullable', 'exists:voucher,id'],
            'total_harga' => ['sometimes', 'required', 'integer', 'min:0'],
            'status' => ['sometimes', 'required', Rule::in(['pending', 'paid'])],
        ]);

        $order->update($validated);

        return response()->json($order->load(['user', 'voucher']));
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json(['message' => 'Order deleted']);
    }
}
