<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(OrderDetail::query()->with(['order', 'tiket'])->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'tiket_id' => ['required', 'exists:tiket,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'subtotal' => ['required', 'integer', 'min:0'],
        ]);

        $orderDetail = OrderDetail::create($validated);

        return response()->json($orderDetail->load(['order', 'tiket']), 201);
    }

    public function show(OrderDetail $orderDetail): JsonResponse
    {
        return response()->json($orderDetail->load(['order', 'tiket', 'attendees']));
    }

    public function update(Request $request, OrderDetail $orderDetail): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['sometimes', 'required', 'exists:orders,id'],
            'tiket_id' => ['sometimes', 'required', 'exists:tiket,id'],
            'qty' => ['sometimes', 'required', 'integer', 'min:1'],
            'subtotal' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $orderDetail->update($validated);

        return response()->json($orderDetail->load(['order', 'tiket']));
    }

    public function destroy(OrderDetail $orderDetail): JsonResponse
    {
        $orderDetail->delete();

        return response()->json(['message' => 'Order detail deleted']);
    }
}
