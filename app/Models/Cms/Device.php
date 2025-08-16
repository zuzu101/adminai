<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'date_received' => 'date',
        'estimated_completion' => 'date',
        'actual_completion' => 'date',
        'estimated_cost' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(pelanggan::class, 'customer_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function serviceNote()
    {
        return $this->hasOne(ServiceNote::class);
    }

    public function getStatusLabelAttribute()
    {
        return [
            'baru_masuk' => 'Perangkat Baru Masuk',
            'sedang_dikerjakan' => 'Sedang Dikerjakan',
            'selesai' => 'Selesai'
        ][$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'baru_masuk' => '<span class="badge badge-primary">Baru Masuk</span>',
            'sedang_dikerjakan' => '<span class="badge badge-warning">Sedang Dikerjakan</span>',
            'selesai' => '<span class="badge badge-success">Selesai</span>'
        ];

        return $badges[$this->status] ?? '<span class="badge badge-secondary">' . $this->status . '</span>';
    }
}
