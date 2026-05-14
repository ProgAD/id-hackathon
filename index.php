<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ID hackathon</title>
  <meta name="description" content="A sleek, responsive hackathon/incubation program landing page inspired by Incubate 2025." />
  <meta name="theme-color" content="#0ea5e9" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; }
    .glass { background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); }
    .shine { position: relative; overflow: hidden; }
    .shine::after { content: ""; position: absolute; top: -150%; left: -150%; width: 300%; height: 300%; background: conic-gradient(from 180deg at 50% 50%, rgba(255,255,255,0.15), rgba(255,255,255,0)); transform: rotate(0deg); animation: spin 12s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg);} }
    .fade-in { opacity: 0; transform: translateY(8px); transition: opacity .7s ease, transform .7s ease; }
    .fade-in.appear { opacity: 1; transform: translateY(0); }

  </style>
  <style>
    .animate-slide {
      animation: slideshow 12s infinite linear;
    }

    @keyframes slideshow {
      0% { transform: translateX(0); }
      100% { transform: translateX(-80%); }
    }

    .slideshow-container {
      transition: transform 1s ease-in-out;
    }
  </style>
</head>
<body class="bg-slate-950 text-slate-100">
  <!-- Header -->
  <header class="fixed inset-x-0 top-0 z-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mt-4 flex items-center justify-between rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 shadow-lg backdrop-blur">
        <a href="#" class="flex items-center gap-3">
          <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 p-[2px]">
            <div class="h-full w-full rounded-[10px] bg-slate-950 grid place-items-center text-xl font-black">I</div>
          </div>
          <span class="text-lg font-semibold tracking-tight">ID Hackathon2025</span>
        </a>
        <nav id="nav" class="hidden items-center gap-6 text-sm md:flex">
          <a href="#about" class="hover:text-cyan-300">About</a>
          <a href="#tracks" class="hover:text-cyan-300">Tracks</a>
          <a href="#timeline" class="hover:text-cyan-300">Timeline</a>
          <a href="#prizes" class="hover:text-cyan-300">Prizes</a>
          <a href="#sponsors" class="hover:text-cyan-300">Sponsors</a>
          <a href="#faq" class="hover:text-cyan-300">FAQ</a>
          <a href="#contact" class="hover:text-cyan-300">Contact</a>
          <a href="login.html" class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-4 py-2 font-semibold text-slate-900 shadow-lg shadow-cyan-500/20">Login</a>
          <!-- <a href="login.html" class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-4 py-2 font-semibold text-slate-900 shadow-lg shadow-cyan-500/20">Login</a> -->


        </nav>
        <button id="menuBtn" class="md:hidden inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 p-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>
    </div>
    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden hidden mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mt-3 rounded-2xl border border-white/10 bg-slate-900/95 p-4 space-y-2">
        <a href="#about" class="block rounded-lg px-3 py-2 hover:bg-white/5">About</a>
        <a href="#tracks" class="block rounded-lg px-3 py-2 hover:bg-white/5">Tracks</a>
        <a href="#timeline" class="block rounded-lg px-3 py-2 hover:bg-white/5">Timeline</a>
        <a href="#prizes" class="block rounded-lg px-3 py-2 hover:bg-white/5">Prizes</a>
        <a href="#sponsors" class="block rounded-lg px-3 py-2 hover:bg-white/5">Sponsors</a>
        <a href="#faq" class="block rounded-lg px-3 py-2 hover:bg-white/5">FAQ</a>
        <a href="#contact" class="block rounded-lg px-3 py-2 hover:bg-white/5">Contact</a>
        <a href="login.html" class="block rounded-lg bg-gradient-to-r from-cyan-500 to-blue-600 px-3 py-2 text-slate-900 font-semibold">Login</a>
        <!-- <a href="login.html" class="block rounded-lg bg-gradient-to-r from-cyan-500 to-blue-600 px-3 py-2 text-slate-900 font-semibold">Login</a> -->
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section class="relative isolate overflow-hidden pt-36 pb-24 shine">
    <div class="absolute inset-0 -z-10 opacity-30">
      <div class="absolute -top-40 -left-32 h-[40rem] w-[40rem] rounded-full bg-cyan-500/20 blur-[120px]"></div>
      <div class="absolute top-40 right-0 h-[30rem] w-[30rem] rounded-full bg-blue-600/20 blur-[120px]"></div>
    </div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid items-center gap-10 md:grid-cols-2">
        <div class="space-y-6">
          <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-cyan-300">
            <span class="inline-block h-2 w-2 animate-pulse rounded-full bg-cyan-400"></span> Applications Open
          </span>
          <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">
           Change your <span class="bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">future</span> through innovation
          </h1>
          <p class="text-slate-300 max-w-xl">ID Hackathon is an innovation challenge where participants work together to solve real-world medical problems using technology. The event focuses on creating smart solutions that improve healthcare, support doctors, and contribute to building a healthier future for society.</p>
          <div class="flex flex-wrap gap-3">
            <a href="participant-registration.php" class="rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-cyan-500/20">Apply Now</a>

            <a href="#about" class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-semibold">Learn More</a>
          </div>
          <div class="mt-6 grid w-full max-w-lg grid-cols-4 gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 text-center" id="countdown">
            <div><div class="text-3xl font-bold" id="dd">00</div><div class="text-xs text-slate-400">Days</div></div>
            <div><div class="text-3xl font-bold" id="hh">00</div><div class="text-xs text-slate-400">Hours</div></div>
            <div><div class="text-3xl font-bold" id="mm">00</div><div class="text-xs text-slate-400">Minutes</div></div>
            <div><div class="text-3xl font-bold" id="ss">00</div><div class="text-xs text-slate-400">Seconds</div></div>
          </div>
        </div>
        <div class="relative">
          <div class="absolute -inset-4 -z-10 rounded-3xl bg-gradient-to-r from-cyan-500/10 to-blue-600/10 blur-2xl"></div>
          <!-- <div class="hero-image aspect-video w-full overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">
            <img src="apollo (1).jpeg" alt="Hackathon" class="h-full w-full object-cover"/>
          </div> -->
          <div class="hero-image aspect-video w-full overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl relative">
            <div class="slideshow-container flex" id="slideshow">
              <img src="assets/landing-slideshow/image1.jpeg" alt="Hackathon 1" class="min-w-full h-full object-contain bg-slate-800"/>
              <img src="assets/landing-slideshow/image2.jpg" alt="Hackathon 2" class="min-w-full h-full object-contain bg-slate-800"/>
              <img src="assets/landing-slideshow/image3.jpg" alt="Hackathon 3" class="min-w-full h-full object-contain bg-slate-800"/>
              <img src="assets/landing-slideshow/image4.png" alt="Hackathon 4" class="min-w-full h-full object-contain bg-slate-800"/>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Strip -->
  <section class="border-y border-white/10 bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
      <div class="fade-in"><div class="text-3xl font-extrabold">500+</div><div class="text-sm text-slate-400">Participants</div></div>
      <div class="fade-in"><div class="text-3xl font-extrabold">2-3</div><div class="text-sm text-slate-400">Weeks</div></div>
      <div class="fade-in"><div class="text-3xl font-extrabold">₹50k+</div><div class="text-sm text-slate-400">Prizes</div></div>
      <div class="fade-in"><div class="text-3xl font-extrabold">20+</div><div class="text-sm text-slate-400">Mentors</div></div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-10 md:grid-cols-2 items-start">
        <div class="space-y-5 fade-in">
          <h2 class="text-3xl font-bold">About the Program</h2>
          <p class="text-slate-300">ID Hackathon 2025 is a fast-paced innovation challenge . Shortlisted teams get access to workshops, mentor hours, cloud credits, and investor connects. Top teams receive seed support.</p>
          <ul class="mt-2 space-y-3 text-slate-300">
            <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-cyan-400"></span> online and offline hackathon with mentor sessions.</li>
            <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-cyan-400"></span> Team size: 3-5. Open to students.</li>
            <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-cyan-400"></span> Free registration. Shortlisting based on idea quality.</li>
          </ul>
        </div>
        <div class="fade-in">
          <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h3 class="text-xl font-semibold mb-4">Important Dates</h3>
            <ol class="space-y-3 text-slate-300">
              <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-blue-400"></span> Applications open — <strong>Aug 20, 2025</strong></li>
              <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-blue-400"></span> Shortlist announcement — <strong>Sept 25, 2025</strong></li>
              <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-blue-400"></span> Hackathon — <strong>Oct 18–19, 2025</strong></li>
              <li class="flex items-start gap-3"><span class="mt-1 inline-block h-2 w-2 rounded-full bg-blue-400"></span> Demo Day — <strong>Oct 25, 2025</strong></li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tracks -->
  <section id="tracks" class="py-20 border-t border-white/10 bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold">Problem Tracks</h2>
        <p class="text-slate-400">Pick one and build something magical.</p>
      </div>
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Card -->
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3v18M3 12h18"/></svg>
          </div>
          <h3 class="text-xl font-semibold">AI & Data</h3>
          <p class="mt-2 text-slate-300">LLMs, copilots, agents, privacy-preserving analytics, and MLOps.</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2l9 4-9 4-9-4 9-4zm0 8l9 4-9 4-9-4 9-4z"/></svg>
          </div>
          <h3 class="text-xl font-semibold">IoT & Edge</h3>
          <p class="mt-2 text-slate-300">Smart sensors, LoRa/5G, edge AI, computer vision, robotics.</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 12h18M12 3v18M6 6l12 12"/></svg>
          </div>
          <h3 class="text-xl font-semibold">Sustainability</h3>
          <p class="mt-2 text-slate-300">Energy, water, climate resilience, circular economy solutions.</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          </div>
          <h3 class="text-xl font-semibold">Fintech</h3>
          <p class="mt-2 text-slate-300">Payments, risk, DeFi, inclusion, fraud detection and security.</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3l7 6-7 6-7-6 7-6z"/></svg>
          </div>
          <h3 class="text-xl font-semibold">HealthTech</h3>
          <p class="mt-2 text-slate-300">Remote care, diagnostics, med IoT, AI triage, accessibility.</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-lg">
          <div class="mb-3 rounded-xl bg-cyan-500/10 p-3 w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 22V2m0 0l7 7m-7-7L5 9"/></svg>
          </div>
          <h3 class="text-xl font-semibold">Open Innovation</h3>
          <p class="mt-2 text-slate-300">Wildcard ideas that don't fit a track but wow us anyway.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Timeline -->
  <section id="timeline" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold">Event Timeline</h2>
        <p class="text-slate-400">From kickoff to demo day.</p>
      </div>
      <div class="relative mx-auto max-w-3xl">
        <div class="absolute left-1/2 h-full w-[2px] -translate-x-1/2 bg-gradient-to-b from-cyan-500 to-blue-600"></div>
        <div class="space-y-10">
          <div class="fade-in relative">
            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-2 rounded-full bg-cyan-500 p-2"></div>
            <div class="md:w-1/2 md:pr-8 md:text-right">
              <h3 class="font-semibold">Kickoff & Teaming</h3>
              <p class="text-slate-300">Icebreakers, idea pitches, and team formation.</p>
            </div>
          </div>
          <div class="fade-in relative md:flex md:flex-row-reverse md:items-start">
            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-2 rounded-full bg-cyan-500 p-2"></div>
            <div class="md:w-1/2 md:pl-8">
              <h3 class="font-semibold">Build Sprint</h3>
              <p class="text-slate-300">Coding, prototyping, mentor checkpoints, pitch practice.</p>
            </div>
          </div>
          <div class="fade-in relative">
            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-2 rounded-full bg-cyan-500 p-2"></div>
            <div class="md:w-1/2 md:pr-8 md:text-right">
              <h3 class="font-semibold">Judging</h3>
              <p class="text-slate-300">Short demos and Q&A with the jury.</p>
            </div>
          </div>
          <div class="fade-in relative md:flex md:flex-row-reverse md:items-start">
            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-2 rounded-full bg-cyan-500 p-2"></div>
            <div class="md:w-1/2 md:pl-8">
              <h3 class="font-semibold">Demo Day & Awards</h3>
              <p class="text-slate-300">Top teams pitch on stage. Prize ceremony & networking.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Prizes -->
  <section id="prizes" class="py-20 border-t border-white/10 bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold">Prizes & Perks</h2>
        <p class="text-slate-400">Win cash, credits.</p>
      </div>
      <div class="grid gap-6 md:grid-cols-3">
        <div class="fade-in rounded-2xl border border-white/10 bg-white/5 p-6">
          <h3 class="text-xl font-semibold">🏆 Champion</h3>
          <p class="mt-2 text-slate-300">₹5000</p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-white/5 p-6">
          <h3 class="text-xl font-semibold">🥈 Runner-Up</h3>
          <p class="mt-2 text-slate-300">₹3000 </p>
        </div>
        <div class="fade-in rounded-2xl border border-white/10 bg-white/5 p-6">
          <h3 class="text-xl font-semibold">⭐ Track Winners</h3>
          <p class="mt-2 text-slate-300">₹1000 </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Sponsors -->
  <section id="sponsors" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold">Sponsors & Partners</h2>
        <p class="text-slate-400">Thanks to our ecosystem supporters.</p>
      </div>
      <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 md:grid-cols-4">
        <div class="fade-in glass rounded-2xl p-6 text-center"><img src="assets/sponsher-logos/iit.jpg" alt="Logo" style="width:180px; height:120px; object-fit:contain; object-position:center; display:block; margin:0 auto; background:white; border-radius:8px; padding:10px;">

