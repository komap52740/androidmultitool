<?php

namespace App\Http\Controllers\Api;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LicenseCheckController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'email' => ['nullable', 'email'],
        ]);

        $account = Account::query()
            ->with(['product', 'assignedOrder'])
            ->where('username', $validated['username'])
            ->first();

        $isActive = false;

        if ($account && hash_equals((string) $account->password, $validated['password'])) {
            $assignedOrder = $account->assignedOrder;

            $isActive = $account->status === AccountStatus::Assigned
                && filled($account->expires_at)
                && $account->expires_at->isFuture()
                && filled($assignedOrder)
                && (
                    blank($validated['email'] ?? null)
                    || strcasecmp($assignedOrder->customer_email, $validated['email']) === 0
                );
        }

        return response()->json([
            'active' => $isActive,
            'expires_at' => $account?->expires_at?->format('Y-m-d H:i'),
            'product' => $account?->product?->name,
        ]);
    }
}
