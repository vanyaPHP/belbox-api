<?php

namespace App\Http\Controllers\V1\Routing;

use App\Enums\Routing\RoutingListStatus;
use App\Http\Controllers\Controller;
use App\Http\Policies\RoutingListPolicy;
use App\Http\Requests\Routing\CreateRoutingListData;
use App\Http\Requests\Routing\UpdateRoutingListData;
use App\Http\Resources\Routing\RoutingListResource;
use App\Models\Routing\RoutingList;
use App\Services\Routing\RoutingListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class RoutingListController extends Controller
{
    public function __construct(private readonly RoutingListService $routingListService) {}

    public function index()
    {
        $query = RoutingList::query()->with(['stops.items']);

        if (! RoutingListPolicy::canListAll()) { // Driver
            $query->where('assigned_driver', auth()->user()->employee->id)
                ->whereNot('status', RoutingListStatus::Completed);
        }

        return RoutingListResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $routingList = RoutingList::query()->with(['stops.items'])->find($id);
        if (! $routingList) {
            return response()->json([
                'error' => 'Routing list not found.',
            ], 404);
        }

        if (! RoutingListPolicy::canView($routingList)) {
            return response()->json([
                'error' => 'You are not allowed to view this routing list',
            ], 403);
        }

        return response()->json(new RoutingListResource($routingList));
    }

    public function store(CreateRoutingListData $data): JsonResponse
    {
        if (! RoutingListPolicy::canCreate()) {
            return response()->json([
                'error' => 'You are not allowed to create routing lists',
            ], 403);
        }

        $routingList = $this->routingListService->create($data);
        if (! $routingList) {
            return response()->json([
                'error' => 'Failed to create routing list. Try again later.',
            ], 500);
        }

        return response()->json(new RoutingListResource($routingList), 201);
    }

    public function update(string $id, UpdateRoutingListData $data): JsonResponse|Response
    {
        $routingList = RoutingList::query()->find($id);
        if (! $routingList) {
            return response()->json([
                'error' => 'Routing list not found.',
            ], 404);
        }

        if (! RoutingListPolicy::canUpdate($routingList)) {
            return response()->json([
                'error' => 'You are not allowed to update this routing list',
            ], 403);
        }

        if (! $this->routingListService->update($routingList, $data)) {
            return response()->json([
                'error' => 'Failed to update routing list. Try again later.',
            ], 500);
        }

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $routingList = RoutingList::query()->find($id);
        if (! $routingList) {
            return response()->json([
                'error' => 'Routing list not found.',
            ], 404);
        }

        if (! RoutingListPolicy::canDelete($routingList)) {
            return response()->json([
                'error' => 'You are not allowed to delete this routing list',
            ], 403);
        }

        $routingList->delete();

        return response()->noContent();
    }
}
