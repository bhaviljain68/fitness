<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Push\StoreSubscriptionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    /**
     * Store or update a push subscription for the authenticated user.
     */
    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var array{endpoint:string, content_encoding?:string, keys:array{p256dh:string, auth:string}} $data */
        $data = $request->validated();

        $endpoint = $data['endpoint'];
        $publicKey = $data['keys']['p256dh'];
        $authToken = $data['keys']['auth'];
        $contentEncoding = (string) ($data['content_encoding'] ?? 'aesgcm');

        $user->updatePushSubscription($endpoint, $publicKey, $authToken, $contentEncoding);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Delete a push subscription for the authenticated user by endpoint.
     */
    public function destroy(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var array{endpoint:string} $validated */
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'url'],
        ]);

        $endpoint = $validated['endpoint'];

        $user->deletePushSubscription($endpoint);

        return response()->json(['status' => 'ok']);
    }
}
