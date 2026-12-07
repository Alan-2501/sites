<?php

namespace Pull\Blogs\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Pull\Blogs\Services\PostsService;

class PostsSeeder extends Seeder
{
    public function run(PostsService $posts): void
    {
        $blogs = DB::table('__blogs')->get();
        $user = DB::table('users')->first();

        if ($blogs->isEmpty() || ! $user) {
            return;
        }

        $blog1 = $blogs->first();
        $blog2 = $blogs->skip(1)->first();

        // Blog 1 — first 5 owned by user 1, last 5 unowned.
        foreach ($this->blog1OwnedPosts() as $data) {
            $posts->create($blog1->id, $user->id, $data);
        }

        foreach ($this->blog1UnownedPosts() as $data) {
            $posts->create($blog1->id, null, $data);
        }

        // Blog 2 — all 10 unowned (user 1 is not a member).
        if ($blog2) {
            foreach ($this->blog2Posts() as $data) {
                $posts->create($blog2->id, null, $data);
            }
        }
    }

    private function blog1OwnedPosts(): array
    {
        return [
            ['title' => 'Getting Started with Laravel',    'content' => 'An introduction to building applications with Laravel.'],
            ['title' => 'Understanding Service Providers',  'content' => 'A deep dive into how Laravel service providers work.'],
            ['title' => 'Multi-Tenant Architecture Guide', 'content' => 'Patterns and practices for building multi-tenant applications.'],
        ];
    }

    private function blog1UnownedPosts(): array
    {
        return [
            ['title' => 'Vue.js for Laravel Developers',   'content' => 'How to integrate Vue.js into your Laravel application.'],
            ['title' => 'Deploying Laravel to Production',  'content' => 'Step-by-step guide to deploying Laravel applications.'],
            ['title' => 'Testing in Laravel',               'content' => 'Writing feature and unit tests in Laravel.'],
        ];
    }

    private function blog2Posts(): array
    {
        return [
            ['title' => 'CSS Grid Layout',                 'content' => 'A complete guide to CSS Grid for modern layouts.'],
            ['title' => 'JavaScript Promises',             'content' => 'Understanding async/await and promises in JavaScript.'],
            ['title' => 'TypeScript Fundamentals',         'content' => 'Getting started with TypeScript in your projects.'],
            ['title' => 'React Hooks Deep Dive',           'content' => 'Mastering React hooks for functional components.'],
            ['title' => 'Web Components Explained',        'content' => 'Building reusable components with native Web APIs.'],
        ];
    }
}
