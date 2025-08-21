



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
<?php $component = App\View\Components\Breadcrumb::resolve(['banner' => $frontendContent->companies_page_banner ?? '','title' => 'From knowledge to career.','subTitle' => 'Home/Companies'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Learners – Modern UI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --panel: #10162a;        /* card background */
      --muted: #7e8ca0;        /* secondary text */
      --text: #e6edf6;         /* primary text */
      --brand: #7c5cff;        /* main brand */
      --brand-2: #20e3b2;      /* accent */
      --ring: 0 0 0 4px rgba(124,92,255,.15);
      --radius: 20px;
      --shadow: 0 10px 30px rgba(0,0,0,.35);
      --shadow-soft: 0 6px 20px rgba(0,0,0,.25);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0; font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial; color:var(--muted);
      background:
        radial-gradient(1200px 600px at 90% -10%, rgba(32,227,178,.12), transparent 60%),
        radial-gradient(900px 500px at -10% 10%, rgba(124,92,255,.18), transparent 55%),
        var(--bg);
    }
    a{color:inherit; text-decoration:none}
    img{max-width:100%; display:block}
    .container{width:min(1200px, 92%); margin-inline:auto}
    .pill{display:inline-flex; gap:.5rem; align-items:center; padding:.4rem .75rem; border-radius:999px; background:rgba(124,92,255,.15); color:#000; font-weight:600; font-size:.85rem; letter-spacing:.2px}
    /* Header */
    .header{position:sticky; top:0; z-index:50; backdrop-filter:saturate(140%) blur(10px); background:linear-gradient(180deg, rgba(11,16,32,.85), rgba(11,16,32,.65)); border-bottom:1px solid rgba(255,255,255,.06)}
    .nav{display:flex; align-items:center; justify-content:space-between; padding:14px 0}
    .brand{display:flex; align-items:center; gap:.65rem; font-weight:800; letter-spacing:.3px}
    .logo{width:36px; height:36px; border-radius:12px; background:conic-gradient(from 120deg, var(--brand), var(--brand-2)); box-shadow:0 10px 20px rgba(124,92,255,.35)}
    .navlinks{display:flex; gap:1.2rem; align-items:center}
    .navlinks a{opacity:.9}
    .cta{padding:.6rem 1rem; border-radius:12px; background:linear-gradient(90deg, var(--brand), var(--brand-2)); color:#07121c; font-weight:700; box-shadow:var(--shadow)}
    .cta:hover{transform:translateY(-1px)}

    /* Hero */
    .hero{padding:72px 0 32px}
    .hero-grid{display:grid; grid-template-columns:1.3fr .9fr; gap:36px}
    .hero h1{font-size:clamp(32px, 4vw, 56px); line-height:1.05; margin:12px 0 12px}
    .lead{font-size:1.1rem; color:var(--muted)}
    .hero-card{background:linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03)); border:1px solid rgba(255,255,255,.08); border-radius:var(--radius); padding:22px; box-shadow:var(--shadow-soft)}
    .search{display:flex; gap:10px; margin-top:22px}
    .search input{flex:1; padding:14px 16px; border-radius:14px; border:2px solid rgba(11,11,14,0.1); background:#fdfdfd; color:var(--text); outline:none}
    .search input:focus{box-shadow:var(--ring); border-color:rgba(124,92,255,.5)}
    .search button{padding:14px 18px; border-radius:14px; border:0; font-weight:700; background:linear-gradient(135deg, rgb(242, 169, 75), rgb(252, 99, 10));; color:#07121c}
    .hero-stats{display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-top:18px}
    .stat{background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:16px}
    .stat h3{margin:2px 0 6px; font-size:1.3rem}
    .spark{width:10px; height:10px; border-radius:3px; background:linear-gradient(180deg, var(--brand), var(--brand-2)); display:inline-block; box-shadow:0 0 0 3px rgba(124,92,255,.25)}
    .hero-art{position:relative}
    .blob{position:absolute; inset:auto 0 0 auto; width:86%; aspect-ratio:1/1; border-radius:32px; background:linear-gradient(135deg, rgba(124,92,255,.25), rgba(32,227,178,.25)); filter:blur(30px); transform:translate(6%, -6%);}
    .preview{position:relative; border-radius:24px; overflow:hidden; border:1px solid rgba(255,255,255,.1); background:linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); box-shadow:var(--shadow);}
    .preview img{aspect-ratio: 16 / 10; object-fit:cover}
    .ribbon{position:absolute; top:14px; left:14px}

    /* Section headings */
    .section{padding:40px 0}
    .section h2{font-size:clamp(22px,3vw,34px); margin:0 0 16px}
    .sub{color:var(--muted)}

    /* Categories */
    .cats{display:grid; grid-template-columns:repeat(6,1fr); gap:14px}
    .cat{padding:16px; border-radius:16px; background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02)); border:1px solid rgba(255,255,255,.08); box-shadow:var(--shadow-soft); display:flex; gap:12px; align-items:center}
    .ico{width:36px; height:36px; border-radius:12px; background:linear-gradient(135deg, var(--brand), var(--brand-2)); display:grid; place-items:center}
    .ico svg{width:18px; height:18px; fill:#07121c}

    /* Course grid */
    .grid{display:grid; grid-template-columns:repeat(3, 1fr); gap:18px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02)); border:1px solid rgba(255,255,255,.08); border-radius:20px; overflow:hidden; box-shadow:var(--shadow-soft); display:flex; flex-direction:column}
    .card .thumb{position:relative; overflow:hidden}
    .card .thumb img{width:100%; aspect-ratio:16/9; object-fit:cover; transition:transform .4s ease}
    .card:hover .thumb img{transform:scale(1.06)}
    .badge{position:absolute; bottom:10px; left:10px; background:rgba(11,16,32,.75); border:1px solid rgba(255,255,255,.15); color:#dfe7ff; padding:6px 10px; border-radius:999px; font-size:.8rem}
    .card .body{padding:16px}
    .title{font-weight:700; font-size:1.05rem; margin:0 0 6px}
    .meta{display:flex; gap:12px; align-items:center; color:var(--muted); font-size:.9rem}
    .tags{display:flex; flex-wrap:wrap; gap:8px; margin-top:10px}
    .tag{padding:6px 10px; border-radius:999px; border:1px dashed rgba(255,255,255,.18); color:#cfe9ff; background:rgba(32,227,178,.08)}
    .card .footer{display:flex; align-items:center; justify-content:space-between; gap:10px; padding:16px; border-top:1px solid rgba(255,255,255,.06)}
    .price{font-weight:800}
    .btn{padding:10px 14px; border-radius:12px; background:linear-gradient(90deg, var(--brand), var(--brand-2)); color:#07121c; font-weight:800; border:0}

    /* Mentors */
    .mentors{display:grid; grid-template-columns:repeat(4,1fr); gap:16px}
    .mentor{padding:16px; background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02)); border:1px solid rgba(255,255,255,.08); border-radius:18px; text-align:center}
    .avatar{width:72px; height:72px; border-radius:20px; margin:0 auto 10px; background:linear-gradient(135deg, var(--brand), var(--brand-2))}

    /* Testimonials */
    .testimonials{display:grid; grid-template-columns:repeat(3,1fr); gap:16px}
    .saying{padding:18px; border-radius:18px; background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02)); border:1px solid rgba(255,255,255,.08)}
    .saying p{color:var(--muted)}

    strong{
        color: var(--muted);
    }

    /* CTA */
    .cta-box{display:grid; grid-template-columns:1.6fr .4fr; gap:16px; align-items:center; background:linear-gradient(135deg, rgba(124,92,255,.25), rgba(32,227,178,.25)); border:1px solid rgba(255,255,255,.12); border-radius:24px; padding:24px}

    /* Footer */
    .footer{border-top:1px solid rgba(255,255,255,.06); padding:24px 0; color:var(--muted)}

    /* Responsive */
    @media (max-width: 1100px){
      .hero-grid{grid-template-columns:1fr}
      .cats{grid-template-columns:repeat(3,1fr)}
      .grid{grid-template-columns:repeat(2,1fr)}
      .mentors{grid-template-columns:repeat(3,1fr)}
      .cta-box{grid-template-columns:1fr}
    }
    @media (max-width: 680px){
      .cats{grid-template-columns:repeat(2,1fr)}
      .grid{grid-template-columns:1fr}
      .mentors{grid-template-columns:repeat(2,1fr)}
      .testimonials{grid-template-columns:1fr}
      .hero{padding:56px 0 20px}
      .hero-stats{grid-template-columns:1fr 1fr}
      .navlinks{display:none}
    }
  </style>
