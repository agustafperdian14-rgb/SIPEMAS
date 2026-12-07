<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    public const STATUSES = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public const STATUS_BADGES = [
        'menunggu' => 'warning text-dark',
        'diproses' => 'info text-dark',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ];

    protected $fillable = [
        'ticket_code',
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'attachment',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'secondary';
    }

    public static function generateTicketCode(): string
    {
        $datePrefix = 'ADU-' . now()->format('Ymd') . '-';
        $latest = self::where('ticket_code', 'like', $datePrefix . '%')
            ->orderByDesc('id')
            ->value('ticket_code');

        $nextNumber = $latest ? ((int) substr($latest, -4)) + 1 : 1;

        return $datePrefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