</div>
        <div class="fade-in glass rounded-2xl p-6 text-center"><img src="assets/sponsher-logos/apollo.jpg" alt="Logo" style="width:180px; height:120px; object-fit:contain; object-position:center; display:block; margin:0 auto; background:white; border-radius:8px; padding:10px;">

</div>
        <div class="fade-in glass rounded-2xl p-6 text-center"><img src="assets/sponsher-logos/rit.png" alt="Logo" style="width:180px; height:120px; object-fit:contain; object-position:center; display:block; margin:0 auto; background:white; border-radius:8px; padding:10px;">

</div>
        <div class="fade-in glass rounded-2xl p-6 text-center"><img src="assets/sponsher-logos/mma.jpg" alt="Logo" style="width:180px; height:120px; object-fit:contain; object-position:center; display:block; margin:0 auto; background:white; border-radius:8px; padding:10px;">

</div>
        
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="py-20 border-t border-white/10 bg-slate-900/40">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold">Frequently Asked Questions</h2>
        <p class="text-slate-400">Everything you need to know.</p>
      </div>
      <div class="space-y-4">
        <?php include 'includes/fetch_faqs.php'; ?>
      </div>
    </div>
  </section>

  <!-- Contact / Register -->
  <section id="contact" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid gap-10 md:grid-cols-2 items-start">
      <div class="fade-in">
        <h2 class="text-3xl font-bold">Get in Touch</h2>
        <p class="mt-2 text-slate-300">Have question? Drop us a line.</p>
        <form class="mt-6 space-y-4" method="post" action="actions/landing/contact_request.php">
          <input required class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none" placeholder="Your name" name="name" />
          <input required type="email" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none" placeholder="Email address" name="email" />
          <input type="text" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none" placeholder="Phone Number (Optional)" name="phone" />
          <textarea required rows="4" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none" placeholder="Your message" name="message"></textarea>
          <button type="submit" class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold text-slate-900">Send Message</button>
        </form>
      </div>
      <div id="register" class="fade-in rounded-3xl border border-white/10 bg-white/5 p-6">
  <div class="register-box text-center">
    
    <!-- Quote will be shown here -->
    <p id="quote" class="mb-4 italic text-gray-300"></p>

    <h2 class="text-xl font-bold mb-2">Register Your Team</h2>
    <p class="mb-2">Fill your details below and we will share confirmation via email.</p>
    <img src="poster.jpg" class="mx-auto max-w-xs rounded-xl shadow-lg">

    <!-- Button -->
    <a href="participant-registration.php"
       target="_blank"
       class="inline-block mt-[2px]    rounded-xl  bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold text-slate-900">
      Register
    </a>
  </div>
