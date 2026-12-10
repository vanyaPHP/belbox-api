<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\Shared;

use App\Enums\Routing\RoutingListStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\LocationRoutingListProcessRequest;
use App\Http\Resources\Shared\LocationRoutingListResource;
use App\Models\Routing\RoutingList;
use App\Services\Shared\LocationRoutingListProcessService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class LocationRoutingListController extends Controller
{
    public function index(): JsonResponse|AnonymousResourceCollection
    {
        $result = $this->canAccessRoutingList();
        if (! $result) {
            return response()->json([
                'error' => 'You can view routing lists directed only for your location',
            ], 403);
        }

        $query = RoutingList::query()
            ->withWhereHas('stops', function (Builder $query) {
                $query->where('location_id', auth()->user()->employee->metadata['location_id'])
                    ->where('is_completed', false)
                    ->with(['items.parcel.currentCell']);
            })
            ->whereNot('status', RoutingListStatus::Completed)
            ->orderBy('starts_at', 'asc');

        return LocationRoutingListResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $routingList = $this->resolveRoutingList($id);
        if (! $routingList instanceof RoutingList) {
            return $routingList;
        }

        return response()->json(new LocationRoutingListResource($routingList));
    }

    public function process(string $id, LocationRoutingListProcessRequest $request): JsonResponse|Response
    {
        $routingList = $this->resolveRoutingList($id);
        if (! $routingList instanceof RoutingList) {
            return $routingList;
        }

        $result = app(LocationRoutingListProcessService::class)->process(
            $request->getProcessedStop(),
            $request->validated(),
        );
        if (! $result) {
            return response()->json([
                'error' => 'Failed to process routing list. Try again later.',
            ], 500);
        }

        return response()->noContent();
    }

    protected function resolveRoutingList(string $id): JsonResponse|RoutingList
    {
        $routingList = $this->findRoutingList($id);
        if (! $routingList) {
            return response()->json([
                'error' => 'Routing list not found.',
            ], 404);
        }
        if (! $this->canAccessRoutingList($routingList)) {
            return response()->json([
                'error' => 'You can view routing lists directed only for your location',
            ], 403);
        }

        return $routingList;
    }

    protected function findRoutingList(string $id): ?RoutingList
    {
        return RoutingList::query()
            ->whereNot('status', RoutingListStatus::Completed)
            ->withWhereHas('stops', function (Builder $query) {
                $query->where('location_id', auth()->user()->employee->metadata['location_id'])
                    ->where('is_completed', false)
                    ->with(['items.parcel.currentCell']);
            })
            ->find($id);
    }

    protected function canAccessRoutingList(?RoutingList $routingList = null): bool
    {
        $locationId = auth()->user()->employee->metadata['location_id'];

        if ($routingList) {
            return $locationId !== null
                && $routingList->stops()
                        ->where('location_id', $locationId)
                        ->where('is_completed', false)
                        ->exists();
        } else {
            return $locationId !== null;
        }
    }
}
