<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\System\CreatePackageTariffData;
use App\Http\Requests\System\UpdatePackageTariffData;
use App\Http\Resources\System\PackageTariffResource;
use App\Models\System\PackageTariff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PackageTariffController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = PackageTariff::query();

        if ($request->filled('is_business')) {
            $query->where('is_business', $request->boolean('is_business'));
        }

        $search = mb_strtolower(trim((string) $request->query('search', '')));
        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->whereRaw('LOWER(name) LIKE ?', ["%$search%"])
                    ->orWhereRaw('LOWER(subtitle) LIKE ?', ["%$search%"]);
            });
        }

        $availableFrom = $request->date('available_from');
        if ($availableFrom !== null) {
            $query->where('available_from', '>=', $availableFrom);
        }

        $availableTo = $request->date('available_to');
        if ($availableTo !== null) {
            $query->where('available_to', '<=', $availableTo);
        }

        $activeOn = $request->date('active_on');
        if ($activeOn !== null) {
            $query->whereDate('available_from', '<=', $activeOn)->whereDate('available_to', '>=', $activeOn);
        }

        $query->orderBy('is_business')->orderBy('name')->orderBy('price_cops');

        return PackageTariffResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $packageTariff = PackageTariff::query()->find($id);
        if (! $packageTariff) {
            return response()->json([
                'error' => 'Package tariff not found.',
            ], 404);
        }

        return response()->json(new PackageTariffResource($packageTariff));
    }

    public function store(CreatePackageTariffData $data): JsonResponse
    {
        $packageTariff = PackageTariff::query()->create($data->validated());

        return response()->json(new PackageTariffResource($packageTariff), 201);
    }

    public function update(string $id, UpdatePackageTariffData $data): JsonResponse|Response
    {
        $packageTariff = PackageTariff::query()->find($id);
        if (! $packageTariff) {
            return response()->json([
                'error' => 'Package tariff not found.',
            ], 404);
        }

        $data = $data->validated();
        $updatingData = [];
        foreach ($data as $name => $value) {
            if ($value !== null) {
                $updatingData[$name] = $value;
            }
        }

        $packageTariff->update($updatingData);

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $packageTariff = PackageTariff::query()->find($id);
        if (! $packageTariff) {
            return response()->json([
                'error' => 'Package tariff not found.',
            ], 404);
        }

        $packageTariff->delete();

        return response()->noContent();
    }
}
