<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Fillable([
    'user_id',
    'admin_id',
    'type',
    'amount',
    'balance_before',
    'balance_after',
    'status',
    'reference',
    'note',
    'payment_method',
])]
class Transaction extends Model
{
    public const TYPE_DEPOSIT = 'deposit';

    public const TYPE_WITHDRAWAL = 'withdrawal';

    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_BANK_TRANSFER = 'bank_transfer';

    public const PAYMENT_PIX = 'pix';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function isDeposit(): bool
    {
        return $this->type === self::TYPE_DEPOSIT;
    }

    public function isWithdrawal(): bool
    {
        return $this->type === self::TYPE_WITHDRAWAL;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isPix(): bool
    {
        return $this->payment_method === self::PAYMENT_PIX;
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            self::PAYMENT_PIX => 'PIX',
            self::PAYMENT_BANK_TRANSFER, null => 'Bank Transfer',
            default => ucfirst(str_replace('_', ' ', $this->payment_method)),
        };
    }

    /**
     * Record a completed transaction and apply it to the user's balance atomically.
     */
    public static function recordCompleted(
        User $user,
        string $type,
        string $amount,
        ?int $adminId = null,
        ?string $note = null,
        ?string $reference = null,
        ?string $paymentMethod = null,
    ): self {
        return DB::transaction(function () use ($user, $type, $amount, $adminId, $note, $reference, $paymentMethod) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $balanceBefore = (float) $lockedUser->balance;
            $delta = $type === self::TYPE_DEPOSIT ? (float) $amount : -1 * (float) $amount;
            $balanceAfter = $balanceBefore + $delta;

            if ($type === self::TYPE_WITHDRAWAL && $balanceAfter < 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient balance for this withdrawal.',
                ]);
            }

            $lockedUser->balance = $balanceAfter;
            $lockedUser->save();

            return self::create([
                'user_id' => $lockedUser->id,
                'admin_id' => $adminId,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => self::STATUS_COMPLETED,
                'reference' => $reference ?? self::generateReference(),
                'note' => $note,
                'payment_method' => $paymentMethod,
            ]);
        });
    }

    /**
     * Record a pending transaction requested by the user (no balance change yet).
     */
    public static function recordPending(
        User $user,
        string $type,
        string $amount,
        ?string $note = null,
        ?string $paymentMethod = null,
    ): self {
        return self::create([
            'user_id' => $user->id,
            'type' => $type,
            'amount' => $amount,
            'status' => self::STATUS_PENDING,
            'reference' => self::generateReference(),
            'note' => $note,
            'payment_method' => $paymentMethod,
        ]);
    }

    /**
     * Approve a pending transaction: apply it to the balance and mark completed.
     */
    public function complete(?int $adminId = null): self
    {
        if (! $this->isPending()) {
            throw ValidationException::withMessages([
                'transaction' => 'Only pending transactions can be completed.',
            ]);
        }

        return DB::transaction(function () use ($adminId) {
            $lockedUser = User::whereKey($this->user_id)->lockForUpdate()->firstOrFail();

            $balanceBefore = (float) $lockedUser->balance;
            $amount = (float) $this->amount;
            $delta = $this->isDeposit() ? $amount : -1 * $amount;
            $balanceAfter = $balanceBefore + $delta;

            if ($this->isWithdrawal() && $balanceAfter < 0) {
                throw ValidationException::withMessages([
                    'transaction' => 'Insufficient balance to complete this withdrawal.',
                ]);
            }

            $lockedUser->balance = $balanceAfter;
            $lockedUser->save();

            $this->forceFill([
                'admin_id' => $adminId,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => self::STATUS_COMPLETED,
            ])->save();

            return $this->fresh(['user']);
        });
    }

    public function reject(): self
    {
        if (! $this->isPending()) {
            throw ValidationException::withMessages([
                'transaction' => 'Only pending transactions can be rejected.',
            ]);
        }

        $this->forceFill(['status' => self::STATUS_REJECTED])->save();

        return $this;
    }

    public static function generateReference(): string
    {
        return 'CB-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
    }
}
