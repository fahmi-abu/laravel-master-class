<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id')->all();

        if (empty($categoryIds)) {
            return;
        }

        $posts = [
            [
                'title' => 'Getting Started with Laravel',
                'text' => 'Laravel makes web development elegant and simple. This sample post introduces routing, controllers, and Blade templates.',
            ],
            [
                'title' => 'Database Migrations Basics',
                'text' => 'Migrations help you version your database schema. You can create, update, and roll back tables with Artisan commands.',
            ],
            [
                'title' => 'Working with Eloquent Models',
                'text' => 'Eloquent provides an expressive ActiveRecord implementation for working with database tables and relationships.',
            ],
            [
                'title' => 'Blade Template Tips',
                'text' => 'Blade supports layouts, sections, components, and directives to keep your views clean and reusable.',
            ],
            [
                'title' => 'Form Validation in Laravel',
                'text' => 'Validation can be done in controllers or dedicated request classes to keep incoming data safe and predictable.',
            ],
            [
                'title' => 'Using Seeders for Sample Data',
                'text' => 'Seeders are useful for local development and demos. You can quickly populate tables with realistic sample records.',
            ],
            [
                'title' => 'Filtering Posts by Category',
                'text' => 'You can read query parameters and apply where clauses so users can browse posts by selected category.',
            ],
            [
                'title' => 'Deploying Your Laravel App',
                'text' => 'Prepare your environment variables, optimize config and routes, and make sure database migrations run in production.',
            ],
        ];

        $rows = [];
        $categoryCount = count($categoryIds);

        foreach ($posts as $index => $post) {
            $rows[] = [
                'title' => $post['title'],
                'text' => $post['text'],
                'category_id' => $categoryIds[$index % $categoryCount],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('posts')->insert($rows);
    }
}
