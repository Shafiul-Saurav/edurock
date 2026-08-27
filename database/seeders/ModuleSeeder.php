<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $moduleArray = [
            'Admin Dashboard',
            'Role Management',
            'User Management',
            'Permission Management',
            'Profile Management',
            'Module Management',
            'General Setting Management',
            'Gallery Management',
            'Gallery Category Management',
            'Photo Gallery Management',
            'Video Gallery Management',
            'Testimonial Management',
            'Blog Management',
            'Company Policy Management',
            'Post Category Management',
            'Post Management',
            'FAQ Management',
            'Terms And Condition Management',
            'Privacy Policy Management',
            'About Management',
            'Service Management',
            'Contact Management',
            'Course Category Management',
            'Course Management',
            'Order Management',
            'LogoFav Management',
            'Page Create Management',
            'Breadcrumb Banner Management',
            'Website Link Management',
            'Home Slider Management',
            'Copyright Management',
            'Course Subcategory Management',
            'Course Childcategory Management',
            'Exam Category Management',
            'Exam Management',
            'Question Management',
            'Result Management',
            'Book Category Management',
            'Book Subcategory Management',
            'Book Management',
            'Award Management',
            'PDF Book Category Management',
            'PDF Book Subcategory Management',
            'PDF Book Management',
            'Course Order Management',
            'Book Order Management',
            'PDF Book Order Management',
            'Coupon Management',
            'Course Review Management',
            'Earning Management',
            'Product Management',
            'Certificate Management',
        ];

        foreach ($moduleArray as $module) {
            Module::updateOrCreate([
                'module_name' => $module,
                'module_slug' => Str::slug($module),
            ]);
        }
    }
}
