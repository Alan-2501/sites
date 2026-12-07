<?php

namespace Pull\Comments\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Pull\Comments\Services\CommentsService;

class CommentsSeeder extends Seeder
{
    public function run(CommentsService $comments): void
    {
        $user = DB::table('users')->first();
        $post = DB::table('__blogs_posts')->first();

        if (! $user || ! $post) {
            return;
        }

        $type = 'Pull\Blogs\Models\Post';

        $first = $comments->create($type, $post->id, $user->id, [
            'content' => 'Great article, very helpful!',
        ]);

        $comments->create($type, $post->id, $user->id, [
            'content' => 'Thanks for sharing this.',
        ]);

        $comments->create($type, $post->id, $user->id, [
            'content'   => 'I agree with the first comment — well written.',
            'parent_id' => $first->id,
        ]);
    }
}
