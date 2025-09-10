@extends('frontend.infixlmstheme.layouts.master')

@section('mainContent')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Platform | Our Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e60ff;
            --secondary: #6c63ff;
            --accent: #ff5e7d;
            --light: #f7f9fc;
            --dark: #2b2d42;
            --gray: #8c8ca1;
            --success: #46c08a;
        }
        

        .logo {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: #ffce54;
        }
        
        /* Breadcrumb Section */
        .breadcrumb-section {
            background: linear-gradient(rgba(43, 45, 66, 0.85), rgba(43, 45, 66, 0.85)), url('https://images.unsplash.com/photo-1522881193457-37ae97c905bf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        
        .breadcrumb-section h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .breadcrumb {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 15px 0;
        }
        
        .breadcrumb-item {
            margin: 0 10px;
            font-size: 1.1rem;
        }
        
        .breadcrumb-item a {
            color: #ffce54;
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: #f8f9fa;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            color: #f8f9fa;
            margin-right: 15px;
        }
        
        /* Services Section */
        .services-section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            color: var(--dark);
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 20px;
            font-size: 2.5rem;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        .section-title p {
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.1rem;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .service-image {
            height: 200px;
            overflow: hidden;
        }
        
        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .service-card:hover .service-image img {
            transform: scale(1.05);
        }
        
        .service-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .service-content h3 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .service-content p {
            color: var(--gray);
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .service-features {
            margin-top: 15px;
        }
        
        .service-features li {
            margin-bottom: 8px;
            color: #666;
            display: flex;
            align-items: center;
        }
        
        .service-features li i {
            color: var(--success);
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <section class="breadcrumb-section">
        <div class="container">
            <h1>From knowledge to career.</h1>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Our Services</li>
            </ul>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>We offer comprehensive learning solutions designed to transform your skills and accelerate your career growth.</p>
            </div>
            
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1560785496-3c9d27877182?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Structured Courses">
                    </div>
                    <div class="service-content">
                        <h3>Structured Courses</h3>
                        <p>Step-by-step learning with practical assignments for real-world knowledge</p>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="1-on-1 Mentorship">
                    </div>
                    <div class="service-content">
                        <h3>1-on-1 Mentorship</h3>
                        <p>Personal sessions with industry mentors to guide your career growth</p>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1115&q=80" alt="Live Projects">
                    </div>
                    <div class="service-content">
                        <h3>Live Projects</h3>
                        <p>Work on real company projects and build a professional portfolio</p>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Community Access">
                    </div>
                    <div class="service-content">
                        <h3>Community Access</h3>
                        <p>Be part of a strong network of learners, mentors, and recruiters</p>
                    </div>
                </div>
                
                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Contests & Rewards">
                    </div>
                    <div class="service-content">
                        <h3>Contests & Rewards</h3>
                        <p>Showcase your skills, win rewards, and get noticed by companies</p>
                    </div>
                </div>
                
                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1568992687947-868a62a9f521?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1332&q=80" alt="Placement Assistance">
                    </div>
                    <div class="service-content">
                        <h3>Placement Assistance</h3>
                        <p>Resume building, mock interviews, and direct job opportunities</p>
                    </div>
                </div>
                
                <!-- Service 7 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80" alt="Psychometric Assessment">
                    </div>
                    <div class="service-content">
                        <h3>Manoratha Psychometric Assessment</h3>
                        <p>A comprehensive employee skill and learning recommendation report that evaluates individuals across 14 key skill areas.</p>
                        <div class="service-features">
                            <ul>
                                <li><i class="fas fa-check-circle"></i> Holistic skill evaluation</li>
                                <li><i class="fas fa-check-circle"></i> Persona insights</li>
                                <li><i class="fas fa-check-circle"></i> Personalized learning recommendations</li>
                                <li><i class="fas fa-check-circle"></i> Skill gap analysis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    
<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Why Choose Sarvakshetra?</h1>
                <p class="lead mb-4">Experience the future of online learning with our comprehensive platform designed to help you achieve your educational goals.</p>
                <div class="d-flex gap-3">
                    <a href="{{ url('/login') }}" class="btn btn-light btn-lg">Get Started</a>
                    <a href="{{ url('/courses') }}" class="btn btn-outline-light btn-lg">Browse Courses</a>
                </div>
            </div>
            <div class="col-lg-4">
                <img src="{{ asset('demo/hero-education.jpg') }}" alt="Online Learning" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="h1 fw-bold mb-3">What Makes Us Different?</h2>
                <p class="lead text-muted">We provide everything you need to succeed in your learning journey</p>
            </div>
        </div>
        
        <div class="row g-4">
            @foreach($data['features'] as $feature)
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100 p-4 border rounded-3 shadow-sm">
                    <div class="feature-icon mb-3">
                        <i class="{{ $feature['icon'] }} text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="h5 fw-bold mb-3">{{ $feature['title'] }}</h4>
                    <p class="text-muted mb-0">{{ $feature['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section bg-light py-5">
    <div class="container">
        <div class="row text-center">
            @foreach($data['stats'] as $stat)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary mb-2">{{ $stat['number'] }}</h3>
                    <p class="h5 text-muted mb-0">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="h1 fw-bold mb-3">What Our Students Say</h2>
                <p class="lead text-muted">Real feedback from real students</p>
            </div>
        </div>
        
        <div class="row g-4">
            @foreach($data['testimonials'] as $testimonial)
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card h-100 p-4 border rounded-3 shadow-sm">
                    <div class="testimonial-content mb-4">
                        <p class="text-muted mb-0">"{{ $testimonial['content'] }}"</p>
                    </div>
                    <div class="testimonial-author d-flex align-items-center">
                        <div class="author-image me-3">
                            <img src="{{ asset($testimonial['image']) }}" alt="{{ $testimonial['name'] }}" class="rounded-circle" width="50" height="50">
                        </div>
                        <div class="author-info">
                            <h6 class="fw-bold mb-1">{{ $testimonial['name'] }}</h6>
                            <small class="text-muted">{{ $testimonial['designation'] }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="h1 fw-bold mb-3">Ready to Start Your Learning Journey?</h2>
                <p class="lead mb-0">Join thousands of students who are already learning with Sarvakshetra</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ url('/login') }}" class="btn btn-light btn-lg">Start Learning Today</a>
            </div>
        </div>
    </div>
</section>

<!-- Additional Benefits Section -->
<section class="benefits-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="h1 fw-bold mb-4">More Reasons to Choose Us</h2>
                <div class="benefit-list">
                    <div class="benefit-item d-flex mb-3">
                        <div class="benefit-icon me-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="benefit-content">
                            <h5 class="fw-bold mb-1">Flexible Learning Schedule</h5>
                            <p class="text-muted mb-0">Learn at your own pace with 24/7 access to course materials</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item d-flex mb-3">
                        <div class="benefit-icon me-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="benefit-content">
                            <h5 class="fw-bold mb-1">Affordable Pricing</h5>
                            <p class="text-muted mb-0">Quality education at competitive prices with flexible payment options</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item d-flex mb-3">
                        <div class="benefit-icon me-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="benefit-content">
                            <h5 class="fw-bold mb-1">Regular Updates</h5>
                            <p class="text-muted mb-0">Course content is regularly updated to reflect industry changes</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item d-flex mb-3">
                        <div class="benefit-icon me-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="benefit-content">
                            <h5 class="fw-bold mb-1">Career Support</h5>
                            <p class="text-muted mb-0">Get career guidance and job placement assistance</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="benefit-image">
                    <img src="{{ asset('demo/benefits-image.jpg') }}" alt="Learning Benefits" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>


@push('css')
<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.feature-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e9ecef !important;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.testimonial-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e9ecef !important;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.stat-item {
    padding: 2rem 1rem;
}

.benefit-item {
    padding: 1rem 0;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2.5rem;
    }
    
    .hero-section {
        padding: 3rem 0;
    }
}
</style>
@endpush
@endsection
</body>
</html>