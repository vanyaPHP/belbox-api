<?php

declare(strict_types=1);

namespace App\Enums\Identity;

enum Permission: string
{
    // HR
    case ReadEmployees = 'read:employees';
    case WriteEmployees = 'write:employees';
    case ReadHirings = 'read:hirings';
    case ApproveHirings = 'approve:hirings';
    case RejectHirings = 'reject:hirings';

    // System
    case ReadLocations = 'read:locations';
    case WriteLocations = 'write:locations';
    case ReadVehicles = 'read:vehicles';
    case WriteVehicles = 'write:vehicles';
    case ReadTariffs = 'read:tariffs';
    case WriteTariffs = 'write:tariffs';
    case ReadAdditionalCharges = 'read:additional-charges';
    case WriteAdditionalCharges = 'write:additional-charges';
    case ReadPackageTariffs = 'read:package-tariffs';
    case WritePackageTariffs = 'write:package-tariffs';
    case ReadStorageCells = 'read:storage-cells';
    case WriteStorageCells = 'write:storage-cells';

    // Routing
    case ReadParcelApplications = 'read:parcel-applications';
    case WriteParcelApplications = 'write:parcel-applications';
    case ReadAvailability = 'read:availability';
    case ReadRoutingLists = 'read:routing-lists';
    case WriteRoutingLists = 'write:routing-lists';

    // Shared
    case ReadParcels = 'read:parcels';
    case WriteParcels = 'write:parcels';
}
