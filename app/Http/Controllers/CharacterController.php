<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\State;
use App\Models\Skill;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\CharacterRequestCreate;

class CharacterController extends Controller
{
    public function fulllist(): View
    {
        $characters = Character::with(['state', 'skill'])->cursorPaginate(1);
        return view('characters.fulllist', compact('characters'));
    }

    public function byid($id): View
    {
        $character = Character::with(['state', 'skill'])->findOrFail($id);

        return view('characters.byid', compact('character'));
    }

    public function create(CharacterRequestCreate $request): RedirectResponse
    {
        $character = Character::create($request->validated());

        if ($request->has('skills')) {
            $character->skill()->attach($request->skills);
        }

        return redirect()->route('characters.fulllist');
    }


    public function showCreateForm(): View
    {
        $states = State::all();
        $skills = Skill::all();
        return view('characters.create', compact('states', 'skills'));
    }
}