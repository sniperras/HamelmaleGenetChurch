<footer class="bg-primary text-white pt-20 pb-12 mt-20 relative overflow-hidden">
  <!-- Background Decoration -->
  <div class="absolute inset-0 opacity-10 pointer-events-none">
    <div class="absolute top-10 left-10 w-72 h-72 bg-accent rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-secondary rounded-full blur-3xl"></div>
  </div>

  <div class="max-w-7xl mx-auto px-6 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 mb-16">

      <!-- Logo & Tagline -->
      <div class="flex flex-col text-left lg:col-span-5">
        <a href="index.php" class="group mb-6">
          <div class="flex flex-col xl:flex-row items-center xl:items-start gap-6">
            <!-- Round Logo -->
            <div class="relative shrink-0">
              <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-accent/30 shadow-2xl bg-white/10">
                <img src="img/school-logo.png" alt="School Logo"
                  class="w-full h-full object-contain hover:scale-110 transition-transform duration-300">
              </div>
            </div>

            <!-- Text -->
            <div class="text-center xl:text-left pt-2">
              <h2 class="text-xl md:text-2xl font-extrabold leading-tight">
                የኮምቦልቻ ደብረ ሲና<br>
                <span class="text-accent">ቅዱስ ሚካኤል ቤተክርስቲያን</span><br>
                <span class="text-lg md:text-xl opacity-90">ሐመልማለ ገነት ሰንበት ትምህርት ቤት</span>
              </h2>
            </div>
          </div>
        </a>

        <div class="space-y-1 text-center xl:text-left">
          <p class="text-secondary font-medium text-lg">Shaping Tomorrow's Leaders Today</p>
          <p class="text-sm text-white/70 uppercase tracking-wider">Excellence • Innovation • Integrity</p>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="lg:col-span-2">
        <h3 class="text-xl font-bold mb-5 text-accent border-l-4 border-accent pl-3">
          Quick Links
        </h3>
        <ul class="space-y-3">
          <li><a href="programs.php" class="hover:text-accent transition flex items-center gap-2 group text-white/90"><i class="fas fa-arrow-right text-accent text-xs group-hover:translate-x-1 transition"></i> Programs</a></li>
          <li><a href="admissions.php" class="hover:text-accent transition flex items-center gap-2 group text-white/90"><i class="fas fa-arrow-right text-accent text-xs group-hover:translate-x-1 transition"></i> Admissions</a></li>
          <li><a href="alumni.php" class="hover:text-accent transition flex items-center gap-2 group text-white/90"><i class="fas fa-arrow-right text-accent text-xs group-hover:translate-x-1 transition"></i> Alumni</a></li>
          <li><a href="contact_us.php" class="hover:text-accent transition flex items-center gap-2 group text-white/90"><i class="fas fa-arrow-right text-accent text-xs group-hover:translate-x-1 transition"></i> Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info - Clean Stacked Style -->
      <div class="lg:col-span-2">
        <h3 class="text-xl font-bold mb-5 text-accent border-l-4 border-accent pl-3">
          Get in Touch
        </h3>

        <div class="space-y-5">
          <!-- Phone -->
          <div>
            <p class="text-accent font-medium text-sm uppercase tracking-wide mb-1">Phone</p>
            <p class="text-white text-base font-semibold whitespace-nowrap">0115-50-88-08/10</p>
          </div>

          <!-- Email - Fixed to prevent line break -->
          <div>
            <p class="text-accent font-medium text-sm uppercase tracking-wide mb-1">Email</p>
            <a href="mailto:info@hemlmalegenet.edu.et" class="text-white hover:text-accent transition text-base whitespace-nowrap">
              info@hemlmalegenet.edu.et
            </a>
          </div>

          <!-- Location -->
          <div>
            <p class="text-accent font-medium text-sm uppercase tracking-wide mb-1">Location</p>
            <p class="text-white text-base whitespace-nowrap">Asebber, Kombolcha, Ethiopia</p>
          </div>
        </div>
      </div>

      <!-- Social Media & Newsletter - Shifted to the right -->
      <div class="lg:col-span-3 lg:pl-8 xl:pl-12">
        <h3 class="text-xl font-bold mb-5 text-accent border-l-4 border-accent pl-3">
          Stay Connected
        </h3>

        <div class="flex gap-3 mb-6">
          <a href="#" target="_blank" class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center hover:bg-accent hover:text-primary transition transform hover:scale-110">
            <i class="fab fa-facebook-f text-lg"></i>
          </a>
          <a href="#" target="_blank" class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center hover:bg-accent hover:text-primary transition transform hover:scale-110">
            <i class="fab fa-telegram text-lg"></i>
          </a>
          <a href="#" target="_blank" class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center hover:bg-accent hover:text-primary transition transform hover:scale-110">
            <i class="fab fa-linkedin-in text-lg"></i>
          </a>
          <a href="#" target="_blank" class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center hover:bg-accent hover:text-primary transition transform hover:scale-110">
            <i class="fab fa-youtube text-lg"></i>
          </a>
        </div>

        <p class="text-sm text-white/80 mb-3">Subscribe to our newsletter</p>
        <form class="flex gap-2">
          <input type="email" placeholder="Your email" class="px-4 py-2.5 rounded-lg text-primary flex-1 focus:outline-none focus:ring-2 focus:ring-accent text-sm bg-white">
          <button class="bg-accent text-primary px-5 py-2.5 rounded-lg font-bold hover:bg-secondary transition shadow-md whitespace-nowrap">
            <i class="fas fa-paper-plane mr-1"></i> Subscribe
          </button>
        </form>
      </div>

    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-accent/30 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center">
      <p class="text-sm text-white/80">
        © <?= date('Y') ?> <span class="text-white">የኮምቦልቻ ደብረ ሲና ቅዱስ ሚካኤል ቤተክርስቲያን ሐመልማለ ገነት ሰንበት ትምህርት ቤት</span>.
        መብቱ በህግ የተጠበቀ ነው።
      </p>
      <div class="flex items-center gap-3 text-white/70 hover:text-white transition">
        <span>Crafted with <i class="fas fa-heart text-accent animate-pulse"></i> by</span>
        <a href="https://github.com/NattyXO" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 font-bold hover:text-accent transition">
          <i class="fab fa-github text-xl"></i> NattyXO
        </a>
      </div>
    </div>
  </div>
