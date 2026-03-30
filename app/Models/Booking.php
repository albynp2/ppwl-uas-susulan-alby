<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'client_name',
        'email',
        'phone',
        'package_id',
        'event_date',
        'notes',
        'transfer_proof_path',
        'status',
    ];

    protected $appends = [
        'transfer_proof_url',
    ];

    public function package()
    {
        return $this->belongsTo(MuaPackage::class, 'package_id');
    }

    public function getTransferProofUrlAttribute(): ?string
    {
        if (!$this->transfer_proof_path) {
            return null;
        }

        if (str_starts_with($this->transfer_proof_path, 'http://') || str_starts_with($this->transfer_proof_path, 'https://')) {
            return $this->transfer_proof_path;
        }

        return asset('storage/'.$this->transfer_proof_path);
    }
}
