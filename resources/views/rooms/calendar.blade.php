<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <title>Calendrier des chambres</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .rooms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .room {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .available {
            color: green;
            font-weight: bold;
        }

        .occupied {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Calendrier de disponibilité des chambres</h1>

    <div class="rooms">

        @foreach ($rooms as $room)

            <div class="room">

                <h2>
                    Chambre {{ $room->number }}
                </h2>

                <p>
                    Statut :
                    
                    @if ($room->is_available ?? true)

                        <span class="available">
                            Disponible
                        </span>

                    @else

                        <span class="occupied">
                            Occupée
                        </span>

                    @endif

                </p>

            </div>

        @endforeach

    </div>

</body>

</html>