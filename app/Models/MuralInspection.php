<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MuralInspection extends Model
{
  protected $fillable = [
    'user_id',
    'mural_code',
    'mural_name',
    'site_type',
    'inspection_date',
    'condition',
    'affected_area_percent',
    'inspection_notes',
    'follow_up_priority',
  ];
  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
