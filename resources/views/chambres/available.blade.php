<h1>Chambres disponibles</h1>

@foreach ($chambres as $chambre)
    <div>
        <h3>{{ $chambre->nom }}</h3>

        <form method="POST" action="/reservations">
            @csrf
            <input type="hidden" name="chambre_id" value="{{ $chambre->id }}">
            <input type="date" name="date_debut">
            <input type="date" name="date_fin">
            <input type="number" name="nb_personnes">
            <button>Réserver</button>
        </form>
    </div>
@endforeach
