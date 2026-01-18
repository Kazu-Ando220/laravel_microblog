<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Follow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    public function blogs(){
        return $this->hasMany(Blog::class);
    }
    
    public function follow_users(){
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')
                    ->withTimestamps();
    }
    
    public function followers(){
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')
                    ->withTimestamps();
    }
    
    // 指定ユーザーがフォロー中か判定
    public function isFollowing($userId){
        return $this->follow_users()
                    ->where('followed_id', $userId)
                    ->exists();
    }
    
    // おすすめユーザーの取得(自分以外、新着順+ランダム)
    public function scopeRecommend($query, $self_id){
        return $query->where('id', '!=', $self_id)
                     ->orderBy('created_at', 'desc')
                     ->inRandomOrder();
    }
    
    // フォロー中ユーザーのIDを配列で取得
    public function followingIds(){
        return $this->follow_users()
                    ->pluck('users.id')
                    ->toArray();
    }
    
    // 未フォローのおすすめユーザーを3名取得
    public function getRecommendedUsers(){
        $following_ids = $this->followingIds();
        return User::recommend($this->id)
                   ->whereNotIn('id', $following_ids)
                   ->limit(3)
                   ->get();
    }
}