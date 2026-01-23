<?php

namespace App\Models;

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
    
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
    
    public function follow_users()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')
                    ->withTimestamps();
    }
    
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')
                    ->withTimestamps();
    }
    
    // おすすめユーザーの取得(自分以外、新着順+ランダム)
    public function scopeRecommend($query, $self_id)
    {
        return $query->where('id', '!=', $self_id)
                     ->orderBy('created_at', 'desc')
                     ->inRandomOrder();
    }
    
    // 基本機能のメソッド
    public function createBlog($content)
    {
        return $this->blogs()->create([
            'content' => $content,
        ]);
    }
    
    // タイムライン用の投稿を取得(自分+フォロー中ユーザー)
    public function getTimelineBlogs()
    {
        $follow_user_ids = $this->followingIds();
        $target_Ids = $follow_user_ids;
        $target_Ids[] = $this->id;
        
        return Blog::whereIn('user_id', $target_Ids)
                   ->latestWithId()
                   ->paginate(3);
    }
    
    // フォロー機能のメソッド
    // 指定ユーザーのフォロー
    public function followUser(User $user)
    {
        $this->follow_users()->attach($user->id);
    }
    
    // 指定ユーザーのフォロー解除
    public function unfollowUser(User $user)
    {
        $this->follow_users()->detach($user->id);
    }
    
    // 指定ユーザーのフォロー・未フォロー判定
    public function isFollowing($userId)
    {
        return $this->follow_users()
                    ->where('followed_id', $userId)
                    ->exists();
    }
    
    // フォロー中ユーザーのIDを配列で取得
    public function followingIds()
    {
        return $this->follow_users()
                    ->pluck('followed_id')
                    ->toArray();
    }
    
    // 未フォローのおすすめユーザーを3名取得
    public function getRecommendedUsers()
    {
        $following_ids = $this->followingIds();
        return User::recommend($this->id)
                  ->whereNotIn('id', $following_ids)
                  ->limit(3)
                  ->get();
    }
    
    // 検索機能のメソッド
    // 投稿一覧画面用の投稿を取得(キーワードがあれば検索、なければタイムライン)
    public function getBlogsForIndex($keyword = null)
    {
        if (!empty($keyword)) {
            return Blog::searchByKeyword($keyword)->paginate(3);
        }
        
        return $this->getTimelineBlogs();
    }
    
    // 投稿一覧画面用のおすすめユーザーを取得(検索時は空)
    public function getRecommendedUsersForIndex($keyword = null)
    {
        if (!empty($keyword)) {
            return collect();
        }
        
        return $this->getRecommendedUsers();
    }
}