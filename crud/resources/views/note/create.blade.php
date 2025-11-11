@extends('layouts.app')

@section('content')


<a href="{{ route('note.index') }}">Back to notes</a>

<form action="{{ route('note.store') }}" method="POST">
    @csrf
    <label>Title</label>
    <input type="text" name="title" id="title"> <br/>
    @error('title')
        <p style="color: red">{{ $message }}</p>
    @enderror
    
    <label>Description</label>
    <input name="description" id="description"/>
    @error('description')
        <p style="color: red">{{ $message }}</p>
    @enderror

    <input type="submit" value="Create"/>
</form>
@endsection