</head>
<body>

  <!-- Hero -->
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="pill"><span class="spark"></span> New: Live Projects & Internships</span>
        <h1>Upskill fast with project‑based learning.</h1>
        <p class="lead">Bite‑sized lessons, hands‑on tasks, and mentor feedback. Learn skills that get you hired.</p>
        <div class="hero-card">
          <div class="search">
            <input type="text" placeholder="Search courses… (e.g., Laravel, React, UI/UX)" aria-label="Search courses">
            <button>Search</button>
          </div>
          <div class="hero-stats">
            <div class="stat">
              <div class="sub">Courses</div>
              <h3>250+</h3>
              <div class="sub">Tech • Design • Business</div>
            </div>
            <div class="stat">
              <div class="sub">Learners</div>
              <h3>40k+</h3>
              <div class="sub">trusted worldwide</div>
            </div>
            <div class="stat">
              <div class="sub">Mentors</div>
              <h3>120+</h3>
              <div class="sub">industry experts</div>
            </div>
          </div>
        </div>
      </div>
      <div class="hero-art">
        <div class="blob" aria-hidden="true"></div>
        <div class="preview">
          <span class="ribbon pill">Learning Path</span>
          <img src="https://images.unsplash.com/photo-1516387938699-a93567ec168e?q=80&w=1600&auto=format&fit=crop" alt="Students learning online" />
        </div>
      </div>
    </div>
  </section>

  <!-- Categories -->
  <section class="section">
    <div class="container">
        <h2>Popular Categories</h2>
        <p class="sub">Pick a track and start learning today.</p>
        <div class="cats">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $name = json_decode($category->name);
                $icon = json_decode($category->icon_svg);       // decode SVG JSON
                $desc = json_decode($category->description);    // decode description JSON
              ?>
                <a class="cat" href="#">
                    <img src="<?php echo e(asset('' . $category->image)); ?>" alt="<?php echo e($category->name); ?>" class="ico" aria-hidden="true">
                    <div>
                        <strong><?php echo e(json_decode($category->name)->en ?? 'No Name'); ?></strong>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


  <!-- Featured Courses -->
  <section id="courses" class="section">
    <div class="container">
      <h2>Featured Courses</h2>
      <p class="sub">Hand‑picked by our mentors for fast progress.</p>
      <div class="grid">
        <!-- Card 1 -->
        <article class="card">
          <div class="thumb">
            <img src="uploads/download.png" alt="Laravel course preview">
            <span class="badge">Beginner • 12h</span>
          </div>
          <div class="body">
            <h3 class="title">Laravel from Zero to Hero</h3>
            <div class="meta">
              <span>4.8 ★</span>
              <span>12k learners</span>
            </div>
            <div class="tags">
              <span class="tag">PHP</span>
              <span class="tag">REST API</span>
              <span class="tag">MySQL</span>
            </div>
          </div>
          <div class="footer">
            <span class="price">₹999</span>
            <button class="btn">Enroll</button>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="card">
          <div class="thumb">
            <img src="uploads/images.png" alt="React course preview">
            <span class="badge">Intermediate • 18h</span>
          </div>
          <div class="body">
            <h3 class="title">Modern React + Hooks</h3>
            <div class="meta">
              <span>4.7 ★</span>
              <span>9k learners</span>
            </div>
            <div class="tags">
              <span class="tag">React</span>
              <span class="tag">Vite</span>
              <span class="tag">Routing</span>
            </div>
          </div>
          <div class="footer">
            <span class="price">₹1199</span>
            <button class="btn">Enroll</button>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="card">
          <div class="thumb">
            <img src="uploads/download (1).png" alt="UI/UX course preview">
            <span class="badge">Beginner • 8h</span>
          </div>
          <div class="body">
            <h3 class="title">Practical UI/UX with Figma</h3>
            <div class="meta">
              <span>4.9 ★</span>
              <span>6k learners</span>
            </div>
            <div class="tags">
              <span class="tag">Figma</span>
              <span class="tag">Wireframes</span>
              <span class="tag">Design System</span>
            </div>
          </div>
          <div class="footer">
            <span class="price">₹899</span>
            <button class="btn">Enroll</button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Mentors -->
  <section id="mentors" class="section">
    <div class="container">
      <h2>Meet the Mentors</h2>
      <p class="sub">Learn from people building real products.</p>
      <div class="mentors">
        <div class="mentor">
          <div class="avatar"></div>
          <strong>Ananya Gupta</strong>
          <div class="sub">Sr. Frontend, FinTech</div>
        </div>
        <div class="mentor">
          <div class="avatar"></div>
          <strong>Rahul Verma</strong>
          <div class="sub">Backend @ SaaS</div>
        </div>
        <div class="mentor">
          <div class="avatar"></div>
          <strong>Sneha Iyer</strong>
          <div class="sub">UX Lead</div>
        </div>
        <div class="mentor">
          <div class="avatar"></div>
          <strong>Arjun Mehta</strong>
          <div class="sub">Cloud & DevOps</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section id="reviews" class="section">
    <div class="container">
      <h2>Learners Love Us</h2>
      <p class="sub">Real stories from our community.</p>
      <div class="testimonials">
        <div class="saying">
          <p>“The projects helped me crack my first internship. The feedback cycles are 🔥.”</p>
          <div class="sub">— Priya, CS Undergrad</div>
        </div>
        <div class="saying">
          <p>“Short, practical lessons. Built a full‑stack app in 3 weeks.”</p>
          <div class="sub">— Karan, Full‑stack Learner</div>
        </div>
        <div class="saying">
          <p>“Best UI/UX course I've taken. Loved the design system module.”</p>
          <div class="sub">— Riya, Product Designer</div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section id="join" class="section">
    <div class="container">
      <div class="cta-box">
        <div>
          <h2>Start learning today — it’s free to join</h2>
          <p class="sub">Create your account, choose a track, and unlock your first project now.</p>
        </div>
        <div style="text-align:right">
          <a class="cta" href="#">Create Account</a>
        </div>
      </div>
    </div>
  </section>
</body>
</html>


<?php $__env->stopSection(); ?>

<?php echo $__env->make(theme('layouts.master'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\sarvakshetra\resources\views/frontend/infixlmstheme/pages/Our-Learners.blade.php ENDPATH**/ ?>