<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\Routing;

use App\Enums\DeliveryType;
use App\Enums\Identity\Role;
use App\Enums\Routing\RoutingListStatus;
use App\Enums\System\VehicleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Routing\AvailabilityRequest;
use App\Http\Resources\Routing\DriverAvailabilityResource;
use App\Http\Resources\Routing\ParcelAvailabilityResource;
use App\Http\Resources\Routing\VehicleAvailabilityResource;
use App\Models\HR\Employee;
use App\Models\Parcel;
use App\Models\System\Vehicle;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Enums\ParcelStatus;

class AvailabilityController extends Controller
{
    public function drivers(AvailabilityRequest $request)
    {
        [$startDate, $endDate] = $request->getDateTimeRange();
        $search = mb_strtolower(trim((string) $request->query('search', '')));

        $availableDrivers = Employee::query()
            ->with(['user'])
            ->whereHas('user.roles', function (Builder $query) use ($search) {
               $query->where('role', Role::Driver);
               if ($search !== '') {
                   $query->whereRaw('LOWER(full_name) LIKE ?', ["%$search%"]);
               }
            })
            ->whereDoesntHave('routingLists', function (Builder $query) use ($startDate, $endDate) {
                $query->where('starts_at', '<', $endDate)
                    ->where('ends_at', '>', $startDate);
            })
            ->paginate(15);

        $assignedVehicleIds = $availableDrivers->getCollection()
            ->pluck('metadata.vehicle_id')
            ->filter()
            ->unique()
            ->values();

        $assignedVehicles = $assignedVehicleIds->isNotEmpty()
            ? Vehicle::query()
                ->whereIn('id', $assignedVehicleIds)
                ->withExists(['routingLists as has_overlap' => function (Builder $query) use ($startDate, $endDate) {
                    $query->where('starts_at', '<', $endDate)
                        ->where('ends_at', '>', $startDate);
                }])
                ->get()
                ->keyBy('id')
            : collect();

        $availableDrivers->through(function (Employee $driver) use ($assignedVehicles) {
            $vehicleId = data_get($driver->metadata, 'vehicle_id');
            $vehicle = $vehicleId ? $assignedVehicles->get($vehicleId) : null;
            $vehicle = $vehicle ?
                new VehicleAvailabilityResource($vehicle, $vehicle->has_overlap)
                : null;

            return new DriverAvailabilityResource($driver, $vehicle);
        });

        return DriverAvailabilityResource::collection($availableDrivers);
    }

    public function vehicles(AvailabilityRequest $request): AnonymousResourceCollection
    {
        [$startDate, $endDate] = $request->getDateTimeRange();
        $query = Vehicle::query()
            ->where('status', VehicleStatus::Active)
            ->whereDoesntHave('routingLists', function (Builder $query) use ($startDate, $endDate) {
                $query->where('starts_at', '<', $endDate)
                    ->where('ends_at', '>', $startDate);
            });

        $search = mb_strtolower(trim((string) $request->query('search', '')));
        if ($search !== '') {
            $query->whereRaw('LOWER(plate_number) LIKE ?', ["%$search%"]);
        }

        $availableVehicles = $query->paginate(15);

        return VehicleAvailabilityResource::collection($availableVehicles);
    }

    public function parcels(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
        ]);

        $parcels = Parcel::query()
            ->where('current_location_id', $validated['location_id'])
            ->where(function (Builder $query) {
                $query
                    ->whereIn('status', ParcelStatus::readyToShipStatuses())
                    ->orWhere(function (Builder $subQuery) {
                        $subQuery->where('status', ParcelStatus::AcceptedAtFinishPoint)
                            ->where('delivery_type', DeliveryType::PointDoor);
                    });
            })
            ->whereDoesntHave('routingListStopItems.routingListStop', function (Builder $stopQuery) use ($validated) {
                $stopQuery
                    ->where('location_id', $validated['location_id'])
                    ->where('is_completed', false)
                    ->whereHas('routingList', function (Builder $listQuery) {
                        $listQuery->whereIn('status', RoutingListStatus::notCompletedStatuses());
                    });
            })->paginate(15);

        return ParcelAvailabilityResource::collection($parcels);
    }
}
