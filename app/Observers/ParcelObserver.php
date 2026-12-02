<?php

namespace App\Observers;

use App\Models\Parcel;

class ParcelObserver
{
    public function created(Parcel $parcel): void
    {
        $parcel->history()->create([
            'old_status' => null,
            'new_status' => $parcel->status,
            'description' => $parcel->status->description(),
            'changed_by' => $parcel->sender_id,
        ]);
    }

    public function updating(Parcel $parcel): void
    {
        $oldStatus = $parcel->getOriginal('status'); $newStatus = $parcel->status;
        if ($oldStatus !== $newStatus) {
            $parcel->history()->create([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'description' => $newStatus->description(),
                'changed_by' => auth()->user()->id ?? null,
            ]);
        }
    }
}
