@extends(theme('layouts.master'))
@section('title')
    {{Settings('site_title')  ? Settings('site_title')  : 'Sarvakshetra'}} | @lang('frontendmanage.Placement Support')
@endsection

@section('mainContent')
<body class="font-['Poppins'] bg-gray-50 text-gray-800">

  <div class="page-header bg-black py-8 px-5 text-center">
    <h1 class="text-3xl font-semibold m-0 text-white">{{ $title ?? 'Placement Support' }}</h1>
    <p class="mt-2 text-white">{{ $subTitle ?? 'Hire Freelancers, Student Teams, or Industry Experts' }}</p>
  </div>

  <div class="content py-10 px-5 max-w-5xl mx-auto">
    <h2 class="text-2xl font-semibold mb-3 text-black">Post Your Projects & Find the Right Talent</h2>
    <p class="text-base mb-6 leading-relaxed">
      Through Sarvakshetra's placement support system, you can easily connect with skilled individuals and teams ready to take on your project. Whether you're looking for designers, developers, marketers, animators, or researchers — we've got a pool of verified talent trained and ready.
    </p>

    <div class="services grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
      <div class="card bg-white rounded-xl p-sm-3 shadow-md hover:-translate-y-1 transition-transform">
        <h3 class="text-xl font-semibold mt-0 text-black">Design Projects</h3>
        <p class="text-sm">UI/UX, branding, social media creatives, presentations, packaging &amp; more by creative minds.</p>
      </div>
      <div class="card bg-white rounded-xl p-sm-3 shadow-md hover:-translate-y-1 transition-transform">
        <h3 class="text-xl font-semibold mt-0 text-black">Animation Projects</h3>
        <p class="text-sm">2D/3D animation, explainer videos, motion graphics, intros, and reels production.</p>
      </div>
      <div class="card bg-white rounded-xl p-sm-3 shadow-md hover:-translate-y-1 transition-transform">
        <h3 class="text-xl font-semibold mt-0 text-black">Marketing Projects</h3>
        <p class="text-sm">SEO, digital marketing campaigns, email strategies, content marketing, and ads.</p>
      </div>
      <div class="card bg-white rounded-xl p-sm-3 shadow-md hover:-translate-y-1 transition-transform">
        <h3 class="text-xl font-semibold mt-0 text-black">Software Projects</h3>
        <p class="text-sm">Web &amp; app development, backend APIs, automation tools, data analytics & dashboards.</p>
      </div>
    </div>
    
    <div class="cta text-center mt-10">
      <a href="/post-project" class="bg-black text-white py-3 px-7 rounded-md font-semibold no-underline hover:bg-gray-800 transition-colors">
        Post a Project Now
      </a>
    </div>
  </div>

  <div class="container w-[85%] mx-auto overflow-hidden">
    <h2 class="text-center mt-8 text-2xl">Choose Talent Type</h2>
    <div class="options flex justify-between flex-wrap my-8">
      <div class="option-card flex-1 min-w-[280px] m-4 p-6 border border-gray-200 rounded-xl text-center shadow-md hover:-translate-y-1 transition-transform bg-white">
        <h3 class="text-xl text-black mb-2">Freelancers</h3>
        <p class="text-sm text-gray-600">Find independent professionals for short-term projects or specific tasks. Get quick results from skilled individuals.</p>
        <a href="#" class="btn inline-block bg-black text-white py-2 px-5 rounded-md no-underline mt-4 hover:bg-gray-800 transition-colors">
          Browse Freelancers
        </a>
      </div>
      <div class="option-card flex-1 min-w-[280px] m-4 p-6 border border-gray-200 rounded-xl text-center shadow-md hover:-translate-y-1 transition-transform bg-white">
        <h3 class="text-xl text-black mb-2">Student Teams</h3>
        <p class="text-sm text-gray-600">Hire talented student groups looking for real-world experience. Affordable, fresh ideas with dedication.</p>
        <a href="#" class="btn inline-block bg-black text-white py-2 px-5 rounded-md no-underline mt-4 hover:bg-gray-800 transition-colors">
          View Student Teams
        </a>
      </div>
      <div class="option-card flex-1 min-w-[280px] m-4 p-6 border border-gray-200 rounded-xl text-center shadow-md hover:-translate-y-1 transition-transform bg-white">
        <h3 class="text-xl text-black mb-2">Industry Experts</h3>
        <p class="text-sm text-gray-600">Connect with seasoned professionals for complex projects and specialized tasks that need experience.</p>
        <a href="#" class="btn inline-block bg-black text-white py-2 px-5 rounded-md no-underline mt-4 hover:bg-gray-800 transition-colors">
          Find Experts
        </a>
      </div>
    </div>
  </div>
</body>
@endsection