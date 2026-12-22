<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, Post $post): bool
    {
        return $user->isEditor() && $this->editorCanManage($post);
    }

    public function create(User $user, ?string $postType = null): bool
    {
        return $user->isEditor()
            && ($postType === null || in_array($postType, ['news', 'announcement'], true));
    }

    public function update(User $user, Post $post): bool
    {
        return $user->isEditor() && $this->editorCanManage($post);
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->isEditor() && $this->editorCanManage($post);
    }

    private function editorCanManage(Post $post): bool
    {
        return in_array($post->post_type, ['news', 'announcement'], true);
    }
}
