<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\FrontendManage\Entities\FrontPage;
use App\Models\PartnerCompany;
use Illuminate\Http\Request;

class PartnerCompaniesController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Static page - always use demo data for now
            $partnerCompanies = collect($this->getDemoPartnerCompanies());
            
            // Create a default frontend content object
            $frontendContent = (object) [
                'placement_partners_page_banner' => null,
                'breadcrumb_page_banner' => null,
                'details' => null,
            ];
            
            return view('frontend.infixlmstheme.pages.partner-companies', compact('partnerCompanies', 'frontendContent'));
            
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
            return abort(500, 'Something went wrong!');
        }
    }

    private function getDemoPartnerCompanies()
    {
        return [
            [
                'id' => 1,
                'name' => 'TechCorp Solutions',
                'logo' => 'https://via.placeholder.com/200x100/4F46E5/FFFFFF?text=TechCorp',
                'description' => 'Leading technology solutions provider specializing in software development and digital transformation.',
                'website' => 'https://techcorp.com',
                'industry' => 'Technology',
                'location' => 'Mumbai, India',
                'employees' => '500+',
                'founded' => '2010',
                'partnership_since' => '2022',
                'job_openings' => 15,
                'rating' => 4.8
            ],
            [
                'id' => 2,
                'name' => 'DataFlow Analytics',
                'logo' => 'https://via.placeholder.com/200x100/059669/FFFFFF?text=DataFlow',
                'description' => 'Advanced data analytics and business intelligence solutions for enterprises worldwide.',
                'website' => 'https://dataflow.com',
                'industry' => 'Data Analytics',
                'location' => 'Bangalore, India',
                'employees' => '300+',
                'founded' => '2015',
                'partnership_since' => '2021',
                'job_openings' => 8,
                'rating' => 4.6
            ],
            [
                'id' => 3,
                'name' => 'CloudFirst Technologies',
                'logo' => 'https://via.placeholder.com/200x100/DC2626/FFFFFF?text=CloudFirst',
                'description' => 'Cloud infrastructure and DevOps solutions for modern businesses.',
                'website' => 'https://cloudfirst.com',
                'industry' => 'Cloud Computing',
                'location' => 'Delhi, India',
                'employees' => '200+',
                'founded' => '2018',
                'partnership_since' => '2023',
                'job_openings' => 12,
                'rating' => 4.7
            ],
            [
                'id' => 4,
                'name' => 'FinTech Innovations',
                'logo' => 'https://via.placeholder.com/200x100/7C3AED/FFFFFF?text=FinTech',
                'description' => 'Revolutionary financial technology solutions and digital banking platforms.',
                'website' => 'https://fintechinnovations.com',
                'industry' => 'Financial Technology',
                'location' => 'Pune, India',
                'employees' => '400+',
                'founded' => '2012',
                'partnership_since' => '2020',
                'job_openings' => 20,
                'rating' => 4.9
            ],
            [
                'id' => 5,
                'name' => 'AI Solutions Hub',
                'logo' => 'https://via.placeholder.com/200x100/EA580C/FFFFFF?text=AI+Hub',
                'description' => 'Artificial Intelligence and Machine Learning solutions for various industries.',
                'website' => 'https://aisolutionshub.com',
                'industry' => 'Artificial Intelligence',
                'location' => 'Hyderabad, India',
                'employees' => '150+',
                'founded' => '2019',
                'partnership_since' => '2022',
                'job_openings' => 10,
                'rating' => 4.5
            ],
            [
                'id' => 6,
                'name' => 'GreenTech Solutions',
                'logo' => 'https://via.placeholder.com/200x100/16A34A/FFFFFF?text=GreenTech',
                'description' => 'Sustainable technology solutions for environmental conservation and green energy.',
                'website' => 'https://greentechsolutions.com',
                'industry' => 'Green Technology',
                'location' => 'Chennai, India',
                'employees' => '250+',
                'founded' => '2016',
                'partnership_since' => '2021',
                'job_openings' => 6,
                'rating' => 4.4
            ],
            [
                'id' => 7,
                'name' => 'CyberSec Pro',
                'logo' => 'https://via.placeholder.com/200x100/0891B2/FFFFFF?text=CyberSec',
                'description' => 'Cybersecurity solutions and digital protection services for organizations.',
                'website' => 'https://cybersecpro.com',
                'industry' => 'Cybersecurity',
                'location' => 'Gurgaon, India',
                'employees' => '180+',
                'founded' => '2017',
                'partnership_since' => '2023',
                'job_openings' => 14,
                'rating' => 4.8
            ],
            [
                'id' => 8,
                'name' => 'MobileFirst Apps',
                'logo' => 'https://via.placeholder.com/200x100/BE185D/FFFFFF?text=MobileFirst',
                'description' => 'Mobile application development and cross-platform solutions.',
                'website' => 'https://mobilefirstapps.com',
                'industry' => 'Mobile Development',
                'location' => 'Kolkata, India',
                'employees' => '120+',
                'founded' => '2020',
                'partnership_since' => '2022',
                'job_openings' => 9,
                'rating' => 4.3
            ]
        ];
    }
}
