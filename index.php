<?php
require_once 'includes/head.php';
require_once 'includes/nav.php';

// Start session if not already started (safe way)
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Check if user is logged in
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<style>
  :root {
    --color-primary: #355872;
    /* Deep Teal-Blue */
    --color-secondary: #7AAACE;
    /* Soft Blue */
    --color-accent: #9CD5FF;
    /* Light Sky Blue */
    --color-light: #F7F8F0;
    /* Off-white / Cream */
    --color-white: #FFFFFF;
    --color-gray-700: #374151;
    --color-gray-800: #1F2937;
  }

  .hero-bg {
    background-color: var(--color-primary);

  }

  /* Custom color utility classes based on palette */
  .text-primary {
    color: #355872;
  }

  .text-secondary {
    color: #7AAACE;
  }

  .text-accent {
    color: #9CD5FF;
  }

  .text-light {
    color: #F7F8F0;
  }

  .bg-primary {
    background-color: #355872;
  }

  .bg-secondary {
    background-color: #7AAACE;
  }

  .bg-accent {
    background-color: #9CD5FF;
  }

  .bg-light {
    background-color: #F7F8F0;
  }

  .border-primary {
    border-color: #355872;
  }

  .border-secondary {
    border-color: #7AAACE;
  }

  .border-accent {
    border-color: #9CD5FF;
  }

  .hover\:bg-primary-dark:hover {
    background-color: #2a465e;
  }

  .hover\:bg-secondary-dark:hover {
    background-color: #5e9abe;
  }

  .hover\:text-primary:hover {
    color: #355872;
  }

  .btn-primary-custom {
    background-color: #355872;
    color: white;
    transition: all 0.3s ease;
  }

  .btn-primary-custom:hover {
    background-color: #7AAACE;
    color: #355872;
    transform: scale(1.05);
  }

  .btn-secondary-custom {
    background-color: #7AAACE;
    color: #355872;
    transition: all 0.3s ease;
  }

  .btn-secondary-custom:hover {
    background-color: #9CD5FF;
    color: #355872;
    transform: scale(1.05);
  }

  .btn-outline-custom {
    border: 2px solid #355872;
    color: #355872;
    transition: all 0.3s ease;
  }

  .btn-outline-custom:hover {
    background-color: #355872;
    color: #F7F8F0;
    transform: scale(1.05);
  }

  .feature-icon {
    color: #7AAACE;
    transition: all 0.3s ease;
  }

  .feature-icon:hover {
    color: #355872;
    transform: translateY(-5px);
  }

  .section-title {
    color: #355872;
    position: relative;
    display: inline-block;
  }

  .section-title:after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background-color: #7AAACE;
    border-radius: 2px;
  }

  .card-hover {
    transition: all 0.3s ease;
    background-color: white;
  }

  .card-hover:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -12px rgba(53, 88, 114, 0.25);
  }

  .stat-card {
    background-color: white;
    transition: all 0.3s ease;
  }

  .stat-card:hover {
    background-color: #9CD5FF;
    transform: scale(1.02);
  }
</style>

