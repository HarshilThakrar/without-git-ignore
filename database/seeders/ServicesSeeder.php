<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Development',
                'short_description' => 'Professional web development services using modern technologies',
                'description' => 'We provide comprehensive web development services including frontend, backend, and full-stack development. Our team uses the latest technologies and frameworks to create responsive, scalable, and secure web applications.',
                'price' => 500.00,
                'duration' => '2-4 weeks',
                'icon' => 'fas fa-code',
                'is_featured' => true,
                'status' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Mobile App Development',
                'short_description' => 'Native and cross-platform mobile app development',
                'description' => 'Create powerful mobile applications for iOS and Android platforms. We specialize in both native and cross-platform development using React Native, Flutter, and native technologies.',
                'price' => 800.00,
                'duration' => '4-6 weeks',
                'icon' => 'fas fa-mobile-alt',
                'is_featured' => true,
                'status' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'UI/UX Design',
                'short_description' => 'Creative and user-friendly interface design',
                'description' => 'Transform your ideas into beautiful, intuitive user interfaces. Our design team creates engaging user experiences that drive conversions and user satisfaction.',
                'price' => 300.00,
                'duration' => '1-2 weeks',
                'icon' => 'fas fa-paint-brush',
                'is_featured' => false,
                'status' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Digital Marketing',
                'short_description' => 'Comprehensive digital marketing solutions',
                'description' => 'Boost your online presence with our digital marketing services including SEO, social media marketing, content marketing, and paid advertising campaigns.',
                'price' => 400.00,
                'duration' => 'Ongoing',
                'icon' => 'fas fa-bullhorn',
                'is_featured' => false,
                'status' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Consulting Services',
                'short_description' => 'Expert technology consulting and strategy',
                'description' => 'Get expert advice on technology strategy, digital transformation, and business process optimization. Our consultants help you make informed technology decisions.',
                'price' => 200.00,
                'duration' => 'Per hour',
                'icon' => 'fas fa-user-tie',
                'is_featured' => false,
                'status' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }
    }
}
