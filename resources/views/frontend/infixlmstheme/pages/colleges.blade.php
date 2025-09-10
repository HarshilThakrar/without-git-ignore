@extends(theme('layouts.master'))
@section('title')
    {{ Settings('site_title') ? Settings('site_title') : 'Sarvakshetra' }} | {{ __('Colleges & Universities') }}
@endsection

@section('css')
    <style>
        .colleges-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        
        .college-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .college-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .college-logo {
            width: 100%;
            height: 120px;
            object-fit: contain;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .college-info {
            padding: 25px;
        }
        
        .college-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .college-type {
            background: #e2e8f0;
            color: #4a5568;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .college-description {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 3.2em; /* 2 lines * 1.6 line-height */
        }
        
        .college-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #4a5568;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .detail-item i {
            margin-right: 8px;
            color: #667eea;
            width: 16px;
        }
        
        .college-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-top: 1px solid #e2e8f0;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #718096;
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .stars {
            color: #fbbf24;
        }
        
        .admission-badge {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
            display: inline-block;
            min-width: 120px;
            text-align: center;
        }
        
        .admission-closed {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .filter-section {
            background: #f7fafc;
            padding: 30px 0;
            margin-bottom: 40px;
        }
        
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        
        .filter-btn {
            background: white;
            border: 2px solid #e2e8f0;
            color: #4a5568;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .filter-btn.active,
        .filter-btn:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        .search-box {
            max-width: 500px;
            margin: 0 auto 30px;
        }
        
        .search-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }
        
        .no-results i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #cbd5e0;
        }
        
        .fees-highlight {
            color: #059669;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .college-details {
                grid-template-columns: 1fr;
            }
            
            .college-stats {
                flex-direction: column;
                gap: 15px;
                align-items: center;
            }
            
            .stat-item {
                width: 100%;
            }
            
            .admission-badge {
                min-width: 140px;
            }
            
            .filter-buttons {
                justify-content: flex-start;
            }
        }
    </style>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Filter functionality
            $('.filter-btn').click(function() {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                
                var type = $(this).data('type');
                filterColleges(type);
            });
            
            // Search functionality
            $('#searchInput').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                searchColleges(searchTerm);
            });
            
            function filterColleges(type) {
                if (type === 'all') {
                    $('.college-card').show();
                } else {
                    $('.college-card').hide();
                    $('.college-card[data-type="' + type + '"]').show();
                }
            }
            
            function searchColleges(searchTerm) {
                $('.college-card').each(function() {
                    var collegeName = $(this).find('.college-name').text().toLowerCase();
                    var collegeDesc = $(this).find('.college-description').text().toLowerCase();
                    
                    if (collegeName.includes(searchTerm) || collegeDesc.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
        });
    </script>
@endsection

@section('mainContent')
    <!-- Hero Section -->
    <section class="colleges-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Top Colleges & Universities</h1>
                    <p class="lead mb-4">Discover the best educational institutions in India. Find your perfect college and shape your future with quality education.</p>
                    <div class="row justify-content-center">
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">{{ count($colleges) }}+</h3>
                            <p class="mb-0">Colleges</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">{{ $colleges->sum('courses_offered') }}+</h3>
                            <p class="mb-0">Courses Offered</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">4.7</h3>
                            <p class="mb-0">Average Rating</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">100%</h3>
                            <p class="mb-0">Accredited</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter and Search Section -->
    <section class="filter-section">
        <div class="container">
            <div class="search-box">
                <input type="text" id="searchInput" class="search-input" placeholder="Search colleges by name or description...">
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn active" data-type="all">All Types</button>
                <button class="filter-btn" data-type="Engineering">Engineering</button>
                <button class="filter-btn" data-type="Management">Management</button>
                <button class="filter-btn" data-type="Medical">Medical</button>
                <button class="filter-btn" data-type="General">General</button>
                <button class="filter-btn" data-type="Social Sciences">Social Sciences</button>
                <button class="filter-btn" data-type="Research">Research</button>
                <button class="filter-btn" data-type="Social Work">Social Work</button>
            </div>
        </div>
    </section>

    <!-- Colleges Grid -->
    <section class="py-5">
        <div class="container">
            <div class="row" id="collegesGrid">
                @foreach($colleges as $college)
                <div class="col-lg-4 col-md-6" data-type="{{ $college->type ?? $college['type'] }}">
                    <div class="college-card">
                        <img src="{{ $college->logo ?? $college['logo'] }}" alt="{{ $college->name ?? $college['name'] }}" class="college-logo">
                        
                        <div class="college-info">
                            <h3 class="college-name">{{ $college->name ?? $college['name'] }}</h3>
                            <span class="college-type">{{ $college->type ?? $college['type'] }}</span>
                            
                            <p class="college-description">{{ $college->description ?? $college['description'] }}</p>
                            
                            <div class="college-details">
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $college->location ?? $college['location'] }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Est. {{ $college->established ?? $college['established'] }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-certificate"></i>
                                    <span>{{ $college->accreditation ?? $college['accreditation'] }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>{{ $college->courses_offered ?? $college['courses_offered'] }} courses</span>
                                </div>
                            </div>
                            
                            <div class="college-stats">
                                <div class="stat-item">
                                    <div class="stat-number fees-highlight">{{ $college->fees_range ?? $college['fees_range'] }}</div>
                                    <div class="stat-label">Fees Range</div>
                                </div>
                                <div class="stat-item">
                                    <div class="rating">
                                        <div class="stars">
                                            @php
                                                $rating = $college->rating ?? $college['rating'];
                                            @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= floor($rating))
                                                    <i class="fas fa-star"></i>
                                                @elseif($i - $rating < 1)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="ms-1">{{ $rating }}</span>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    @php
                                        $admissionOpen = $college->admission_open ?? $college['admission_open'];
                                    @endphp
                                    @if($admissionOpen)
                                        <span class="admission-badge">
                                            <i class="fas fa-check-circle me-1"></i>Admission Open
                                        </span>
                                    @else
                                        <span class="admission-badge admission-closed">
                                            <i class="fas fa-times-circle me-1"></i>Admission Closed
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="text-center mt-3">
                                <a href="{{ $college->website ?? $college['website'] }}" target="_blank" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fas fa-external-link-alt"></i> Visit Website
                                </a>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> More Info
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- No Results Message -->
            <div class="no-results" style="display: none;">
                <i class="fas fa-search"></i>
                <h4>No colleges found</h4>
                <p>Try adjusting your search or filter criteria</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-5" style="background: #f7fafc;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="mb-4">Ready to Start Your Educational Journey?</h2>
                    <p class="lead mb-4">Find the perfect college for your career goals and get expert guidance on admissions.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-phone me-2"></i>Get Counseling
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
