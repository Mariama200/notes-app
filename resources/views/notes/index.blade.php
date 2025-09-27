@extends('layout')

@section('content')
    <h1 class="mb-4">Liste des Notes</h1>

    @if($notes->isEmpty())
        <div class="alert alert-info">Aucune note pour l’instant.</div>
    @else
        <table class="table table-bordered table-hover shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Contenu</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notes as $note)
                    <tr>
                        <td>{{ $note->title }}</td>
                        <td>{{ Str::limit($note->content, 50) }}</td>
                        <td>
                            <a href="{{ route('notes.show', $note->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
