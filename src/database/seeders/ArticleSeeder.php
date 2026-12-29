<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'from-student-to-full-stack-developer',
                'title' => 'From Student to Full-Stack Developer',
                'excerpt' => 'How practical project-based training helped me land my first role in tech.',
                'content' => "Starting out with zero production experience felt intimidating.\n\nFocusing on real projects, Git workflows, and clean MVC architecture made all the difference during technical interviews.",
                'author_name' => 'Sara El Amrani',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'why-clean-architecture-matters-in-laravel',
                'title' => 'Why Clean Architecture Matters in Laravel',
                'excerpt' => 'Moving business logic out of controllers into dedicated Service classes.',
                'content' => "Fat controllers become hard to test and maintain quickly.\n\nBy adopting a Service layer early, your controllers stay thin and your logic stays reusable across web routes, APIs, and PHPUnit tests.",
                'author_name' => 'Youssef Benali',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'mastering-mysql-migrations-and-indexes',
                'title' => 'Mastering MySQL Migrations and Indexes',
                'excerpt' => 'Keeping database schemas consistent across an entire development team.',
                'content' => "Manual SQL edits in phpMyAdmin lead to broken environments.\n\nVersioned Laravel migrations and strategic indexes on columns like slug, is_published, and published_at keep queries fast and teams in sync.",
                'author_name' => 'Karim Haddad',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'slug' => 'preparing-for-your-first-coding-interview',
                'title' => 'Preparing for Your First Coding Interview',
                'excerpt' => 'Tips on problem solving, explaining your code, and handling live coding.',
                'content' => "Interviewers care as much about how you think as the final answer.\n\nBreak problems into small steps, communicate clearly, and keep your code modular and easy to read.",
                'author_name' => 'Amina Tazi',
                'reading_time' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'slug' => 'getting-started-with-phpunit-in-laravel',
                'title' => 'Getting Started with PHPUnit in Laravel',
                'excerpt' => 'Why automated feature and unit tests save hours of manual debugging.',
                'content' => "Manual clicking in the browser doesn't scale as your app grows.\n\nWriting unit tests for your Services and feature tests for your routes gives you confidence every time you refactor.",
                'author_name' => 'Omar Mouttalie',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(16),
            ],
            [
                'slug' => 'upcoming-sprint-2-categories-preview',
                'title' => 'Upcoming Sprint 2: Categories Preview',
                'excerpt' => 'A draft sneak peek at the category filtering feature coming next sprint.',
                'content' => "This article is still a draft and should never appear on the public homepage.\n\nIn Sprint 2, readers will be able to filter published articles by category.",
                'author_name' => 'Sara El Amrani',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}