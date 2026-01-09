<?php

// app/Models/EducationHistory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EducationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'name',
        'year',
        'institution',
        'country_id',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}