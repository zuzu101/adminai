<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceNote extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'final_cost' => 'decimal:2',
        'is_printed' => 'boolean',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public static function generateNoteNumber()
    {
        $lastNote = self::latest('id')->first();
        $number = $lastNote ? intval(substr($lastNote->note_number, -4)) + 1 : 1;
        return 'SRV-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
