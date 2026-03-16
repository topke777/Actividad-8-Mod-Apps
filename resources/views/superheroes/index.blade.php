<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2>Superhéroes</h2>
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary mb-3">Crear Nuevo</a>
    <table class="table">
        <tr><th>Nombre Real</th><th>Alias</th><th>Acciones</th></tr>
        @foreach($superheroes as $hero)
        <tr>
            <td>{{ $hero->real_name }}</td>
            <td>{{ $hero->known_name }}</td>
            <td>
                <a href="{{ route('superheroes.show', $hero) }}" class="btn btn-info btn-sm">Ver</a>
                <a href="{{ route('superheroes.edit', $hero) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('superheroes.destroy', $hero) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>