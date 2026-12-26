<?php

namespace Database\Seeders;

use App\Models\CoursePage;
use Illuminate\Database\Seeder;

class CoursePageSeeder extends Seeder
{
    /**
     * Seed default static course pages (Criterios y Bibliografía) without overwriting edits.
     */
    public function run(): void
    {
        foreach (CoursePage::defaults() as $slug => $data) {
            CoursePage::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                ]
            );
        }
    }
}
