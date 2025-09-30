@extends('layouts.app')

@section('title', 'Rozmeen | Home')

@section('content')
<!-- Google Fonts & AOS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>

<!-- SnapFolio Style Sidebar + Main -->
<!-- Top Black Stripe -->
<!-- Top Black Stripe -->
<div class="top-stripe w-100 text-center d-flex align-items-center justify-content-center position-fixed" style="top: 0; left: 0;">
    <h5 class="mb-0 text-gold fw-bold"><i class="bi bi-stars me-2"></i>Rozmeen Ali Portfolio</h5>
</div>
<div class="d-flex">
    <!-- Sidebar (only on homepage) -->
    <aside class="sidebar p-4 d-none d-md-flex flex-column justify-content-between position-fixed" style="width: 220px; height: 100vh; left: 0; top: 0; background-color: #000; color: #fff; font-family: 'Poppins', sans-serif; z-index: 1030;">
        <div>
            <h4 class="fw-bold mb-4 text-gold">Rozmeen<span style="color:#bfa26f">-CS</span></h4>
            <nav class="nav flex-column">
                <a href="#" class="nav-link text-white mb-2"><i class="bi bi-house me-2"></i>Home</a>
                <a href="#about" class="nav-link text-white mb-2"><i class="bi bi-person me-2"></i>About</a>
                <a href="#portfolio" class="nav-link text-white mb-2"><i class="bi bi-grid me-2"></i>Portfolio</a>
                <a href="#services" class="nav-link text-white mb-2"><i class="bi bi-briefcase me-2"></i>Services</a>
                <a href="#contact" class="nav-link text-white mb-2"><i class="bi bi-envelope me-2"></i>Contact</a>
				<a href="{{ route('login') }}" class="nav-link text-white mb-2">
    <i class="bi bi-lock-fill me-2"></i>Admin Panel
</a>
            </nav>
        </div>
        
    </aside>

    <!-- Main Content -->
    <main class="w-100" style="margin-left: 240px; background-color: #fff; min-height: 100vh; font-family: 'Montserrat', sans-serif; padding: 40px 30px;">
        <section class="hero d-flex align-items-center justify-content-between flex-wrap-reverse gap-5" data-aos="fade-up">
            <div class="hero-text ps-md-5" style="max-width: 600px;">
                <h1 class="display-5 fw-bold" data-aos="fade-right" data-aos-delay="100" style="color: #bfa26f;">Rozmeen Ali</h1>
                <h4 class="text-muted mb-3" data-aos="fade-right" data-aos-delay="200">I'm a <span id="typewriter" class="typewriter-text" style="color:#bfa26f"></span><span class="cursor">|</span></h4>
                <p class="text-dark" data-aos="fade-right" data-aos-delay="300"> I’m a Full-Stack Web Developer specializing in Laravel, WordPress, WooCommerce, Shopify, Wix, and API integrations. I create custom websites and applications that are fast, secure, and user-friendly.
</P>
<p><b> ✅ Why hire me?</b> </p>

<p> <ul> <li> Clean & scalable code </li> <li> Modern & responsive designs </li>
<li> E-commerce & custom solutions that actually convert</li>
<li> On-time delivery & dedicated support </li></p>

<p> <b>If you need a professional website or a custom web application that helps your business grow, I’m here to turn your ideas into reality 🚀</b></p>
                <div class="d-flex gap-3 mt-4" data-aos="fade-up" data-aos-delay="400">
                    <a href="https://linkedin.com/in/rozmeen-ali-butt-62b573357" target="_blank" class="btn btn-dark px-4">LinkedIn</a>
                    <a href="https://github.com/rozmeenali-CS" target="_blank" class="btn btn-outline-dark px-4">GitHub</a>
                </div>
            </div>
            <div class="hero-img pe-md-5" data-aos="zoom-in">
                <img src="{{ asset('images/12.png') }}" alt="Rozmeen" class="rounded shadow-lg" style="width: 480px; border-radius: 20px;">
            </div>
        </section>
    </main>
</div>

