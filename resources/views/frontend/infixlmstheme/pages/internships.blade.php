{{-- resources/views/frontend/our-companies.blade.php --}}

@extends(theme('layouts.master'))

@section('title')
    {{ Settings('site_title') ? Settings('site_title') : '' }} | {{ __('Our Learners') }}
@endsection

@section('css')
    <style>
        /* Custom CSS for companies page */
    </style>
@endsection

@section('js')
    <script>
        var SITEURL = "{{ route('our-learners') }}";
        var page = 1;
        load_more(page);

        $(window).scroll(function () {
            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 600) {
                page++;
                load_more(page);
            }
        });

        function load_more(page) {
            $.ajax({
                url: SITEURL + "?page=" + page,
                type: "get",
                datatype: "html",
                beforeSend: function () {
                    $('.ajax-loading').show();
                }
            })
            .done(function (data) {
                if (data.length == 0) {
                    $('.ajax-loading').html("");
                    return;
                }
                $('.ajax-loading').hide();
                $("#results").append(data);
            })
            .fail(function () {
                console.log('No response from server');
            });
        }
    </script>
@endsection

@section('mainContent')

    {{-- Breadcrumb Section --}}
    <x-breadcrumb 
        :banner="$frontendContent->companies_page_banner ?? ''"
        title="Kickstart Your Career with Internships."
        subTitle="Home/Companies"
    />


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Internships – Modern UI</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg: #fdfdfd;
      --panel: #ffffff;
      --muted: #7e8ca0;
      --text: #1a1a1a;
      --brand: #7c5cff;
      --brand-2: #20e3b2;
      --radius: 20px;
      --shadow: 0 10px 30px rgba(0,0,0,.1);
      --shadow-soft: 0 6px 20px rgba(0,0,0,.07);
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,sans-serif;background:var(--bg);color:var(--text)}
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block}
    .container{width:min(1200px,92%);margin:0 auto}

    /* Header */
    .header{position:sticky;top:0;backdrop-filter:saturate(140%) blur(10px);background:#ffffff;border-bottom:1px solid rgba(0,0,0,.08);z-index:50}
    .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0}
    .brand{font-weight:800;font-size:1.2rem;letter-spacing:.3px;color:var(--brand)}
    .navlinks{display:flex;gap:1.2rem;align-items:center}
    .cta{padding:.6rem 1rem;border-radius:12px;background:linear-gradient(90deg,var(--brand),var(--brand-2));color:#fff;font-weight:700}

    /* Hero */
    .hero{padding:72px 0 32px;text-align:center}
    .hero h1{font-size:clamp(32px,4vw,56px);margin:12px 0}
    .lead{font-size:1.1rem;color:var(--muted)}
    .hero button{margin-top:20px;padding:14px 24px;border-radius:14px;border:0;background:linear-gradient(135deg, rgb(242, 169, 75), rgb(252, 99, 10));color:#fff;font-weight:700;cursor:pointer}

    /* Categories */
    .section{padding:40px 0}
    .section h2{font-size:clamp(22px,3vw,34px);margin-bottom:16px}
    .cats{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
    .cat{padding:16px;border-radius:16px;background:#fff;border:1px solid rgba(0,0,0,.08);display:flex;gap:12px;align-items:center;justify-content:center;font-weight:600;color:var(--brand)}

    /* Internship cards */
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .card{background:#fff;border-radius:20px;overflow:hidden;box-shadow:var(--shadow-soft);display:flex;flex-direction:column}
    .card .thumb{position:relative;overflow:hidden;width: 100%;height: 300px;}
    .card .thumb img{width:100%;aspect-ratio:16/9;object-fit:cover;transition:transform .4s ease}
    .card:hover .thumb img{transform:scale(1.06)}
    .card .body{padding:16px}
    .card .body h3{margin:0 0 6px;font-weight:700;font-size:1.05rem}
    .card .body p{color:var(--muted);font-size:.9rem;margin:4px 0}
    .card .footer{padding:16px;border-top:1px solid rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center}
    .card .footer .btn{padding:8px 12px;border-radius:12px;background:linear-gradient(135deg, rgb(242, 169, 75), rgb(252, 99, 10));color:#fff;border:0;font-weight:700;cursor:pointer}

    /* Mentors */
    .mentors{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .mentor{padding:16px;background:#fff;border-radius:18px;text-align:center;box-shadow:var(--shadow-soft)}
    .avatar{width:72px;height:72px;border-radius:20px;margin:0 auto 10px;background:linear-gradient(135deg,var(--brand),var(--brand-2))}

    /* Testimonials */
    .testimonials{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
    .saying{padding:18px;border-radius:18px;background:#fff;border:1px solid rgba(0,0,0,.08);box-shadow:var(--shadow-soft)}

    /* Footer */
    .footer{border-top:1px solid rgba(0,0,0,.08);padding:24px 0;color:var(--muted);text-align:center}

    @media (max-width:1100px){.cats{grid-template-columns:repeat(3,1fr)}.grid{grid-template-columns:repeat(2,1fr)}.mentors{grid-template-columns:repeat(3,1fr)}.testimonials{grid-template-columns:repeat(2,1fr)}}
    @media (max-width:680px){.cats{grid-template-columns:repeat(2,1fr)}.grid{grid-template-columns:1fr}.mentors{grid-template-columns:repeat(2,1fr)}.testimonials{grid-template-columns:1fr}} 
  </style>
</head>
<body>

  

  <section class="hero container">
    <p class="lead"><h2>Find the best internships in tech, design, data & more. Gain real-world experience while you learn.</h2></p>
    <button>Explore Internships</button>
  </section>

  <section class="section container" id="categories">
    <h2>Internship Categories</h2>
    <div class="cats">
      <div class="cat">Web Development</div>
      <div class="cat">Data Science</div>
      <div class="cat">UI/UX Design</div>
      <div class="cat">Marketing</div>
      <div class="cat">Finance</div>
      <div class="cat">Content Writing</div>
    </div>
  </section>

  <section class="section container" id="featured">
    <h2>Featured Internships</h2>
    <div class="grid">
      <div class="card">
        <div class="thumb"><img src="uploads/download (2).png" alt="Company 1"></div>
        <div class="body">
          <h3>Frontend Developer @ ABC Corp</h3>
          <p>Duration: 3 months | Stipend: ₹15,000/month</p>
          <p>Location: Remote | Apply by: 31 Aug</p>
        </div>
        <div class="footer"><button class="btn">Apply</button></div>
      </div>

      <div class="card">
        <div class="thumb"><img src="uploads/ivish.jpg" alt="Company 2"></div>
        <div class="body">
          <h3>Data Analyst Intern @ XYZ Inc</h3>
          <p>Duration: 2 months | Stipend: ₹10,000/month</p>
          <p>Location: On-site | Apply by: 25 Aug</p>
        </div>
        <div class="footer"><button class="btn">Apply</button></div>
      </div>

      <div class="card">
        <div class="thumb"><img src="uploads/office beacon.jpg" alt="Company 3"></div>
        <div class="body">
          <h3>UI/UX Designer @ DesignHub</h3>
          <p>Duration: 3 months | Stipend: ₹12,000/month</p>
          <p>Location: Remote | Apply by: 5 Sep</p>
        </div>
        <div class="footer"><button class="btn">Apply</button></div>
      </div>
    </div>
  </section>

  <section class="section container" id="mentors">
    <h2>Our Mentors</h2>
    <div class="mentors">
      <div class="mentor"><div class="avatar"></div><h4>Rahul Sharma</h4><p>Frontend Lead</p></div>
      <div class="mentor"><div class="avatar"></div><h4>Priya Singh</h4><p>Data Analyst</p></div>
      <div class="mentor"><div class="avatar"></div><h4>Karan Mehta</h4><p>UI/UX Expert</p></div>
      <div class="mentor"><div class="avatar"></div><h4>Neha Gupta</h4><p>Marketing Head</p></div>
    </div>
  </section>

  <section class="section container" id="testimonials">
    <h2>Success Stories</h2>
    <div class="testimonials">
      <div class="saying"><p>“My internship at ABC Corp helped me land a full-time job within 6 months!” – Ankit</p></div>
      <div class="saying"><p>“Amazing learning experience and mentors guided me throughout.” – Sneha</p></div>
      <div class="saying"><p>“Practical projects improved my skills and confidence!” – Rohan</p></div>
    </div>
  </section>


  <section id="why-us" class="py-20 bg-gray-50">
  <div class="container mx-auto max-w-6xl grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
    
    <!-- Text Content -->
    <div>
      <h2 class="text-5xl font-extrabold mb-6">Why Choose <span class="text-blue-600">Sarvakshetra?</span></h2>
      <p class="text-lg text-gray-700 leading-relaxed mb-6">
        Sarvakshetra is more than just a learning platform – it’s a career accelerator.  
        With industry experts, live projects, and placement opportunities,  
        we transform learners into professionals ready for tomorrow.
      </p>
      <ul class="space-y-4 text-left text-lg text-gray-800">
        <li>✅ Industry-Driven Learning</li>
        <li>✅ Mentorship from Experts</li>
        <li>✅ Proven Track Record</li>
      </ul>
    </div>

    <!-- Image -->
    <div>
      <img src="https://source.unsplash.com/600x400/?team,success" alt="Why Us" class="rounded-xl shadow-lg">
    </div>

  </div>
</section>



<section id="benefits" class="py-20 bg-white">
  <div class="container mx-auto max-w-6xl text-center">
    <h2 class="text-5xl font-extrabold mb-10">Exclusive <span class="text-green-600">Benefits</span> for You</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
      
      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?book,learning" class="mx-auto mb-4" alt="Courses">
        <h3 class="text-2xl font-bold mb-2">Structured Courses</h3>
        <p>Step-by-step learning with practical assignments for real-world knowledge.</p>
      </div>

      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?mentor,teacher" class="mx-auto mb-4" alt="Mentorship">
        <h3 class="text-2xl font-bold mb-2">1-on-1 Mentorship</h3>
        <p>Personal sessions with industry mentors to guide your career growth.</p>
      </div>

      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?project,work" class="mx-auto mb-4" alt="Projects">
        <h3 class="text-2xl font-bold mb-2">Live Projects</h3>
        <p>Work on real company projects and build a professional portfolio.</p>
      </div>

      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?community,network" class="mx-auto mb-4" alt="Community">
        <h3 class="text-2xl font-bold mb-2">Community Access</h3>
        <p>Be part of a strong network of learners, mentors, and recruiters.</p>
      </div>

      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?reward,trophy" class="mx-auto mb-4" alt="Rewards">
        <h3 class="text-2xl font-bold mb-2">Contests & Rewards</h3>
        <p>Showcase your skills, win rewards, and get noticed by companies.</p>
      </div>

      <div class="p-6 bg-gray-50 rounded-xl shadow-lg">
        <img src="https://source.unsplash.com/100x100/?job,career" class="mx-auto mb-4" alt="Placement">
        <h3 class="text-2xl font-bold mb-2">Placement Assistance</h3>
        <p>Resume building, mock interviews, and direct job opportunities.</p>
      </div>

    </div>
  </div>
</section>
<section id="earn-with-us" class="py-24 bg-gray-50">
  <div class="container mx-auto max-w-6xl text-center">
    <h2 class="text-5xl font-extrabold mb-8 text-gray-800">How to <span class="text-green-600">Earn With Us</span></h2>
    <p class="text-lg text-gray-700 mb-12 leading-relaxed">
      Sarvakshetra isn’t just about learning – it’s about creating real income opportunities.  
      Here’s how you can leverage our platform to earn while you grow:
    </p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-left">
      
      <!-- Step 1 -->
      <div class="bg-white rounded-xl p-8 shadow hover:shadow-lg transition">
        <img src="https://source.unsplash.com/100x100/?idea,brainstorm" alt="Step 1" class="mb-4 mx-auto">
        <h3 class="text-2xl font-semibold mb-2">1. Join Our Network</h3>
        <p>Create your account and get access to our community of learners, mentors, and companies offering tasks and projects.</p>
      </div>
      
      <!-- Step 2 -->
      <div class="bg-white rounded-xl p-8 shadow hover:shadow-lg transition">
        <img src="https://source.unsplash.com/100x100/?project,work" alt="Step 2" class="mb-4 mx-auto">
        <h3 class="text-2xl font-semibold mb-2">2. Take Projects & Tasks</h3>
        <p>Browse available tasks, internships, or live projects. Apply or participate directly and complete them to earn rewards or stipends.</p>
      </div>
      
      <!-- Step 3 -->
      <div class="bg-white rounded-xl p-8 shadow hover:shadow-lg transition">
        <img src="https://source.unsplash.com/100x100/?money,success" alt="Step 3" class="mb-4 mx-auto">
        <h3 class="text-2xl font-semibold mb-2">3. Get Paid & Grow</h3>
        <p>Receive payments, rewards, or certificates for completed work. Build your portfolio and increase your earning potential.</p>
      </div>

    </div>
    
    <button onclick="openForm()"
            class="mt-12 bg-green-500 text-white px-10 py-4 rounded-full font-bold hover:bg-green-600 transition">
      Get Started 🚀
    </button>
  </div>
</section>



<section id="join-us" class="py-24 bg-cover bg-center text-white text-center" 
         style="background-image: url('https://source.unsplash.com/1600x600/?success,career');">
  <div class="bg-black bg-opacity-70 py-20 px-6 rounded-lg max-w-4xl mx-auto">
    <h2 class="text-5xl font-extrabold mb-6 text-yellow-400 drop-shadow-lg">
      Ready to Start Your Journey?
    </h2>
    <p class="text-lg mb-10 text-gray-200 leading-relaxed">
      Join <span class="font-semibold text-yellow-300">Sarvakshetra</span> today and take the first step towards your dream career.  
      Fill the form, and our team will reach out to guide you personally.
    </p>
    <button onclick="openForm()" 
            class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-bold px-10 py-4 text-lg rounded-full shadow-2xl hover:from-yellow-500 hover:to-orange-600 transition-transform transform hover:scale-105">
      🚀 Join Now
    </button>
  </div>
</section>


<!-- Popup Form -->
<div id="joinForm" class="fixed inset-0 hidden bg-black/30 backdrop-blur-sm flex justify-center items-center z-50">
  <div class="bg-white p-8 rounded-xl w-full max-w-lg shadow-lg relative">
    
    <!-- Heading -->
    <h3 class="text-2xl font-bold mb-6 text-center text-gray-800">Join Sarvakshetra</h3>
    
    <form method="POST" action="/join-us/store" class="space-y-4">
      @csrf
      <!-- Input Fields -->
      <input type="text" name="name" placeholder="Full Name"
             class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" required>
      
      <input type="email" name="email" placeholder="Email Address"
             class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" required>
      
      <input type="text" name="phone" placeholder="Phone Number"
             class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
      
      <textarea name="message" placeholder="Tell us about your interest..." rows="4"
                class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
      
      <!-- Buttons -->
      <div class="space-y-3">
        <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">
          Submit
        </button>
        
        <button type="button" onclick="closeForm()"
                class="w-full bg-gray-100 text-gray-700 py-3 rounded-md font-medium hover:bg-gray-200 transition">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function openForm() {
    document.getElementById('joinForm').classList.remove('hidden');
    document.body.classList.add('overflow-hidden'); // Stop background scroll
  }

  function closeForm() {
    document.getElementById('joinForm').classList.add('hidden');
    document.body.classList.remove('overflow-hidden'); // Enable background scroll
  }
</script>






</body>
</html>
@endsection