<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modulePermissions = [
            'Admin Dashboard' => [
                'Access Dashboard',
            ],
            'Role Management' => [
                'Index Role',
                'Create Role',
                'Edit Role',
                'Delete Role',
            ],
            'User Management' => [
                'Index User',
                'Create User',
                'Edit User',
                'Delete User',
            ],
            'Permission Management' => [
                'Index Permission',
                'Create Permission',
                'Edit Permission',
                'Delete Permission',
            ],
            'Module Management' => [
                'Index Module',
                'Create Module',
                'Edit Module',
                'Delete Module',
            ],
            'General Setting Management' => [
                'Index General Setting',
            ],
            'Gallery Management' => [
                'Index Gallery',
            ],
            'Gallery Category Management' => [
                'Index Gallery Category',
                'Create Gallery Category',
                'Edit Gallery Category',
                'Delete Gallery Category',
            ],
            'Photo Gallery Management' => [
                'Index Photo Gallery',
                'Create Photo Gallery',
                'Edit Photo Gallery',
                'Delete Photo Gallery',
            ],
            'Video Gallery Management' => [
                'Index Video Gallery',
                'Create Video Gallery',
                'Edit Video Gallery',
                'Delete Video Gallery',
            ],
            'Testimonial Management' => [
                'Index Testimonial',
                'Create Testimonial',
                'Edit Testimonial',
                'Delete Testimonial',
            ],
            'Blog Management' => [
                'Index Blog',
            ],
            'Company Policy Management' => [
                'Index Company Policy',
            ],
            'Post Category Management' => [
                'Index Post Category',
                'Create Post Category',
                'Edit Post Category',
                'Delete Post Category',
            ],
            'Post Management' => [
                'Index Post',
                'Create Post',
                'Edit Post',
                'Delete Post',
            ],
            'FAQ Management' => [
                'Index Faq',
                'Create Faq',
                'Edit Faq',
                'Delete Faq',
            ],
            'Terms And Condition Management' => [
                'Index Terms',
                'Edit Terms',
            ],
            'Privacy Policy Management' => [
                'Index Privacy',
                'Edit Privacy',
            ],
            'About Management' => [
                'Index About',
                'Edit About',
            ],
            'Service Management' => [
                'Index Service',
                'Create Service',
                'Edit Service',
                'Delete Service',
            ],
            'Contact Management' => [
                'Index Contact',
                'Delete Contact',
                'View Contact',
            ],
            'Course Category Management' => [
                'Index Course Category',
                'Create Course Category',
                'Edit Course Category',
                'Delete Course Category',
            ],
            'Course Management' => [
                'Index Course',
                'Create Course',
                'Edit Course',
                'Delete Course',
                'Update Status',
            ],
            'Order Management' => [
                'Index Order',
                'Edit Order',
                'Delete Order',
            ],
            'LogoFav Management' => [
                'Index Logo Fav',
                'Edit Logo Fav',
            ],
            'Page Create Management' => [
                'Index Page',
                'Create Page',
                'Edit Page',
                'Delete Page',
            ],
            'Breadcrumb Banner Management' => [
                'Index Banner',
                'Create Banner',
                'Edit Banner',
                'Delete Banner',
            ],
            'Website Link Management' => [
                'Index Weblink',
                'Edit Weblink',
            ],
            'Home Slider Management' => [
                'Index Home Slider',
                'Create Home Slider',
                'Edit Home Slider',
                'Delete Home Slider',
            ],
            'Copyright Management' => [
                'Index Copyright',
                'Edit Copyright',
            ],
            'Course Subcategory Management' => [
                'Index Course Subcategory',
                'Create Course Subcategory',
                'Edit Course Subcategory',
                'Delete Course Subcategory',
            ],
            'Course Childcategory Management' => [
                'Index Course Childcategory',
                'Create Course Childcategory',
                'Edit Course Childcategory',
                'Delete Course Childcategory',
            ],
            'Exam Category Management' => [
                'Index Exam Category',
                'Create Exam Category',
                'Edit Exam Category',
                'Delete Exam Category',
            ],
            'Exam Management' => [
                'Index Exam',
                'Create Exam',
                'Edit Exam',
                'Delete Exam',
            ],
            'Question Management' => [
                'Index Question',
                'Create Question',
                'Edit Question',
                'Delete Question',
            ],
            'Result Management' => [
                'Index Results',
                'Create Results',
                'Edit Results',
                'Delete Results',
            ],
            'Book Category Management' => [
                'Index Book Category',
                'Create Book Category',
                'Edit Book Category',
                'Delete Book Category',
            ],
            'Book Subcategory Management' => [
                'Index Book Subcategory',
                'Create Book Subcategory',
                'Edit Book Subcategory',
                'Delete Book Subcategory',
            ],
            'Book Management' => [
                'Index Book',
                'Create Book',
                'Edit Book',
                'Delete Book',
            ],
            'Award Management' => [
                'Index Award',
                'Create Award',
                'Edit Award',
                'Delete Award',
            ],
            'PDF Book Category Management' => [
                'Index PDF Book Category',
                'Create PDF Book Category',
                'Edit PDF Book Category',
                'Delete PDF Book Category',
            ],
            'PDF Book Subcategory Management' => [
                'Index PDF Book Subcategory',
                'Create PDF Book Subcategory',
                'Edit PDF Book Subcategory',
                'Delete PDF Book Subcategory',
            ],
            'PDF Book Management' => [
                'Index PDF Book',
                'Create PDF Book',
                'Edit PDF Book',
                'Delete PDF Book',
            ],
            'Course Order Management' => [
                'Index Course Order',
                'Create Course Order',
                'Edit Course Order',
                'Delete Course Order',
            ],
            'Book Order Management' => [
                'Index Book Order',
                'Create Book Order',
                'Edit Book Order',
                'Delete Book Order',
            ],
            'PDF Book Order Management' => [
                'Index PDF Book Order',
                'Create PDF Book Order',
                'Edit PDF Book Order',
                'Delete PDF Book Order',
            ],
            'Coupon Management' => [
                'Index Coupon',
                'Create Coupon',
                'Edit Coupon',
                'Delete Coupon',
            ],
            'Course Review Management' => [
                'Index Course Review',
                'Create Course Review',
                'Edit Course Review',
                'Delete Course Review',
            ],
            'Earning Management' => [
                'Index Earning',
                'View Earning',
            ],
            'Product Management' => [
                'Index Product',
                'Create Product',
                'Edit Product',
                'Delete Product',
            ],
            'Certificate Management' => [
                'Index Certificate',
            ],
        ];

        foreach ($modulePermissions as $moduleName => $permissions) {
            $module = Module::where('module_slug', Str::slug($moduleName))->first();

            if (! $module) {
                continue;
            }

            foreach ($permissions as $permissionName) {
                Permission::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'permission_slug' => Str::slug($permissionName),
                    ],
                    [
                        'permission_name' => $permissionName,
                    ]
                );
            }
        }
    }
}
