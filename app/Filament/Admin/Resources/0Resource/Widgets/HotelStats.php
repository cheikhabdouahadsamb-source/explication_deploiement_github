<?php

namespace App\Filament\Widgets;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HotelStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Nombre de chambres',
                Room::count()
            ),

            Stat::make(
                'Chambres disponibles',
                Room::where('status', 'available')->count()
            ),

            Stat::make(
                'Chambres occupées',
                Room::where('status', 'occupied')->count()
            ),

            Stat::make(
                'Réservations du jour',
                Reservation::whereDate(
                    'check_in',
                    today()
                )->count()
            ),

            Stat::make(
                'Chiffre d’affaires',
                number_format(
                    Reservation::where('status', 'confirmed')
                        ->sum('total_price'),
                    0,
                    ',',
                    ' '
                ) . ' FCFA'
            ),

            Stat::make(
                'Nouveaux clients',
                User::whereDate(
                    'created_at',
                    today()
                )->count()
            ),

        ];
    }
}