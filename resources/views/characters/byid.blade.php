@extends('layouts.app')

@section('content')
    <h1>Character Details</h1>
    <hr>

    <h2>Name: {{$character->name}}</h2>
    <p>Age: {{$character->age}}</p>
    
    <p>State of Man: {{$character->state->state_name}}</p>

    <p>Skills:</p>
    @if($character->skill->count() > 0)
        <ul>
            @foreach($character->skill as $skill)
                <li>{{$skill->name}}</li>
            @endforeach
        </ul>
    @else
        <p>No skills assigned.</p>
    @endif

    <a href="{{route('characters.fulllist')}}">
        <button>Back to Full List</button>
    </a>
@endsection