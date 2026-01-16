<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;

class BlogPolicy
{
    // 編集できるか(edit/update)
    public function update(User $user, Blog $blog): bool
    {
        return $user->id === $blog->user_id;
    }

    // 削除できるか(destroy)
    public function delete(User $user, Blog $blog): bool
    {
        return $user->id === $blog->user_id;
    }
}