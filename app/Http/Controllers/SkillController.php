<?php

namespace App\Http\Controllers;
use App\Models\Skill;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\SkillRequestCreate;

class SkillController extends Controller
{
    public function formView(): View
    {
        return view('skills.formView');
    }

    public function create(SkillRequestCreate $request): RedirectResponse
    {
        Skill::create($request->validated());
        return redirect()->route('characters.showCreate')->with('success', 'skill added');
    }
}
