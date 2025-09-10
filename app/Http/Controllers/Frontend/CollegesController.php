<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollegesController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Static page - always use demo data for now
            $colleges = collect($this->getDemoColleges());
            
            // Create a default frontend content object
            $frontendContent = (object) [
                'colleges_page_banner' => null,
                'breadcrumb_page_banner' => null,
                'details' => null,
            ];
            
            return view('frontend.infixlmstheme.pages.colleges', compact('colleges', 'frontendContent'));
            
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
            return abort(500, 'Something went wrong!');
        }
    }

    private function getDemoColleges()
    {
        return [
            [
                'id' => 1,
                'name' => 'Indian Institute of Technology (IIT) Delhi',
                'logo' => 'https://via.placeholder.com/200x100/4F46E5/FFFFFF?text=IIT+Delhi',
                'description' => 'Premier engineering institute offering world-class education in technology and engineering fields.',
                'website' => 'https://iitd.ac.in',
                'type' => 'Engineering',
                'location' => 'New Delhi, India',
                'established' => '1961',
                'accreditation' => 'AICTE, UGC',
                'courses_offered' => 25,
                'rating' => 4.9,
                'fees_range' => '₹2-3 Lakhs/year',
                'admission_open' => true
            ],
            [
                'id' => 2,
                'name' => 'Indian Institute of Management (IIM) Ahmedabad',
                'logo' => 'https://via.placeholder.com/200x100/059669/FFFFFF?text=IIM+Ahmedabad',
                'description' => 'Top-ranked business school providing excellent management education and leadership development.',
                'website' => 'https://iima.ac.in',
                'type' => 'Management',
                'location' => 'Ahmedabad, Gujarat',
                'established' => '1961',
                'accreditation' => 'AACSB, AMBA',
                'courses_offered' => 15,
                'rating' => 4.8,
                'fees_range' => '₹15-20 Lakhs/year',
                'admission_open' => true
            ],
            [
                'id' => 3,
                'name' => 'All India Institute of Medical Sciences (AIIMS)',
                'logo' => 'https://via.placeholder.com/200x100/DC2626/FFFFFF?text=AIIMS',
                'description' => 'Premier medical institute known for excellence in medical education and healthcare.',
                'website' => 'https://aiims.edu',
                'type' => 'Medical',
                'location' => 'New Delhi, India',
                'established' => '1956',
                'accreditation' => 'MCI, NMC',
                'courses_offered' => 20,
                'rating' => 4.9,
                'fees_range' => '₹1-2 Lakhs/year',
                'admission_open' => false
            ],
            [
                'id' => 4,
                'name' => 'National Institute of Technology (NIT) Trichy',
                'logo' => 'https://via.placeholder.com/200x100/7C3AED/FFFFFF?text=NIT+Trichy',
                'description' => 'Leading technical institute offering quality engineering education and research opportunities.',
                'website' => 'https://nitt.edu',
                'type' => 'Engineering',
                'location' => 'Tiruchirappalli, Tamil Nadu',
                'established' => '1964',
                'accreditation' => 'AICTE, UGC',
                'courses_offered' => 18,
                'rating' => 4.7,
                'fees_range' => '₹1.5-2.5 Lakhs/year',
                'admission_open' => true
            ],
            [
                'id' => 5,
                'name' => 'Delhi University (DU)',
                'logo' => 'https://via.placeholder.com/200x100/EA580C/FFFFFF?text=Delhi+University',
                'description' => 'Premier central university offering diverse undergraduate and postgraduate programs.',
                'website' => 'https://du.ac.in',
                'type' => 'General',
                'location' => 'New Delhi, India',
                'established' => '1922',
                'accreditation' => 'UGC, NAAC A++',
                'courses_offered' => 50,
                'rating' => 4.6,
                'fees_range' => '₹50K-1 Lakh/year',
                'admission_open' => true
            ],
            [
                'id' => 6,
                'name' => 'Jawaharlal Nehru University (JNU)',
                'logo' => 'https://via.placeholder.com/200x100/16A34A/FFFFFF?text=JNU',
                'description' => 'Renowned university for social sciences, international studies, and research excellence.',
                'website' => 'https://jnu.ac.in',
                'type' => 'Social Sciences',
                'location' => 'New Delhi, India',
                'established' => '1969',
                'accreditation' => 'UGC, NAAC A++',
                'courses_offered' => 30,
                'rating' => 4.5,
                'fees_range' => '₹30K-80K/year',
                'admission_open' => true
            ],
            [
                'id' => 7,
                'name' => 'Indian Institute of Science (IISc) Bangalore',
                'logo' => 'https://via.placeholder.com/200x100/0891B2/FFFFFF?text=IISc',
                'description' => 'Premier research institute focusing on science, engineering, and technology research.',
                'website' => 'https://iisc.ac.in',
                'type' => 'Research',
                'location' => 'Bangalore, Karnataka',
                'established' => '1909',
                'accreditation' => 'UGC, NAAC A++',
                'courses_offered' => 22,
                'rating' => 4.8,
                'fees_range' => '₹2-4 Lakhs/year',
                'admission_open' => false
            ],
            [
                'id' => 8,
                'name' => 'Tata Institute of Social Sciences (TISS)',
                'logo' => 'https://via.placeholder.com/200x100/BE185D/FFFFFF?text=TISS',
                'description' => 'Leading institute for social work, human resources, and development studies.',
                'website' => 'https://tiss.edu',
                'type' => 'Social Work',
                'location' => 'Mumbai, Maharashtra',
                'established' => '1936',
                'accreditation' => 'UGC, NAAC A+',
                'courses_offered' => 12,
                'rating' => 4.4,
                'fees_range' => '₹1-3 Lakhs/year',
                'admission_open' => true
            ]
        ];
    }
}
