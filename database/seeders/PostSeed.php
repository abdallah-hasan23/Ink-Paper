<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset posts and categories tables so IDs are predictable
        DB::table('posts')->delete();
        DB::statement('ALTER TABLE posts AUTO_INCREMENT = 1');
        DB::table('categories')->delete();
        DB::statement('ALTER TABLE categories AUTO_INCREMENT = 1');
        DB::table('categories')->insert([
            [
                'id' => 1,
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'All about technology.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'All about lifestyle.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $category = DB::table('categories')
        ->orderBy('id', 'asc')
        ->get()->all();
        DB::table('posts')->truncate();
        DB::table('posts')->insert([
            [
                'user_id' => 1,
                'category_id' => $category[0]->id,
                'title' => 'First Post',
                'slug' => 'first-post',
                'content' => 'This is the content of the first post.',
                'status' => 'published',
                'excerpt' => 'This is the excerpt of the first post.',
                'views' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => $category[1]->id,
                'title' => 'Second Post',
                'slug' => 'second-post',
                'content' => 'This is the content of the second post.',
                'status' => 'draft',
                'excerpt' => 'This is the excerpt of the second post.',
                'views' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
