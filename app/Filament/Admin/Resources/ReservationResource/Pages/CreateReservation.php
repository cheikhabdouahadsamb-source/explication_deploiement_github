<?php

namespace App\Filament\Admin\Resources\ReservationResource\Pages;

use App\Filament\Admin\Resources\ReservationResource;
use App\Models\Room;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calcul du nombre de nuits
        if (!empty($data['check_in']) && !empty($data['check_out'])) {

            $checkIn = Carbon::parse($data['check_in']);
            $checkOut = Carbon::parse($data['check_out']);

            $data['nights'] = $checkIn->diffInDays($checkOut);
        }

        // Calcul du prix total
        if (!empty($data['room_id']) && !empty($data['nights'])) {

            $room = Room::find($data['room_id']);

            if ($room) {
                $data['total_price'] = $room->price * $data['nights'];
            }
        }

        return $data;
    }
}