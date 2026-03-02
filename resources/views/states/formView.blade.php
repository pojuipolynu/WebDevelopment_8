@extends('layouts.app')

@section('content')
    <h1>Add New Faction</h1>
    <form action="{{route('states.create')}}" method="POST">
        @csrf
        <label>State of Man:</label>
        <input type="text" name="state_name" placeholder="Oratores" required>
        <button type="submit">Save state</button>
    </form>
@endsection