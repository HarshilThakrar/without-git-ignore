@extends(theme('layouts.master'))
@section('title')
    {{ Settings('site_title') ? Settings('site_title') : 'Sarvakshetra' }} | {{ __('Partner Companies') }}
@endsection

@section('css')
    <style>
        .partner-companies-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        
        .company-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .company-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .company-logo {
            width: 100%;
            height: 120px;
            object-fit: contain;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .company-info {
            padding: 25px;
        }
        
        .company-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .company-industry {
            background: #e2e8f0;
            color: #4a5568;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .company-description {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .company-details {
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
        }
        
        .detail-item i {
            margin-right: 8px;
            color: #667eea;
            width: 16px;
        }
        
        .company-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-top: 1px solid #e2e8f0;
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
        
        .partnership-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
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
        
        @media (max-width: 768px) {
            .company-details {
                grid-template-columns: 1fr;
            }
            
            .company-stats {
                flex-direction: column;
                gap: 15px;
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
                
                var industry = $(this).data('industry');
                filterCompanies(industry);
            });
            
            // Search functionality
            $('#searchInput').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                searchCompanies(searchTerm);
            });
            
            function filterCompanies(industry) {
                if (industry === 'all') {
                    $('.company-card').show();
                } else {
                    $('.company-card').hide();
                    $('.company-card[data-industry="' + industry + '"]').show();
                }
            }
            
            function searchCompanies(searchTerm) {
                $('.company-card').each(function() {
                    var companyName = $(this).find('.company-name').text().toLowerCase();
                    var companyDesc = $(this).find('.company-description').text().toLowerCase();
                    
                    if (companyName.includes(searchTerm) || companyDesc.includes(searchTerm)) {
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

    
    <section class="partner-companies-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="row justify-content-center">
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">{{ count($partnerCompanies) }}+</h3>
                            <p class="mb-0">Partner Companies</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">{{ $partnerCompanies->sum('job_openings') }}+</h3>
                            <p class="mb-0">Job Openings</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">4.6</h3>
                            <p class="mb-0">Average Rating</p>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <h3 class="fw-bold">100%</h3>
                            <p class="mb-0">Success Rate</p>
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
                <input type="text" id="searchInput" class="search-input" placeholder="Search companies by name or description...">
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn active" data-industry="all">All Industries</button>
                <button class="filter-btn" data-industry="Technology">Technology</button>
                <button class="filter-btn" data-industry="Data Analytics">Data Analytics</button>
                <button class="filter-btn" data-industry="Cloud Computing">Cloud Computing</button>
                <button class="filter-btn" data-industry="Financial Technology">FinTech</button>
                <button class="filter-btn" data-industry="Artificial Intelligence">AI/ML</button>
                <button class="filter-btn" data-industry="Green Technology">Green Tech</button>
                <button class="filter-btn" data-industry="Cybersecurity">Cybersecurity</button>
                <button class="filter-btn" data-industry="Mobile Development">Mobile Dev</button>
            </div>
        </div>
    </section>

    <!-- Companies Grid -->
    <section class="py-5">
        <div class="container">
            <div class="row" id="companiesGrid">
                @foreach($partnerCompanies as $company)
                <div class="col-lg-4 col-md-6" data-industry="{{ $company->industry ?? $company['industry'] }}">
                    <div class="company-card">
                        <img src="{{ $company->logo ?? $company['logo'] }}" alt="{{ $company->name ?? $company['name'] }}" class="company-logo">
                        
                        <div class="company-info">
                            <h3 class="company-name">{{ $company->name ?? $company['name'] }}</h3>
                            <span class="company-industry">{{ $company->industry ?? $company['industry'] }}</span>
                            
                            <p class="company-description">{{ $company->description ?? $company['description'] }}</p>
                            
                            <div class="company-details">
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $company->location ?? $company['location'] }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-users"></i>
                                    <span>{{ $company->employees ?? $company['employees'] }} employees</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Founded {{ $company->founded ?? $company['founded'] }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-handshake"></i>
                                    <span>Partner since {{ $company->partnership_since ?? $company['partnership_since'] }}</span>
                                </div>
                            </div>
                            
                            <div class="company-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ $company->job_openings ?? $company['job_openings'] }}</div>
                                    <div class="stat-label">Open Positions</div>
                                </div>
                                <div class="stat-item">
                                    <div class="rating">
                                        <div class="stars">
                                            @php
                                                $rating = $company->rating ?? $company['rating'];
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
                                    <a href="{{ $company->website ?? $company['website'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Visit Website
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- No Results Message -->
            <div class="no-results" style="display: none;">
                <i class="fas fa-search"></i>
                <h4>No companies found</h4>
                <p>Try adjusting your search or filter criteria</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-5" style="background: #f7fafc;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="mb-4">Ready to Start Your Career Journey?</h2>
                    <p class="lead mb-4">Join our platform and get access to exclusive job opportunities with our partner companies.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Sign Up Now
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
