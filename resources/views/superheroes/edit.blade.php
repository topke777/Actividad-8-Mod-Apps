<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2>Editar Superhéroe</h2>
    <form action="{{ route('superheroes.update', $superhero) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="real_name" class="form-control mb-2" value="{{ $superhero->real_name }}" required>
        <input type="text" name="known_name" class="form-control mb-2" value="{{ $superhero->known_name }}" required>
        <input type="url" name="photo_url" class="form-control mb-2" value="{{ $superhero->photo_url }}" required>
        <textarea name="additional_info" class="form-control mb-2">{{ $superhero->additional_info }}</textarea>
        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</div>