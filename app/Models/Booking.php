<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\UnitStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use function Illuminate\Support\now;

/**
 * @property int $id
 * @property string $booking_code
 * @property int $user_id
 * @property int $unit_id
 * @property numeric $dp_amount
 * @property BookingStatus $status
 * @property \Illuminate\Support\Carbon|null $expired_at
 * @property int|null $verified_by
 * @property \Illuminate\Support\Carbon|null $verified_at
 * @property int|null $cancelled_by
 * @property string|null $cancelled_at
 * @property string $cancel_reason
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereBookingCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelledBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereDpAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereVerifiedBy($value)
 * @mixin \Eloquent
 */
class Booking extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'status' => BookingStatus::class,
        'expired_at' => 'datetime',
        'verified_at' => 'datetime',
        'cancel_at' => 'datetime'
    ];

    public static function processBooking(int $unitId, int $userId): ?self
    {
        return DB::transaction(function () use($unitId, $userId) {
            $updatedRows = Unit::whereId($unitId)
            ->whereStatus(UnitStatus::AVAILABLE)
            ->update([
                'status' => UnitStatus::BOOKED,
                'user_id' => $userId,
                'booking_time' => now()
            ]);
    
            if ($updatedRows === 0) {
                return null;
            }
    
            $unit = Unit::whereId($unitId)->first();
            $dpAmount = $unit->price * 0.5;
    
            $booking = new self();
            
            $booking->booking_code = \strtoupper(Str::random(8));
            $booking->unit_id = $unitId;
            $booking->user_id = $userId;
            $booking->dp_amount = $dpAmount;
            $booking->status = BookingStatus::WAITING_DP;
            $booking->expired_at = now()->addHours(3);
    
            $booking->save();
            
            return $booking;
        });
    }
}
