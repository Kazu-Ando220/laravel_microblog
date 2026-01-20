<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id', 'content'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // 投稿の並び替え(新着かつIDが大きい順)
    public function scopeLatestWithId($query)
    {
        return $query->orderBy('created_at', 'desc')
                     ->orderBy('id', 'desc');
    }
    
    // 投稿内容を更新する
    public function updateContent($content)
    {
        $this->update(['content' => $content]);
    }
}