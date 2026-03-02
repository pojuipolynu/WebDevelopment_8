<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Character extends Model
{
    protected $fillable = ['name', 'age', 'state_id'];

    public function state(): BelongsTo {
        return $this->belongsTo(State::class);
    }

    public function skill(): BelongsToMany {
        return $this->belongsToMany(Skill::class);
    }
}