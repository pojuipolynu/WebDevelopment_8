@extends('layouts.app')

@section('content')
    <h1>Create Character</h1>
    <hr>

    <form action="{{route('characters.create')}}" method="POST">
        @csrf
        <div>
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>
        <br>
        <div>
            <label>Age:</label>
            <input type="number" name="age" required>
        </div>
        <br>
        <div>
            <label>State of Man:</label>
            <select name="state_id" required>
                @foreach($states as $state)
                    <option value="{{$state->id}}">{{$state->state_name}}</option>
                @endforeach
            </select>
        </div>
        <br>
        <div>
            <label>Skills:</label><br>
            @foreach($skills as $skill)
                <input type="checkbox" name="skills[]" value="{{$skill->id}}">
                <label>{{$skill->name}}</label><br>
            @endforeach
        </div>
        <br>
        <button type="submit">Save Character</button>
    </form>
@endsection