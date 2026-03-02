@extends('layouts.app')

@section('content')
    <h1>Add New Skill</h1>
    <form action="{{route('skills.create')}}" method="POST">
        @csrf
        <label>Skill Name:</label>
        <input type="text" name="name" placeholder="Swordsmanship" required>
        <button type="submit">Save Skill</button>
    </form>
@endsection