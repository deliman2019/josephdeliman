<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderConfirmed;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    /**
     * Orders, newest first, optionally one status (?status=pending).
     */
    public function index(Request $request): View
    {
        $status = array_key_exists((string) $request->query('status'), Order::STATUSES) ? $request->query('status') : null;

        return view('admin.orders.index', [
            'orders' => Order::query()->withCount('items')->when($status, fn ($query) => $query->where('status', $status))->latest('id')->paginate(20)->withQueryString(),
            'status' => $status,
            'statusCounts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'salesToday' => (int) Order::query()->whereDate('created_at', today())->where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
            'lowStockCount' => Product::query()->where('is_active', true)->where('stock', '<=', Product::LOW_STOCK)->count(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    /**
     * How many orders are waiting to be confirmed; the admin pages check this to announce new orders.
     */
    public function pending(): JsonResponse
    {
        $pendingOrders = Order::query()->where('status', Order::STATUS_PENDING);

        return response()->json([
            'count' => $pendingOrders->count(),
            'latestId' => (int) $pendingOrders->max('id'),
        ]);
    }

    /**
     * Change an order's status. Cancelling puts its items back in stock; un-cancelling takes them out again.
     * Confirming a pending order emails the buyer that it will be delivered to their address.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $newStatus = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]])['status'];
        $isBeingConfirmed = $order->status === Order::STATUS_PENDING && $newStatus === Order::STATUS_CONFIRMED;

        DB::transaction(function () use ($order, $newStatus): void {
            $wasCancelled = $order->status === Order::STATUS_CANCELLED;
            $isCancelled = $newStatus === Order::STATUS_CANCELLED;

            if ($wasCancelled !== $isCancelled) {
                foreach ($order->items as $item) {
                    $item->product?->{$isCancelled ? 'increment' : 'decrement'}('stock', $item->quantity);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        $message = "Order {$order->reference} is now {$order->statusLabel()}.";

        if ($isBeingConfirmed && $order->email) {
            try {
                Mail::to($order->email)->send(new OrderConfirmed($order));
                $message .= " A confirmation email was sent to {$order->email}.";
            } catch (Throwable $exception) {
                report($exception);

                return back()->with('status', $message)->with('error', "The confirmation email to {$order->email} could not be sent. Please contact the buyer at {$order->phone}.");
            }
        }

        return back()->with('status', $message);
    }
}