<!-- AOS Animation Script -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
<section id="about" class="about-section py-5" style="background-color: #111;  ">
    <div class="container d-flex flex-wrap justify-content-between align-items-center text-white" data-aos="fade-up">
        <div class="about-img" style="flex: 1 1 300px;">
            <img src="{{ asset('images/rozmeen.png') }}" alt="Rozmeen" 
     class="rounded-circle shadow-lg"
     style="width: 180px; height: 180px; object-fit: cover; border: 5px solid #bfa26f; background-color: #000;margin-left: 250px;">
        </div>

        <div class="about-content ps-md-5 pt-4 pt-md-0" style="flex: 1 1 500px;">
            <h2 class="fw-bold text-gold mb-3">About Me</h2>
            <p class="mb-4 text-light" style="line-height: 1.8;">
                I'm Rozmeen Ali, a passionate Laravel Developer from Lahore, Pakistan.  
                I specialize in building modern web applications using PHP, Laravel, MySQL, and JavaScript.  
                With a strong grasp on backend logic and frontend aesthetics, I love turning ideas into real digital solutions.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-danger text-white fw-bold px-3 py-2">Laravel</span>
                <span class="badge bg-light text-dark fw-bold px-3 py-2">PHP</span>
                <span class="badge bg-success text-white fw-bold px-3 py-2">MySQL</span>
                <span class="badge bg-primary text-white fw-bold px-3 py-2">JavaScript</span>
                <span class="badge bg-danger text-white fw-bold px-3 py-2">Bootstrap</span>
				<span class="badge bg-warning text-dark fw-bold px-3 py-2">WordPress</span>
				<span class="badge bg-light text-dark fw-bold px-3 py-2">WooCommerce</span>
				<span class="badge bg-success text-white fw-bold px-3 py-2">Wix portfolios </span>
				<span class="badge bg-primary text-white fw-bold px-3 py-2">Shopify Stores</span>
            </div>
        </div>
    </div>
</section>


<section id="skills" class="py-5" style="margin-left: 250px;">
    <div class="container">
        <div class="card shadow-lg p-5 bg-dark text-white rounded-4" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="text-center fw-bold mb-4 text-warning">Skills</h2>

            @php
                $skills = [
                    ['name' => 'Laravel', 'level' => 95],
                    ['name' => 'PHP', 'level' => 90],
                    ['name' => 'JavaScript', 'level' => 85],
                    ['name' => 'MySQL', 'level' => 92],
                    ['name' => 'Bootstrap', 'level' => 88],
                    ['name' => 'GitHub', 'level' => 90],
                    ['name' => 'Shopify', 'level' => 80],
                    ['name' => 'React.js', 'level' => 75],
                ];
            @endphp

            @foreach ($skills as $index => $skill)
                <div class="mb-4" data-aos="fade-right" data-aos-delay="{{ $index * 100 }}">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold text-light">{{ $skill['name'] }}</span>
                        <span class="text-light">{{ $skill['level'] }}%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 12px;">
                        <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated"
                             role="progressbar"
                             style="width: {{ $skill['level'] }}%;" aria-valuenow="{{ $skill['level'] }}"
                             aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>


