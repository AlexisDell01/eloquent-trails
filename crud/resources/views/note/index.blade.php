@extends('layouts.app')

@section('content')

<a href="{{ route('note.create') }}">Create new note</a>

<ul>
    @forelse ($notes as $note)
        <li><a href="{{ route('note.show', $note->id) }}">{{ $note->title }}</a>|
            <a href="{{ route('note.edit', $note->id) }}">Edit</a>| 
            <form action="{{ route('note.destroy', $note->id) }}" method="POST">
                @method('DELETE')
                @csrf
                <input type="submit" value="Delete" />
            </form>
        </li>
    @empty
        <li>No hay notas</li>
    @endforelse
</ul>
@endsection
