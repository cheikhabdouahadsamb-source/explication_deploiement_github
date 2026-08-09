<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture</title>
</head>
<body>

<h1>Facture de réservation</h1>

<p>
    Numéro de réservation :
    {{ $reservation->id }}
</p>

<p>
    Client :
    {{ $reservation->user->name ?? 'Client inconnu' }}
</p>

<p>
    Chambre :
    {{ $reservation->room->number ?? 'Chambre inconnue' }}
</p>

</body>
</html>