<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\SkillController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create', [CharacterController::class, 'showCreateForm'])->name('characters.showCreate');
Route::post('/characters', [CharacterController::class, 'create'])->name('characters.create');

Route::get('/characters', [CharacterController::class, 'fulllist'])->name('characters.fulllist');
Route::get('/characters/{id}', [CharacterController::class, 'byid'])->name('characters.byid');

Route::get('/states/formView', [StateController::class, 'formView'])->name('states.formView');
Route::post('/states', [StateController::class, 'create'])->name('states.create');

Route::get('/skills/formView', [SkillController::class, 'formView'])->name('skills.formView');
Route::post('/skills', [SkillController::class, 'create'])->name('skills.create');