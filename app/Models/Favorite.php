<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model {
    protected $fillable = ['user_id','meal_id'];

    public function meal() {
        return $this->belongsTo(Meal::class);
    }
}