<section id="info-section" class="py-5" style="background-color: #fdfdfd; position: relative; min-height: 900px;">
    <div class="container">

        {{-- Card 1 - Profile, Summary, Contact, Skills --}}
        <div class="position-absolute" style="margin-left: 150px; width: 400px;">
            <div style="background:url('/images/u.jpg')" class="card shadow-lg rounded-4 p-4 border-0" data-aos="fade-right">
                {{-- Image --}}
				
                <div class="text-center mb-3">
				
                    <img src="{{ asset('images/b.jpg') }}" alt="Rozmeen" class="rounded mb-3 shadow" style="width: 120px; height: 120px; margin-left: -10px;object-fit: cover;">
                </div>

                {{-- Professional Summary --}}
                <h4 class="fw-bold mb-2 text-success">Professional Summary</h4>
                <p class="fw-bold mb-2 text-dark">
                    Self-driven and adaptable developer with experience in Laravel, PHP, MySQL, front-end tools, and project coordination. Passionate about delivering high-quality and scalable solutions.
                </p>

                {{-- Contact Info --}}
                <h4 class="fw-bold text-success mt-4 mb-2">Contact Information</h4>
                <ul class="list-unstyled small text-dark">
                    <li><strong>Email:</strong> rozmeen@example.com</li>
                    <li><strong>WhatsApp:</strong> 03104797276</li>
                    <li><strong>LinkedIn:</strong> <a href="https://www.linkedin.com/in/rozmeen-ali-butt-62b573357" target="_blank" class="text-primary">View Profile</a></li>
                    <li><strong>GitHub:</strong> <a href="https://github.com/rozmeenali-CS" target="_blank" class="text-primary">rozmeenali-CS</a></li>
                    <li><strong>Fiverr:</strong> <a href="https://www.fiverr.com/sellers/rozmeen4" target="_blank"class="text-primary">rozmeen4</a></li>
                </ul>

                {{-- Technical Skills --}}
                <h4 class="fw-bold text-success mt-4 mb-2">Technical Skills</h4>
                @php
                    $skills = [
                        ['label' => 'Web Development', 'value' => 95],
                        ['label' => 'UI/UX Design', 'value' => 85],
                        ['label' => 'Laravel / PHP Developer', 'value' => 95],
                        ['label' => 'Project Management', 'value' => 88],
                    ];
                @endphp

                @foreach($skills as $skill)
                    <p class="mb-1 mt-3 fw-semibold text-dark">{{ $skill['label'] }} <span class="float-end">{{ $skill['value'] }}%</span></p>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $skill['value'] }}%;" aria-valuenow="{{ $skill['value'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Card 2 - Experience, Education, Certifications --}}
        <div class="position-absolute" style="margin-left: 600px; width: 600px;">
            <div class="card shadow-lg rounded-4 p-4 border-0" data-aos="fade-left" style="background:url('/images/u.jpg')">

                {{-- Resume Heading --}}
                <h1 class="fw-bold text-primary mb-3" style="margin-left:170px;">Resume</h1>

                {{-- Experience --}}
                <h4 class="fw-bold text-success mt-3 mb-2">Professional Experience</h4>
                <ul class="timeline list-unstyled text-dark">
                    <li><strong>Computer Operator & Data Analyst</strong> — World Learning (Jan 2021 - Apr 2022)</li>
                    <li><strong>Professor of Programming</strong> — AMA Foundation (Sep 2020 - Aug 2022)</li>
                    <li><strong>Laravel Intern</strong> — Codveda (Dec 2022 - Aug 2023)</li>
                    <li><strong>Project Mgmt Intern</strong> — Skills4U (June 2025 - Present)</li>
                </ul>

                {{-- Education --}}
                <h4 class="fw-bold text-success mt-4 mb-2">Education</h4>
                <ul class="list-unstyled small">
                    <li><strong>BSCS</strong> — SMI University (2017–2020)</li>
                    <li><strong>Intermediate</strong> — K.M.A College (2014–2016)</li>
                    <li><strong>Matric</strong> — White Rose School (2012–2013)</li>
                </ul>

                {{-- Certifications --}}
                <h4 class="fw-bold text-success mt-4 mb-2">Certifications</h4>
                <ul class="list-unstyled small">
                    <li>🏆 Best Performance Award – Academy of Excellence – 2014</li>
                    <li>🏅 Sports Gala Winner – SMIU – 2018</li>
                </ul>

                {{-- Download Button --}}
                <div class="text-center mt-4">
                    <a href="{{ asset('files/Rozmeenali_CS_CV.pdf') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold" download>
                        Download Resume
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>

<section id="portfolio" class="py-5 video-bg" style="margin-bottom: 60px;">
    <!-- Background Video -->
    <video autoplay muted loop playsinline class="bg-video">
        <source src="{{ asset('images/o.mp4') }}" type="video/mp4">
        <!-- optional fallback image -->
    </video>
    <div class="video-overlay"></div>

    <div class="container position-relative" style="margin-left:220px;">
        <h2 class="fw-bold text-center mb-4 text-warning">Latest Projects</h2>
        <div class="row">
            @foreach ($projects as $project)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4" style="overflow: hidden;">
                        <img src="{{ asset('storage/' . $project->image) }}" 
                             class="card-img-top" 
                             alt="{{ $project->title }}" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="card-title fw-bold mb-2">{{ $project->title }}</h6>
                            <a href="{{ route('project.detail', $project->title) }}" class="btn btn-primary">View Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('projects.all') }}" class="btn btn-outline-warning px-4 fw-bold rounded-pill">View All Projects</a>
        </div>
    </div>
