@extends('frontend.infixlmstheme.layouts.master')

@section('mainContent')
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
@endsection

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