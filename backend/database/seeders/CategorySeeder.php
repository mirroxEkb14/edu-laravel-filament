<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'      => 'Science',
                'slug'      => 'sci',
                'is_active' => true,
            ],
            [
                'name'      => 'Physics',
                'slug'      => 'phys',
                'is_active' => true,
            ],
            [
                'name'      => 'Biology',
                'slug'      => 'bio',
                'is_active' => true,
            ],
            [
                'name'      => 'Chemistry',
                'slug'      => 'chem',
                'is_active' => true,
            ],
            [
                'name'      => 'Engineering',
                'slug'      => 'engin',
                'is_active' => true,
            ],
            [
                'name'      => 'Computer Science',
                'slug'      => 'comp-sci',
                'is_active' => false,
            ],
            [
                'name'      => 'Theology',
                'slug'      => 'theol',
                'is_active' => false,
            ],
            [
                'name'      => 'Psychology',
                'slug'      => 'psych',
                'is_active' => true,
            ],
            [
                'name'      => 'Medicine',
                'slug'      => 'med',
                'is_active' => true,
            ],
            [
                'name'      => 'Physiology',
                'slug'      => 'physio',
                'is_active' => true,
            ],
            [
                'name'      => 'Neuroscience',
                'slug'      => 'neurosci',
                'is_active' => true,
            ],
            [
                'name'      => 'Criminology',
                'slug'      => 'crim',
                'is_active' => true,
            ],
            [
                'name'      => 'Materials Science',
                'slug'      => 'mat-sci',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
