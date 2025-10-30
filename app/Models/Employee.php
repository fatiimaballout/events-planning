<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'employee_id';
    public $timestamps = false; // if your table has no created_at/updated_at

    protected $fillable = ['user_id', /* other cols… */];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id'); // 1–1 inverse
    }

    // G) Announcements
    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'posted_by', 'employee_id');
    }
}
