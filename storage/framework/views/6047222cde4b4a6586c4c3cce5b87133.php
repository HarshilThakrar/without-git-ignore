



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
<?php $component = App\View\Components\Breadcrumb::resolve(['banner' => $frontendContent->companies_page_banner ?? '','title' => 'Skills that Build Careers.','subTitle' => trans('frontend.Jobs')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
  <title>Job Portal – Intern & Jobs</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#fdfdfd;
      --panel:#ffffff;
      --muted:#7e8ca0;
      --text:#1a1a1a;
      --brand:#7c5cff;
      --brand-2:#20e3b2;
      --radius:12px;
      --shadow:0 10px 30px rgba(0,0,0,.1);
      --shadow-soft:0 6px 20px rgba(0,0,0,.07);
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,sans-serif;background:var(--bg);color:var(--text)}
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block}
    .container{width:min(1200px,92%);margin:0 auto;padding:0 12px}

    /* Header */
    .header{position:sticky;top:0;backdrop-filter:saturate(140%) blur(10px);background:#fff;border-bottom:1px solid rgba(0,0,0,.08);z-index:50}
    .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0}
    .brand{font-weight:800;font-size:1.3rem;color:var(--brand)}
    .navlinks{display:flex;gap:1.2rem;align-items:center}
    .cta{padding:.6rem 1rem;border-radius:12px;background:linear-gradient(90deg,var(--brand),var(--brand-2));color:#fff;font-weight:700}

    /* Hero / Search */
    .hero{padding:40px 0;text-align:center}
    .hero h1{font-size:clamp(28px,4vw,48px);margin:12px 0}
    .search-bar{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;justify-content:center}
    .search-bar input, .search-bar select{padding:12px 16px;border-radius:12px;border:1px solid rgba(0,0,0,.12);outline:none;flex:1;min-width:180px}
    .search-bar button{padding:12px 20px;border-radius:12px;border:0;background:linear-gradient(135deg, rgb(242, 169, 75), rgb(252, 99, 10));color:#fff;font-weight:700;cursor:pointer}

    /* Filters & Grid */
    .section{padding:40px 0}
    .section h2{font-size:clamp(22px,3vw,32px);margin-bottom:16px}
    .jobs-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .job-card{background:var(--panel);border-radius:var(--radius);box-shadow:var(--shadow-soft);overflow:hidden;display:flex;flex-direction:column;transition:transform .3s ease}
    .job-card:hover{transform:translateY(-4px)}
    .job-card .top{padding:16px;display:flex;align-items:center;gap:12px}
    .job-card .top img{width:48px;height:48px;border-radius:10px;object-fit:cover}
    .job-card .top .info h3{margin:0;font-size:1.05rem;font-weight:700}
    .job-card .top .info p{margin:2px 0;color:var(--muted);font-size:.88rem}
    .job-card .body{padding:0 16px 16px;display:flex;flex-wrap:wrap;gap:6px}
    .job-card .body .tag{padding:4px 10px;border-radius:999px;background:rgba(124,92,255,.08);color:var(--brand);font-size:.78rem;font-weight:600}
    .job-card .footer{margin-top:auto;padding:12px 16px;border-top:1px solid rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center}
    .job-card .footer .btn{padding:6px 10px;border-radius:12px;background:linear-gradient(135deg, rgb(242, 169, 75), rgb(252, 99, 10));color:#fff;font-weight:700;border:0;cursor:pointer}

    /* Pagination */
    .pagination{display:flex;gap:8px;justify-content:center;margin-top:32px}
    .pagination button{padding:6px 12px;border-radius:10px;border:1px solid rgba(0,0,0,.1);background:#fff;cursor:pointer}

    @media(max-width:1100px){.jobs-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:680px){.jobs-grid{grid-template-columns:1fr}.search-bar{flex-direction:column;align-items:center}}
  </style>
</head>
<body>
  <section class="hero container">
    <h1>Find Your Perfect Internship or Job</h1>
    <div class="search-bar">
      <input type="text" placeholder="Search by title, skills, company" name="search" id="search">
      <select name="category" id="category">
        <option value="all">All Categories</option>
        <option value="tech">Tech</option>
        <option value="design">Design</option>
        <option value="marketing">Marketing</option>
      </select>
      <select name="location" id="location">
        <option value="all">All Locations</option>
        <option value="remote">Remote</option>
        <option value="onsite">On-site</option>
      </select>
      <button>Search</button>
    </div>
  </section>

  <section class="section container" id="jobs">
    <h2>Featured Opportunities</h2>
    <div class="jobs-grid">
      <div class="job-card">
        <div class="top">
          <img src="uploads/download (2).png" alt="Company 1">
          <div class="info">
            <h3>Frontend Developer @ ABC Corp</h3>
            <p>Remote | ₹15,000/month | 3 Months</p>
          </div>
        </div>
        
        <div class="footer">
          <span>Apply by: 31 Aug</span>
          <button class="btn">Apply</button>
        </div>
      </div>

      <div class="job-card">
        <div class="top">
          <img src="uploads/ivish.jpg" alt="Company 2">
          <div class="info">
            <h3>Data Analyst Intern @ XYZ Inc</h3>
            <p>On-site | ₹12,000/month | 2 Months</p>
          </div>
        </div>
        <div class="footer">
          <span>Apply by: 25 Aug</span>
          <button class="btn">Apply</button>
        </div>
      </div>

      <div class="job-card">
        <div class="top">
          <img src="uploads/office beacon.jpg" alt="Company 3">
          <div class="info">
            <h3>UI/UX Designer @ DesignHub</h3>
            <p>Remote | ₹12,000/month | 3 Months</p>
          </div>
        </div>
       
        <div class="footer">
          <span>Apply by: 5 Sep</span>
          <button class="btn">Apply</button>
        </div>
      </div>
    </div>

    <div class="pagination">
      <button>&laquo;</button>
      <button>1</button>
      <button>2</button>
      <button>3</button>
      <button>&raquo;</button>
    </div>
  </section>
</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make(theme('layouts.master'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\sarvakshetra\resources\views/frontend/infixlmstheme/pages/jobs.blade.php ENDPATH**/ ?>