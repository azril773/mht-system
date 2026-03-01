<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasTeknisi extends Model
{
    //
    protected $table = "tugas_teknisi";
    protected $fillable = ["user_id", "description", "deadline", "priority", "status"];
    protected $casts = [
        "deadline" => "datetime"
    ];

    public function user() {
        return $this->belongsTo(User::class, "user_id");
    }
}