</div>

<script>
  // Array of quotes
  const quotes = [
    "Success doesn’t come to you, you go to it.",
    "Dream big, work hard, stay focused.",
    "Believe you can and you’re halfway there.",
    "Do something today that your future self will thank you for.",
    "Great things never come from comfort zones.",
    "Push yourself, because no one else is going to do it for you."
  ];

  // Pick random quote
  const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];

  // Show it in the quote element
  document.getElementById("quote").textContent = randomQuote;
</script>


        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="border-t border-white/10 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
      <p class="text-sm text-slate-400">© <span id="year"></span> ID HACKATHON2025. All rights reserved.</p>
      <div class="flex items-center gap-4 text-sm text-slate-400">
        <a href="#" class="hover:text-cyan-300">Terms</a>
        <a href="#" class="hover:text-cyan-300">Privacy</a>
        <a href="#" class="hover:text-cyan-300">Code of Conduct</a>
      </div>
    </div>
  </footer>

  <script>
    // Slideshow functionality
    let currentSlide = 0;
    const slideshow = document.getElementById('slideshow');
    const totalSlides = slideshow.children.length;

    function nextSlide() {
      currentSlide = (currentSlide + 1) % totalSlides;
      const translateX = -currentSlide * 100;
      slideshow.style.transform = `translateX(${translateX}%)`;
    }

    // Change slide every 3 seconds
    setInterval(nextSlide, 2000);




    // Mobile menu toggle
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

    // Countdown (set your event date here - local time IST assumed)
    const eventDate = new Date('september 28, 2025 09:00:00 GMT+0530').getTime();
    const dd = document.getElementById('dd');
    const hh = document.getElementById('hh');
    const mm = document.getElementById('mm');
    const ss = document.getElementById('ss');
    const timer = setInterval(() => {
      const now = Date.now();
      let diff = eventDate - now;
      if (diff < 0) diff = 0;
      const days = Math.floor(diff / (1000*60*60*24));
      const hours = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
      const minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
      const seconds = Math.floor((diff % (1000*60)) / 1000);
      dd.textContent = String(days).padStart(2,'0');
      hh.textContent = String(hours).padStart(2,'0');
      mm.textContent = String(minutes).padStart(2,'0');
      ss.textContent = String(seconds).padStart(2,'0');
      if (diff === 0) clearInterval(timer);
    }, 1000);

    // Simple scroll reveal
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add('appear');
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

    // Year
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
