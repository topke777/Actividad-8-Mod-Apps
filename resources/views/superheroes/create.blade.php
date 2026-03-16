<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2>Registrar Superhéroe</h2>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <input type="text" name="real_name" class="form-control mb-2" placeholder="Nombre Real" required>
        <input type="text" name="known_name" class="form-control mb-2" placeholder="Nombre de Superhéroe" required>
        <input type="url" name="photo_url" class="form-control mb-2" placeholder="URL de la Foto" required>
        <textarea name="additional_info" class="form-control mb-2" placeholder="Información Adicional"></textarea>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>