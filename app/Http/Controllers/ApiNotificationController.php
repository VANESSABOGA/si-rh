<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API des notifications applicatives (auth:sanctum).
 */
class ApiNotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->notifications()->latest();

        if ($request->boolean('non_lues')) {
            $query->whereNull('read_at');
        }

        return response()->json([
            'non_lues' => $request->user()->unreadNotifications()->count(),
            'data'     => $query->paginate(min($request->integer('per_page', 20), 100)),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json($request->user()->notifications()->findOrFail($id));
    }

    /** Marque une notification comme lue. */
    public function update(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json($notification);
    }

    public function toutLire(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['non_lues' => 0]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->whereKey($id)->delete();

        return response()->json(null, 204);
    }
}
