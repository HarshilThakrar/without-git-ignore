



<?php $__env->startSection('title'); ?>
    <?php echo e(Settings('site_title') ? Settings('site_title') : 'Infix LMS'); ?> | <?php echo e(__('Our Learners')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <style>
        /* Custom CSS for companies page */
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script>
        var SITEURL = "<?php echo e(route('our-learners')); ?>";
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('mainContent'); ?>

    
    <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['banner' => $frontendContent->companies_page_banner ?? '','title' => 'Kickstart Your Career with Internships.','subTitle' => 'Home/Companies'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Breadcrumb::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $attributes = $__attributesOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__attributesOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $component = $__componentOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__componentOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>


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
    .card .thumb{position:relative;overflow:hidden}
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


</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make(theme('layouts.master'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\sarvakshetra\resources\views/frontend/infixlmstheme/pages/internships.blade.php ENDPATH**/ ?>