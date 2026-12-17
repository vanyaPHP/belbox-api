<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\PostalPoint;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostalPoint\PayParcelRequest;
use App\Http\Resources\PostalPoint\ParcelResource;
use App\Models\Parcel;
use App\Services\Shared\PaymentService;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ParcelController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $managerLocationId = auth()->user()->employee->metadata['location_id'];
        $query = Parcel::query()
            ->with([
                'sender.customer',
                'sender.businessCustomer',
                'startLocation',
                'currentLocation',
                'finishLocation',
                'currentCell',
                'payments',
            ])
            ->where('current_location_id', $managerLocationId);

        return ParcelResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $managerLocationId = auth()->user()->employee->metadata['location_id'];
        $parcel = Parcel::query()
            ->with([
                   'sender.customer',
                   'sender.businessCustomer',
                   'startLocation',
                   'currentLocation',
                   'finishLocation',
                   'currentCell',
                   'payments',
            ])
            ->where('current_location_id', $managerLocationId)
            ->find($id);

        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found.',
            ], 404);
        }

        return response()->json(new ParcelResource($parcel));
    }

    public function pay(string $id, PayParcelRequest $request): JsonResponse|Response
    {
        $managerLocationId = auth()->user()->employee->metadata['location_id'];
        $parcel = Parcel::query()
            ->where(function (Builder $query) use ($managerLocationId): void {
                $query->where('start_location_id', $managerLocationId)
                    ->orWhere('finish_location_id', $managerLocationId);
            })
            ->find($id);

        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found',
            ], 494);
        }

        $error = app(PaymentService::class)->pay($parcel, $request);
        if ($error) {
            return response()->json([
                'error' => $error
            ], 400);
        }

        return response()->noContent();
    }

    public function accept(string $id): JsonResponse|Response
    {
        $managerLocationId = auth()->user()->employee->metadata['location_id'];
        $parcel = Parcel::query()
            ->where(function (Builder $query) use ($managerLocationId): void {
                $query->where('start_location_id', $managerLocationId)
                    ->orWhere('finish_location_id', $managerLocationId);
            })
            ->find($id);

        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found',
            ], 494);
        }

        $error = app(PaymentService::class)->accept($parcel);
        if ($error) {
            return response()->json([
                'error' => $error
            ], 400);
        }

        return response()->noContent();
    }

    public function issue(string $id): JsonResponse|Response
    {
        $managerLocationId = auth()->user()->employee->metadata['location_id'];
        $parcel = Parcel::query()
            ->where(function (Builder $query) use ($managerLocationId): void {
                $query->where('start_location_id', $managerLocationId)
                    ->orWhere('finish_location_id', $managerLocationId);
            })
            ->find($id);

        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found',
            ], 494);
        }

        $error = app(PaymentService::class)->issue($parcel);
        if ($error) {
            return response()->json([
                'error' => $error
            ], 400);
        }

        return response()->noContent();
    }
}