</footer>

<style>
  /* Color Palette */
  :root {
    --color-primary: #355872;
    --color-secondary: #7AAACE;
    --color-accent: #9CD5FF;
    --color-light: #F7F8F0;
  }

  .bg-primary {
    background-color: var(--color-primary);
  }

  .text-primary {
    color: var(--color-primary);
  }

  .text-secondary {
    color: var(--color-secondary);
  }

  .text-accent {
    color: var(--color-accent);
  }

  .bg-accent {
    background-color: var(--color-accent);
  }

  .border-accent {
    border-color: var(--color-accent);
  }

  .hover\:bg-accent:hover {
    background-color: var(--color-accent);
  }

  .hover\:text-accent:hover {
    color: var(--color-accent);
  }

  .border-accent\/30 {
    border-color: rgba(156, 213, 255, 0.3);
  }

  .bg-white\/10 {
    background-color: rgba(255, 255, 255, 0.1);
  }

  .text-white\/70 {
    color: rgba(255, 255, 255, 0.7);
  }

  .text-white\/80 {
    color: rgba(255, 255, 255, 0.8);
  }

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.1);
    }
  }

  .animate-pulse {
    animation: pulse 1.5s ease-in-out infinite;
  }

  .hover\:scale-110:hover {
    transform: scale(1.1);
  }

  .group-hover\:translate-x-1:hover {
    transform: translateX(4px);
  }

  .transition {
    transition: all 0.3s ease;
  }

  .whitespace-nowrap {
    white-space: nowrap;
  }
</style>