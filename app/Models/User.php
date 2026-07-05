<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'google_id',
        'bio', 'category', 'profile_photo', 'status', 'slug',
        'payment_at', 'payment_status', 'last_step', 'last_interaction_at',
        'otp', 'otp_expires_at',
        'subscription_plan', 'subscription_expires_at',
        'youtube_videos', 'youtube_subscribers', 'youtube_views',
        'x_tweets', 'x_followers', 'x_engagement',
        'insta_posts', 'insta_followers', 'insta_engagement',
        'facebook_posts', 'facebook_followers', 'facebook_engagement',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'        => 'datetime',
            'payment_at'               => 'datetime',
            'otp_expires_at'           => 'datetime',
            'last_interaction_at'      => 'datetime',
            'subscription_expires_at'  => 'datetime',
            'password'                 => 'hashed',
        ];
    }

    /**
     * Check if subscription is active (not expired)
     */
    public function isSubscriptionActive(): bool
    {
        if ($this->payment_status !== 'paid') return false;
        if (!$this->subscription_expires_at) return false;
        return $this->subscription_expires_at->isFuture();
    }

    /**
     * Check if subscription is expired
     */
    public function isSubscriptionExpired(): bool
    {
        if ($this->payment_status !== 'paid') return false;
        if (!$this->subscription_expires_at) return false;
        return $this->subscription_expires_at->isPast();
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($user) {
            if (empty($user->slug)) {
                $user->slug = static::generateUniqueSlug($user->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        // Add 4 random alphanumeric chars for uniqueness
        $suffix = strtolower(Str::random(4));
        $slug = $base . '-' . $suffix;

        // Ensure uniqueness
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . strtolower(Str::random(4));
        }
        return $slug;
    }
}
