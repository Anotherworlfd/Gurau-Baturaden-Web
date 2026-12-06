<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_PERLU_PERBAIKAN = 'perlu_perbaikan';

    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const METHOD_QRIS = 'qris';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    protected $fillable = [
        'order_code',
        'booking_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'visit_date',
        'notes',
        'subtotal',
        'admin_fee',
        'total_amount',
        'payment_scheme',
        'paid_amount',
        'payment_method',
        'status',
        'payment_proof_path',
        'payment_proof_uploaded_at',
        'payment_deadline',
        'verified_by',
        'verified_at',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'subtotal' => 'integer',
            'admin_fee' => 'integer',
            'total_amount' => 'integer',
            'paid_amount' => 'integer',
            'payment_proof_uploaded_at' => 'datetime',
            'payment_deadline' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu pembayaran',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu verifikasi',
            self::STATUS_PERLU_PERBAIKAN => 'Bukti perlu diperbaiki',
            self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_PEMBAYARAN => 'bg-[#fff5e5] text-[#976118] border border-[#fde68a]',
            self::STATUS_MENUNGGU_VERIFIKASI => 'bg-[#fef3c7] text-[#b45309] border border-[#fde68a]',
            self::STATUS_PERLU_PERBAIKAN => 'bg-[#fef2f2] text-[#b91c1c] border border-[#fecaca]',
            self::STATUS_DIKONFIRMASI, self::STATUS_SELESAI => 'bg-[#dcfce7] text-[#166534] border border-[#bbf7d0]',
            self::STATUS_DIBATALKAN => 'bg-[#f4f4f4] text-[#68736c] border border-[#ebebeb]',
            default => 'bg-[#f4f4f4] text-[#161616]',
        };
    }

    public function paymentMethodLabel(): string
    {
        return $this->payment_method === self::METHOD_BANK_TRANSFER ? 'Transfer Bank BCA' : 'QRIS';
    }

    public function payableAmount(): int
    {
        if ($this->payment_scheme === 'dp_50') {
            return (int) round($this->total_amount * 0.5);
        }

        return $this->total_amount;
    }

    public function remainingAmount(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    public static function generateOrderCode(): string
    {
        $prefix = 'GR-'.now()->format('Ymd').'-';
        $count = static::where('order_code', 'like', $prefix.'%')->count() + 1;

        return $prefix.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public static function generateBookingCode(): string
    {
        $prefix = 'BK-'.now()->format('Ymd').'-';
        $count = static::where('booking_code', 'like', $prefix.'%')->count() + 1;

        return $prefix.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }
}
