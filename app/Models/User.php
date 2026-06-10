<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
    */

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'referral_code',
        'referred_by',
        'total_directs',
        'active',
        'is_blocked'
    ];
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        // The 'creating' event fires right BEFORE the model is saved to the DB
        static::creating(function ($user) {
            $user->referral_code = self::generateUniqueReferralCode();
        });

        static::created(function ($user) {
            // Creating investment wallet after user Registration
            $user->investment_wallet()->create([
                'balance' => 0.00,
                'locked_balance' => 0.00,
            ]);

            // Creating Commision wallet after user Registration
            $user->commissionWallet()->create([
                'balance' => 0.00,
                'locked_balance' => 0.00,
            ]);
        });
    }

    private static function generateUniqueReferralCode()
    {
        do {
            $randomNumber = random_int(100000, 999999);
            $code = 'KG' . $randomNumber;
            // Keep looping if the code already exists in the users table
        } while (self::where('referral_code', $code)->exists());
        return $code;
    }
    

    /**
     * Get the user who referred this person.
    */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Get all the users this person has referred.
    */
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    /**
     * Get all of the investments for the user.
     */
    public function investments()
    {
        return $this->hasMany(Investment::class);
    }

    public function investment_wallet()
    {
        return $this->hasOne(InvestmentWallet::class);
    }

    /**
     * Get every single ROI earning this user has ever received.
    */
    public function investmentEarnings()
    {
        return $this->hasMany(InvestmentEarning::class);
    }

    /**
     * Get the user's single commission wallet.
     */
    public function commissionWallet()
    {
        return $this->hasOne(CommissionWallet::class);
    }

    /**
     * Get the entire history of the user's commission earnings/transactions.
     */
    public function commissionEarnings()
    {
        return $this->hasMany(CommissionEarning::class);
    }
    /**
     * Get the user's dedicated salary wallet.
     */
    public function salaryWallet()
    {
        return $this->hasOne(SalaryWallet::class);
    }

    /**
     * Get all salary rank achievements for the user.
     */
    public function salaries()
    {
        return $this->hasOne(UserSalary::class);
    }

    public function activeSalary()
    {
        return $this->hasOne(UserSalary::class)->where('status', 'active');
    }

    public function bookings(){
        return $this->hasOne(Booking::class);
    }

    public function account(){
        return $this->hasOne(Account::class);
    }

    /* Helper Methods */
    /**
     * Check if the user is fully active in the network.
     * They must have either an active investment or an active booking.
     */
    public function hasActivePackage(): bool
    {
        // 1. Check if the relationships are already loaded in memory (prevents N+1 database queries)
        if ($this->relationLoaded('investments') && $this->relationLoaded('booking')) {
            $hasActiveInvestment = $this->investments->where('status', 'active')->isNotEmpty();
            $hasActiveBooking = $this->bookings && $this->bookings->status === 'active';
            
            return $hasActiveInvestment || $hasActiveBooking;
        }

        // 2. Fallback to direct database query if not pre-loaded
        $hasActiveInvestment = $this->investments()->where('status', 'active')->exists();
        $hasActiveBooking = $this->bookings()->where('status', 'active')->exists();

        return $hasActiveInvestment || $hasActiveBooking;
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Relationship: Salary Settlements
     */
    public function salarySettlements()
    {
        return $this->hasMany(SalarySettlement::class);
    }

    public function getTotalWithdrawnAmount()
    {
        // Sum approved standard withdrawals (Actual money sent to bank)
        $standardWithdrawals = $this->withdrawals()
            ->where('status', 'approved')
            ->sum('net_payable'); // Changed from gross_amount to net_payable

        // Sum approved salary settlements
        $salaryWithdrawals = $this->salarySettlements()
            ->where('status', 'approved')
            ->sum('amount');

        return $standardWithdrawals + $salaryWithdrawals;
    }
}
