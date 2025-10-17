<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'Articles and content related to technology, programming, and software development',
                'slug' => 'technology',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Business',
                'description' => 'Business news, strategies, and entrepreneurship content',
                'slug' => 'business',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Education',
                'description' => 'Educational content, tutorials, and learning resources',
                'slug' => 'education',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Health & Wellness',
                'description' => 'Health tips, wellness advice, and medical information',
                'slug' => 'health-wellness',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Lifestyle tips, fashion, travel, and personal development',
                'slug' => 'lifestyle',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Entertainment',
                'description' => 'Movies, music, games, and entertainment news',
                'slug' => 'entertainment',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sports',
                'description' => 'Sports news, updates, and analysis',
                'slug' => 'sports',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'News',
                'description' => 'Latest news and current events',
                'slug' => 'news',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Finance',
                'description' => 'Financial advice, investment tips, and economic news',
                'slug' => 'finance',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Food & Cooking',
                'description' => 'Recipes, cooking tips, and food reviews',
                'slug' => 'food-cooking',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('categories')->insert($categories);

        $this->command->info('Categories created successfully!');
    }
}