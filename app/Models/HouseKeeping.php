<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Category;

class HouseKeeping extends Model
{
    use HasFactory;

    protected $table = 'housekeeping';

    protected $fillable = [
        'date',
        'category_id',
        'price'
    ];

    protected $casts = [
        'create_at' => 'datetime:Y-m-d',
        'updated_at' => 'datetime:Y-m-d'
    ];

    public function category():Relation{
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
