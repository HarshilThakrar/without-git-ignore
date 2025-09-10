<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class OurServicesController extends Controller
{
    public function index()
    {
        $data = [
            'features' => [
                [
                    'icon' => 'fas fa-graduation-cap',
                    'title' => 'Expert Instructors',
                    'description' => 'Learn from industry experts with years of experience in their respective fields.'
                ],
                [
                    'icon' => 'fas fa-laptop-code',
                    'title' => 'Modern Learning Platform',
                    'description' => 'State-of-the-art learning management system with interactive content and assessments.'
                ],
                [
                    'icon' => 'fas fa-certificate',
                    'title' => 'Certified Courses',
                    'description' => 'Get industry-recognized certificates upon successful completion of courses.'
                ],
                [
                    'icon' => 'fas fa-users',
                    'title' => 'Community Support',
                    'description' => 'Join a vibrant community of learners and get support from peers and mentors.'
                ],
                [
                    'icon' => 'fas fa-mobile-alt',
                    'title' => 'Mobile Learning',
                    'description' => 'Access your courses anytime, anywhere with our mobile-responsive platform.'
                ],
                [
                    'icon' => 'fas fa-headset',
                    'title' => '24/7 Support',
                    'description' => 'Round-the-clock customer support to help you with any queries or issues.'
                ]
            ],
            'stats' => [
                [
                    'number' => '10000+',
                    'label' => 'Happy Students'
                ],
                [
                    'number' => '500+',
                    'label' => 'Expert Instructors'
                ],
                [
                    'number' => '1000+',
                    'label' => 'Online Courses'
                ],
                [
                    'number' => '50+',
                    'label' => 'Companies'
                ]
            ],
            'testimonials' => [
                [
                    'name' => 'Rajesh Kumar',
                    'designation' => 'Software Engineer',
                    'image' => 'demo/testimonial-1.jpg',
                    'content' => 'Sarvakshetra has transformed my career. The courses are comprehensive and the instructors are amazing.'
                ],
                [
                    'name' => 'Priya Sharma',
                    'designation' => 'Data Scientist',
                    'image' => 'demo/testimonial-2.jpg',
                    'content' => 'The best online learning platform I have ever used. Highly recommended for anyone looking to upskill.'
                ],
                [
                    'name' => 'Amit Singh',
                    'designation' => 'Web Developer',
                    'image' => 'demo/testimonial-3.jpg',
                    'content' => 'Great platform with excellent course content. The community support is outstanding.'
                ]
            ]
        ];
        $services = Service::all(); // sabhi services fetch
        return view('frontend.infixlmstheme.pages.our-services', compact('services', 'data'));
    }

    
}
