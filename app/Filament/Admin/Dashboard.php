use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

public function getStats(): array
{
    return [
        'reservations' => Reservation::count(),

        'confirmed' => Reservation::where(
            'status',
            'confirmed'
        )->count(),

        'rooms' => Room::count(),

        'users' => User::count(),
    ];
}