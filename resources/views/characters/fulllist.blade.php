@extends('layouts.app')

@section('content')
    <h1>All Characters</h1>

    @if($characters->isEmpty())
        <p>No characters created for now.</p>
    @else
        <ul>
            @foreach($characters as $character)
                <li>
                    <h3>{{$character->name}}</h3>
                    
                    <p>State: {{$character->state->state_name}}</p>

                    @if($character->skill->isEmpty())
                        <p>Character has no skills.</p>
                    @else
                        <p>Skills:</p>
                        <ul>
                            @foreach($character->skill as $skill)
                                <li>{{$skill->name}}</li>
                            @endforeach
                        </ul>
                    @endif
                    
                    <a href="{{route('characters.byid', $character->id)}}">View Full Page</a>
                    <hr>
                </li>
            @endforeach
        </ul>

        <div>
            {{$characters->links()}}
        </div>
    @endif
@endsection