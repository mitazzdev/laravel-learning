<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client_name',
        'contact_email',
        'status',
        'priority',
        'deadline',
        'progress',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'progress' => 'integer',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'planning' => 'Planning',
            'in_progress' => 'In progress',
            'review' => 'Review',
            'completed' => 'Completed',
        ];
    }

    public static function priorityOptions(): array
    {
        return [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ];
    }
}