<section class="hero-bg flex items-center" style="padding-top: 2rem; padding-bottom: 2rem;">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center ">
    <div data-aos="fade-up">
      <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-light leading-tight">
        የኮምቦልቻ ደብረ ሲና<br><span class="text-accent">ቅዱስ ሚካኤል ቤተክርስቲያን</span><br>ሐመልማለ ገነት ሰንበት ትምህርት ቤት
      </h1>
      <p class="text-2xl md:text-3xl font-bold text-secondary mt-6">Streamline. Educate. Excel.</p>
      <p class="text-lg md:text-xl text-white/85 mt-8 max-w-2xl leading-relaxed">
        A complete digital solution to manage students, teachers, attendance, marks, classes, and announcements — all in one powerful, easy-to-use platform.
      </p>

      <div class="mt-12 flex flex-wrap gap-6">
        <?php if (!$user): ?>
          <a href="login.php" class="inline-block bg-accent text-primary text-xl font-bold px-12 py-6 rounded-xl hover:bg-secondary hover:text-primary transition transform hover:scale-105 shadow-2xl">
            Login
          </a>
        <?php else: ?>
          <?php
          $dashboard = '';
          $btnText = '';
          if ($user['role'] === 'admin') {
            $dashboard = 'admin_dashboard.php';
            $btnText = 'Admin Panel';
          } elseif ($user['role'] === 'teacher') {
            $dashboard = 'teacher_dashboard.php';
            $btnText = 'Teacher Portal';
          } elseif ($user['role'] === 'student') {
            $dashboard = 'student_dashboard.php';
            $btnText = 'My Dashboard';
          }
          ?>
          <a href="<?= htmlspecialchars($dashboard) ?>" class="inline-block bg-primary text-white text-xl font-bold px-12 py-6 rounded-xl hover:bg-secondary hover:text-primary transition shadow-2xl transform hover:scale-105">
            <?= htmlspecialchars($btnText) ?>
          </a>
        <?php endif; ?>

        <a href="announcements.php" class="inline-block bg-white border-2 border-accent text-primary text-xl font-bold px-10 py-6 rounded-xl hover:bg-accent hover:text-primary transition shadow-xl transform hover:scale-105">
          View Announcements
        </a>
      </div>
    </div>

    <div data-aos="zoom-in-left" data-aos-delay="300" class="w-full flex justify-center lg:justify-end">
      <img src="img/students-classroom.png"
        alt="Happy students"
        class="w-full lg:w-[120%] max-w-none h-auto translate-x-8 lg:translate-x-20 drop-shadow-2xl rounded-2xl object-contain border-4 border-accent/50">
    </div>

  </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-light">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      <div class="stat-card text-center p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="100">
        <i class="fas fa-user-graduate text-5xl text-secondary mb-3"></i>
        <h3 class="text-3xl font-bold text-primary">500+</h3>
        <p class="text-gray-600 font-semibold">Students</p>
      </div>
      <div class="stat-card text-center p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="200">
        <i class="fas fa-chalkboard-teacher text-5xl text-secondary mb-3"></i>
        <h3 class="text-3xl font-bold text-primary">25+</h3>
        <p class="text-gray-600 font-semibold">Teachers</p>
      </div>
      <div class="stat-card text-center p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="300">
        <i class="fas fa-book text-5xl text-secondary mb-3"></i>
        <h3 class="text-3xl font-bold text-primary">12+</h3>
        <p class="text-gray-600 font-semibold">Subjects</p>
      </div>
      <div class="stat-card text-center p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="400">
        <i class="fas fa-calendar-alt text-5xl text-secondary mb-3"></i>
        <h3 class="text-3xl font-bold text-primary">23+</h3>
        <p class="text-gray-600 font-semibold">Years</p>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-4xl md:text-5xl font-bold text-primary mb-6" data-aos="fade-up">
      Everything You Need in One System
    </h2>
    <div class="w-24 h-1 bg-secondary mx-auto mb-16 rounded-full"></div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-10 lg:gap-16">
      <div data-aos="fade-up" data-aos-delay="100" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-users text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Students</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="200" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-chalkboard-teacher text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Teachers</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="300" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-clipboard-check text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Attendance</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="400" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-chart-line text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Marks & Reports</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="500" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-calendar-alt text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Timetable</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="600" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-bullhorn text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Announcements</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="700" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-envelope text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Messaging</h3>
      </div>
      <div data-aos="fade-up" data-aos-delay="800" class="card-hover p-6 rounded-2xl bg-light">
        <i class="fas fa-shield-alt text-6xl feature-icon mb-4"></i>
        <h3 class="font-bold text-primary text-xl">Secure & Fast</h3>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision Section -->
<section class="py-20 bg-light">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
      <div data-aos="fade-right" class="text-center md:text-left bg-white p-8 rounded-2xl shadow-lg">
        <div class="inline-block p-3 bg-secondary/20 rounded-full mb-6">
          <i class="fas fa-church text-4xl text-primary"></i>
        </div>
        <h3 class="text-3xl font-bold text-primary mb-4">Our Mission</h3>
        <p class="text-gray-700 leading-relaxed">
          To provide quality Christian education that nurtures spiritual growth, academic excellence, and character development, preparing students to serve their community and glorify God.
        </p>
      </div>
      <div data-aos="fade-left" class="text-center md:text-left bg-white p-8 rounded-2xl shadow-lg">
        <div class="inline-block p-3 bg-secondary/20 rounded-full mb-6">
          <i class="fas fa-eye text-4xl text-primary"></i>
        </div>
        <h3 class="text-3xl font-bold text-primary mb-4">Our Vision</h3>
        <p class="text-gray-700 leading-relaxed">
          To be a beacon of light and excellence in Christian education, producing godly leaders who will transform their generation through knowledge, wisdom, and faith.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-primary">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h3 class="text-3xl md:text-4xl font-bold text-accent mb-4" data-aos="zoom-in">
      Join Our Sunday School Community
    </h3>
    <p class="text-light text-lg mb-8" data-aos="fade-up">
      Enroll your child today and give them the gift of quality Christian education.
    </p>
    <div class="flex flex-wrap gap-4 justify-center">
      <a href="register.php" class="inline-block bg-accent text-primary font-bold px-8 py-4 rounded-xl hover:bg-secondary transition transform hover:scale-105 shadow-lg">
        <i class="fas fa-user-plus mr-2"></i> Register Now
      </a>
      <a href="contact_us.php" class="inline-block border-2 border-accent text-accent font-bold px-8 py-4 rounded-xl hover:bg-accent hover:text-primary transition transform hover:scale-105">
        <i class="fas fa-envelope mr-2"></i> Contact Us
      </a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
</body>

</html>