</section>



<section style="background:url('/images/u.jpg'); margin-left: 210px;" id="services" class="py-5">
    <div class="container" >
        <h2 class="fw-bold text-center mb-4 text-dark">Latest Services</h2>
        <div class="row">
            @foreach ($latestGigs as $gig)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4" style="overflow: hidden;">
                        <img src="{{ asset('storage/' . $gig->image) }}" class="card-img-top" alt="{{ $gig->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="card-title fw-bold mb-2">{{ $gig->title }}</h6>
                            <a href="{{ $gig->link }}" target="_blank" class="btn btn-sm btn-warning rounded-pill px-3">View on Fiverr</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('gigs.all') }}" class="btn btn-outline-dark px-4 fw-bold rounded-pill">View All Services</a>
        </div>
    </div>
</section>





@if($blog)
<div class="card mt-5 shadow-lg border-0 rounded-4 overflow-hidden" 
     style="width: 900px; height: 400px; margin-left: 250px; transition: transform 0.3s ease;" 
     onmouseover="this.style.transform='scale(1.02)'" 
     onmouseout="this.style.transform='scale(1)'">
    
    <img src="{{ asset('storage/' . $blog->image1) }}" 
         class="card-img-top" 
         alt="{{ $blog->title }}" 
         style="height: 220px; object-fit: cover;">

    <div class="card-body">
        <h3 class="card-title fw-bold text-primary">{{ $blog->title }}</h3>
        <a href="{{ route('blogs.show', $blog->title) }}" 
           class="btn btn-dark mt-3 rounded-pill px-4 py-2">
            Continue Reading →
        </a>
    </div>
</div>
@endif

<div class="text-center mt-4" style="margin-left: 250px;">
    <a href="{{ route('blogs.all') }}" 
       class="btn btn-outline-warning px-4 fw-semibold rounded-pill shadow-sm">
        View All Blogs
    </a>
</div>







<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #f8f9fa;
    }
    .navbar {
        display: none !important;
    }
    .sidebar .nav-link:hover {
        background: #1a1a1a;
        border-radius: 10px;
        padding-left: 12px;
    }
    .btn {
        border-radius: 30px;
        font-weight: 600;
        transition: 0.3s ease;
    }
    .btn:hover {
        transform: translateY(-2px);
    }
    .text-gold {
        color: #bfa26f;
    }
    @media (max-width: 768px) {
        .sidebar {
            display: none !important;
        }
        main {
            margin-left: 0 !important;
            padding: 20px;
        }
    }
	.typewriter-text {
  color: #bfa26f;
  font-weight: 600;
}

.cursor {
  display: inline-block;
  color: #bfa26f;
  animation: blink 0.7s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0; }
}
.top-stripe {
    background-color: #000;
    height: 70px;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-size: 1.1rem;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 999;
}
.text-gold {
    color: #bfa26f;
}
#info-section .card {
    background: #ffffff;
    transition: all 0.3s ease;
}

#info-section .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
}

.timeline li {
    position: relative;
    padding-left: 1.2rem;
    margin-bottom: 0.8rem;
}

.timeline li::before {
    content: '●';
    color: #0d6efd;
    position: absolute;
    left: 0;
    top: 0;
}

/* Wrapper for section */
.video-bg {
  position: relative;
  overflow: hidden;
  min-height: 75vh;
}

