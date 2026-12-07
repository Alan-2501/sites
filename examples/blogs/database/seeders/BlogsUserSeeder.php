<?php

namespace Pull\Blogs\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogsUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = DB::table('users')->first();
        $blog1 = DB::table('__blogs')->first();

        if (! $user || ! $blog1) {
            return;
        }

        // Assign user 1 to blog 1 only.
        DB::table('__blog_user')->insertOrIgnore([
            'blog_id'    => $blog1->id,
            'user_id'    => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
