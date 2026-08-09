<h1>Réservation confirmée</h1>

<p>
    Bonjour {{ $reservation->user->name }},
</p>

<p>
    Votre réservation a été confirmée.
</p>

<p>
    Chambre :
    <strong>{{ $reservation->room->number }}</strong>
</p>

<p>
    Arrivée :
    <strong>{{ $reservation->check_in }}</strong>
</p>

<p>
    Départ :
    <strong>{{ $reservation->check_out }}</strong>
</p>

<p>
    Merci pour votre confiance.
</p>