/* Background video */
.video-bg .bg-video {
  position: absolute;
  top: 50%;
  left: 50%;
  min-width: 100%;
  min-height: 100%;
  width: auto;
  height: auto;
  object-fit: cover;
  transform: translate(-50%, -50%);
  z-index: 1;
  pointer-events: none; /* prevent blocking clicks */
}

/* Overlay to darken video for readable text */
.video-bg .video-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4); /* adjust opacity */
  z-index: 2;
}

/* Foreground content */
.video-bg .container {
  position: relative;
  z-index: 3;
}


</style>

<script>
    const roles = ["Expert in Laravel Custom Web Apps", "API Integrations & E-commerce Platforms " ,"E-commerce pro with Shopify WooCommerce & custom solutions.", "Laravel apps, WordPress stores, Wix & more. "];
    let roleIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const speed = 100;
    const delayBetweenRoles = 2000;
    const typeElement = document.getElementById("typewriter");

    function type() {
        const currentRole = roles[roleIndex];
        if (isDeleting) {
            typeElement.textContent = currentRole.substring(0, charIndex--);
        } else {
            typeElement.textContent = currentRole.substring(0, charIndex++);
        }

        if (!isDeleting && charIndex === currentRole.length) {
            isDeleting = true;
            setTimeout(type, delayBetweenRoles);
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
            setTimeout(type, 300);
        } else {
            setTimeout(type, isDeleting ? 60 : speed);
        }
    }

    window.onload = type;
</script>
<script>
    const typeTool = (element, text, delay = 100) => {
        let i = 0;
        const typing = () => {
            if (i < text.length) {
                element.innerHTML += text.charAt(i);
                i++;
                setTimeout(typing, delay);
            }
        };
        element.innerHTML = "";
        typing();
    };

    document.querySelectorAll('.tool-text').forEach(el => {
        const tools = el.getAttribute('data-tools');
        typeTool(el, tools);
    });
</script>
<section id="contact" class="py-5">
  <div class="container">
    <div class="card shadow-lg px-5 py-5 rounded-5" style="max-width: 750px; margin-left: 300px; background-color: #1e293b; color: #f8fafc;">
      <h2 class="text-center fw-bold mb-4" style="font-size: 36px; color: #e2e8f0;">
        <i class="bi bi-chat-dots-fill me-2" style="color: #facc15;"></i>Let's Connect to Rozmeen Ali!
      </h2>


<div class="row">
<div  class="col-md-6">
        <label class="form-label fw-semibold" style="color: #facc15;"><i class="bi bi-person-fill me-2"></i>Name:</label>
        <div class="ps-2" style="font-size: 18px;">Rozmeen Ali</div>
      </div>

      <div  class="col-md-6" >
        <label class="form-label fw-semibold" style="color: #38bdf8;"><i class="bi bi-envelope-fill me-2"></i>Email:</label>
        <div class="ps-2" style="font-size: 18px;">rozmeenali413@gmail.com</div>
      </div>
	  </div>
<br>
<div class="row">
      <div class="col-md-6">
        <label class="form-label fw-semibold" style="color: #22c55e;"><i class="bi bi-whatsapp me-2"></i>WhatsApp:</label><br>
        <a href="https://wa.me/923000000000" target="_blank" class="btn btn-success rounded-pill px-4 py-2 mt-2">
          <i class="bi bi-whatsapp me-1"></i> Chat Now
        </a>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold" style="color: #0ea5e9;"><i class="bi bi-linkedin me-2"></i>LinkedIn:</label><br>
        <a href="https://linkedin.com/in/rozmeen-ali-butt-62b573357" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2 mt-2">
          <i class="bi bi-linkedin me-1"></i> View LinkedIn
        </a>
      </div>
</div>
<br>
    
    </div>
  </div>
</section>


<style>
  .text-pink {
    color: #db2777;
  }

  a.btn:hover {
    transform: scale(1.04);
    transition: all 0.3s ease-in-out;
  }

  .card {
    animation: fadeIn 1s ease-in-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>



   

@endsection