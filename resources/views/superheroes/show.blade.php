<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2>{{ $superhero->known_name }}</h2>
    <p><strong>Nombre Real:</strong> {{ $superhero->real_name }}</p>
    <p><strong>Info:</strong> {{ $superhero->additional_info }}</p>
    <img src="{{ $superhero->photo_url }}" width="200" class="mb-3"><br>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Volver</a>
</div>