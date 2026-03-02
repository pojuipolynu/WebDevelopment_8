<?php

namespace App\Http\Controllers;
use App\Models\State;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StateRequestCreate;

class StateController extends Controller
{
    public function formView(): View
    {
        return view('states.formView');
    }

    public function create(StateRequestCreate $request): RedirectResponse
    {
        State::create($request->validated());
        return redirect()->route('characters.showCreate')->with('success', 'state added');
    }
}
