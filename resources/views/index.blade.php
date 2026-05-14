<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>JIG Autos — Johniyke Global Autos & Chinese Auto Spare Parts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@400;600;700&family=Raleway:wght@300;400;500;600&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{asset('JIG_AUTOS/css/style.css')}}" />
    <link rel="icon" href="{{asset('JIG_AUTOS/img/jig_logo.png')}}" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- CUSTOM CURSOR -->
    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- PRELOADER -->
    <div id="preloader">
      <div class="preloader-emblem">
        <div class="preloader-horse">
          <img
            src="{{asset('JIG_AUTOS/img/jig_logo.png')}}"
            alt=""
            width="100%"
            height="100%"
            style="border-radius: 50%"
          />
        </div>
      </div>
      <div class="preloader-brand">JIG AUTOS</div>
      <div class="preloader-sub">Johniyke Global Autos</div>
      <div class="preloader-bar">
        <div class="preloader-fill" id="preloaderFill"></div>
      </div>
      <div class="preloader-pct" id="preloaderPct">0%</div>
    </div>

    <!-- PARTICLES CANVAS -->
    <canvas id="particles"></canvas>

    <!-- MOBILE OVERLAY -->
    <div class="mobile-overlay" id="mobileOverlay">
      <button class="mobile-close" onclick="closeMobileNav()">✕</button>
      <a
        href="#"
        onclick="
          showPage('home');
          closeMobileNav();
        "
        >Home</a
      >
      <a
        href="#"
        onclick="
          showPage('about');
          closeMobileNav();
        "
        >About Us</a
      >
      <a
        href="#"
        onclick="
          showPage('services');
          closeMobileNav();
        "
        >Services</a
      >
      <a
        href="#"
        onclick="
          showPage('inventory');
          closeMobileNav();
        "
        >Inventory</a
      >
      <a
        href="#"
        onclick="
          showPage('contact');
          closeMobileNav();
        "
        >Contact</a
      >
    </div>

    <!-- NAVIGATION -->
    <nav id="navbar">
      <a href="{{url('/')}}" class="nav-logo" onclick="showPage('home')">
        <div class="nav-logo-icon">
          <img
            src="{{asset('JIG_AUTOS/img/jig_logo.png')}}"
            alt=""
            width="100%"
            height="100%"
            style="border-radius: 50%"
          />
        </div>
        <div class="nav-logo-text">
          <span class="nav-logo-main">JIG AUTOS</span>
          <span class="nav-logo-sub">Johniyke Global</span>
        </div>
      </a>
      <ul class="nav-links">
        <li>
          <a href="{{url('/')}}" onclick="showPage('home')" class="active" id="nav-home"
            >Home</a
          >
        </li>
        <li>
          <a href="#" onclick="showPage('about')" id="nav-about">About</a>
        </li>
        <li>
          <a href="#" onclick="showPage('services')" id="nav-services"
            >Services</a
          >
        </li>
        <li>
          <a href="#" onclick="showPage('inventory')" id="nav-inventory"
            >Inventory</a
          >
        </li>
        <li>
          <a
            href="#"
            onclick="showPage('contact')"
            id="nav-contact"
            class="nav-cta"
            >Contact Us</a
          >
        </li>
      </ul>
      <button
        class="hamburger"
        onclick="document.getElementById('mobileOverlay').classList.add('open')"
      >
        <span></span><span></span><span></span>
      </button>
    </nav>

    <!-- ===================== HOME PAGE ===================== -->
    <div id="page-home" class="page active">
      <!-- HERO -->
      <section class="hero" id="home">
        <div class="hero-bg-pattern"></div>
        <div class="hero-grid"></div>
        <div class="hero-content">
          <div class="hero-badge">
            <span></span> Premium Chinese Automobiles <span></span>
          </div>
          <h1 class="hero-title">
            Drive the <span class="gold">Future</span><br />Own the Road.
          </h1>
          <div class="hero-subtitle">Johniyke Global Autos</div>
          <p class="hero-desc">
            The world premier destination for Chinese automobiles and genuine
            auto spare parts. From BYD to MG, JAC to Chery — we bring the world's
            fastest-growing automotive brands to your doorstep.
          </p>
          <div class="hero-motto">✦ God Is Still Saying Something ✦</div>
          <div class="hero-actions">
            <button class="btn-primary" onclick="showPage('inventory')">
              Browse Inventory
            </button>
            <a
              href="https://wa.me/2348032828460"
              style="position: relative"
              target="_blank"
            >
              <button class="btn-secondary">
                Get a Quote
              </button>
            </a>
          </div>
        </div>
        <div class="hero-visual">
          <div class="hero-glow"></div>
          <div class="hero-circle"></div>
          <div class="hero-horse">
            <img
              src="{{asset('JIG_AUTOS/img/jigfrontcarbrand.png')}}"
              alt=""
              width="500px"
              height="500px"
              style="border-radius: 50%"
            />
          </div>
        </div>
        <div
          class="hero-scroll"
          onclick="
            document
              .querySelector('.stats-strip')
              .scrollIntoView({ behavior: 'smooth' })
          "
        >
          <span>Scroll</span>
          <div class="scroll-line"></div>
        </div>
      </section>

      <!-- STATS -->
      <div class="stats-strip reveal">
        <div class="stat-item">
          <div class="stat-num" data-count="500">0</div>
          <div class="stat-label">Cars Sold</div>
        </div>
        <div class="stat-item">
          <div class="stat-num" data-count="20">0</div>
          <div class="stat-label">Car Brands</div>
        </div>
        <div class="stat-item">
          <div class="stat-num" data-count="1000">0</div>
          <div class="stat-label">Spare Parts</div>
        </div>
        <div class="stat-item">
          <div class="stat-num" data-count="5">0</div>
          <div class="stat-label">Years Experience</div>
        </div>
        <div class="stat-item">
          <div class="stat-num" data-count="98">0</div>
          <div class="stat-label">% Satisfied</div>
        </div>
      </div>

      <!-- FEATURED CARS -->
      <section class="section" id="featured">
        <div class="section-header reveal">
          <span class="section-tag">✦ Featured Collection ✦</span>
          <h2 class="section-title">
            Our <span class="gold">Premium</span> Fleet
          </h2>
          <div class="section-divider"></div>
          <p class="section-desc">
            Carefully curated Chinese automobiles combining cutting-edge
            technology with unmatched value.
          </p>
        </div>
        <div class="cars-grid">
          <div class="car-card reveal">
            <div class="car-image">
              <img
                src="https://i.pinimg.com/736x/e6/5a/ff/e65affab7e533913c90c9b69142ede9d.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">New 2024</div>
            </div>
            <div class="car-info">
              <div class="car-brand">BYD</div>
              <div class="car-name">Atto 3 EV</div>
              <div class="car-desc">
                Pure electric crossover with a 60.48 kWh battery delivering up
                to 420km range. Futuristic design meets sustainable performance.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⚡</span> Electric</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🏁</span> 7.3s 0-100</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🛣️</span> 420km</span
                >
              </div>
              <div class="car-price">
                ₦45,000,000 <span>starting from</span>
              </div>
              <a href="https://wa.me/2348032828460"
              style="position: relative"
              target="_blank">
                <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
              </a>

            </div>
          </div>

          <div class="car-card reveal">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #1a0a00, #3d1a00)"
            >
              <img
                src="https://i.pinimg.com/736x/70/d6/ba/70d6ba3ba07d9fc5b8f941fe56471241.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />

              <div class="car-badge">Best Seller</div>
            </div>
            <div class="car-info">
              <div class="car-brand">MG</div>
              <div class="car-name">ZS Turbo SUV</div>
              <div class="car-desc">
                A bold and dynamic SUV designed for those who demand style and
                substance. Turbocharged performance with premium interior
                craftsmanship.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span> Petrol</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🏁</span> 8.2s 0-100</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">💺</span> 5 Seats</span
                >
              </div>
              <div class="car-price">
                ₦28,000,000 <span>starting from</span>
              </div>
              <a href="https://wa.me/2348032828460"
              style="position: relative"
              target="_blank">
                <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
              </a>
            </div>
          </div>

          <div class="car-card reveal">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #001a0a, #003d1a)"
            >
              <img
                src="https://i.pinimg.com/736x/ea/d9/9f/ead99fe161f74766feda0a421ec10b75.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Popular</div>
            </div>
            <div class="car-info">
              <div class="car-brand">JAC</div>
              <div class="car-name">S3 Crossover</div>
              <div class="car-desc">
                A well-rounded compact crossover that balances comfort, fuel
                economy, and affordability—perfect for Nigerian roads and
                families.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span> Petrol</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🗺️</span> AWD Option</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">💺</span> 7 Seats</span
                >
              </div>
              <div class="car-price">
                ₦18,500,000 <span>starting from</span>
              </div>
              <a href="https://wa.me/2348032828460"
              style="position: relative"
              target="_blank">
                <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
              </a>
            </div>
          </div>

          <div class="car-card reveal">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #0a001a, #1a003d)"
            >
              <img
                src="https://i.pinimg.com/736x/af/2a/fe/af2afe56d4466d2e7405aad991717130.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Luxury</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Chery</div>
              <div class="car-name">Tiggo 8 Pro</div>
              <div class="car-desc">
                The pinnacle of Chery's engineering — a flagship 7-seater SUV
                with panoramic sunroof, 12.3" dual screens, and turbocharged
                twin engine.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span> Hybrid</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🏁</span> 7.0s 0-100</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">💺</span> 7 Seats</span
                >
              </div>
              <div class="car-price">
                ₦52,000,000 <span>starting from</span>
              </div>
              <a href="https://wa.me/2348032828460"
              style="position: relative"
              target="_blank">
                <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
              </a>
            </div>
          </div>

          <div class="car-card reveal">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #1a0a1a, #3d003d)"
            >
              <img
                src="https://i.pinimg.com/736x/03/42/1d/03421d16f613aabf07b9c6ce124acd49.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Cargo</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Foton</div>
              <div class="car-name">Thunder Van</div>
              <div class="car-desc">
                Built for business. The Foton Thunder combines massive payload
                capacity with modern comfort — ideal for commercial use across
                Nigeria.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span> Diesel</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">📦</span> 1.5T Load</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🛞</span> 4x4</span
                >
              </div>
              <div class="car-price">
                ₦22,000,000 <span>starting from</span>
              </div>
              <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
            </div>
          </div>

          <div class="car-card reveal">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #001a1a, #003d3d)"
            >
              <img
                src="https://i.pinimg.com/236x/b6/51/d4/b651d476557157cea3a80c72329a32f0.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Electric</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Xiaomi</div>
              <div class="car-name">SU7 EV Sedan</div>
              <div class="car-desc">
                Xiaomi's revolutionary entry into EVs — the SU7 is a
                high-performance electric sedan blending smartphone intelligence
                with supercar performance.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⚡</span> Electric</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🏁</span> 2.78s 0-100</span
                >
                <span class="car-spec"
                  ><span class="car-spec-icon">🛣️</span> 700km</span
                >
              </div>
              <div class="car-price">
                ₦60,000,000 <span>starting from</span>
              </div>
              <button class="btn-card" onclick="showPage('contact')">
                Enquire Now
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- BRANDS TICKER -->
      <div class="brands-section">
        <div class="brands-title">Brands We Carry</div>
        <div class="ticker-wrap">
          <div class="ticker">
            <div class="ticker-item"><span class="ticker-dot"></span> BYD</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> MG Motor
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> JAC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Chery
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Geely
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> SAIC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Foton
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> GAC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Haval
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Wuling
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Xiaomi
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> BYD</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> MG Motor
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> JAC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Chery
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Geely
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> SAIC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Foton
            </div>
            <div class="ticker-item"><span class="ticker-dot"></span> GAC</div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Haval
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Wuling
            </div>
            <div class="ticker-item">
              <span class="ticker-dot"></span> Xiaomi
            </div>
          </div>
        </div>
      </div>

      <!-- TESTIMONIALS -->
      <section class="section">
        <div class="section-header reveal">
          <span class="section-tag">✦ What Our Clients Say ✦</span>
          <h2 class="section-title">
            Trusted by <span class="gold">Thousands</span>
          </h2>
          <div class="section-divider"></div>
        </div>
        <div class="testimonials-grid">
          <div class="testimonial-card reveal">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">
              JIG Autos delivered my BYD Atto 3 faster than expected. The car is
              phenomenal and the team's professionalism is unmatched. Highly
              recommend!
            </p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">👨🏾</div>
              <div>
                <div class="testimonial-name">Alhaji Musa Ibrahim</div>
                <div class="testimonial-role">Business Executive, Kano</div>
              </div>
            </div>
          </div>
          <div class="testimonial-card reveal">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">
              I needed spare parts for my MG ZS and couldn't find them anywhere.
              JIG Autos had exactly what I needed. Genuine parts, great price.
              God is indeed saying something!
            </p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">👩🏾</div>
              <div>
                <div class="testimonial-name">Mrs. Aisha Bello</div>
                <div class="testimonial-role">Entrepreneur, Abuja</div>
              </div>
            </div>
          </div>
          <div class="testimonial-card reveal">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">
              The Chery Tiggo 8 Pro I bought from JIG Autos is a beast. Superb
              quality, great financing options, and after-sale support is top
              notch. My family loves it.
            </p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">👨🏿</div>
              <div>
                <div class="testimonial-name">Mr. Emeka Okafor</div>
                <div class="testimonial-role">Engineer, Lagos</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <div class="cta-section reveal">
        <h2 class="cta-title">
          Ready to Drive Your <span class="gold">Dream Car?</span>
        </h2>
        <p class="cta-desc">
          Visit our showroom today or contact us for a personalized quote.
          Financing options available.
        </p>
        <div class="cta-actions">
          <button class="btn-primary" onclick="showPage('inventory')">
            View Full Inventory
          </button>
          <button class="btn-secondary" onclick="showPage('contact')">
            Contact Us Today
          </button>
        </div>
      </div>
    </div>
    <!-- END HOME -->

    <!-- ===================== ABOUT PAGE ===================== -->
    <div id="page-about" class="page">
      <div class="about-hero">
        <div class="page-hero-pattern"></div>
        <div>
          <div class="page-hero-sub">Our Story</div>
          <h1 class="page-hero-title">
            About <span class="gold">JIG Autos</span>
          </h1>
        </div>
      </div>

      <section class="section">
        <div class="about-grid">
          <div class="about-img-wrap reveal">
            <div class="about-emblem">
              <img
                src="{{asset('JIG_AUTOS/img/jig_logo.png')}}"
                alt=""
                width="100%"
                height="100%"
                style="border-radius: 50%"
              />
            </div>
          </div>
          <div class="about-text reveal">
            <span class="section-tag">✦ Who We Are ✦</span>
            <h2
              class="section-title"
              style="text-align: left; margin-bottom: 24px"
            >
              Driven by <span class="gold">Excellence</span>
            </h2>
            <p>
              <strong
                >JIG Autos (Johniyke Global Autos & Chinese Spare Parts)</strong
              >
              is Nigeria's foremost dealer in Chinese automobiles and authentic
              spare parts. Founded on the principles of trust, quality, and
              customer satisfaction, we have grown into a leading force in the
              Nigerian automotive market.
            </p>
            <p>
              Our story began with a simple belief: every Nigerian deserves
              access to <strong>world-class, reliable vehicles</strong> at
              honest prices. We bridge the gap between the world's most advanced
              Chinese automotive manufacturers and Nigerian customers who demand
              quality without compromise.
            </p>
            <p>
              From our showrooms, we stock the latest models from
              <strong
                >BYD, MG, JAC, Chery, Geely, Xiaomi, Foton, GAC, Haval</strong
              >, and many more. Our spare parts department stocks thousands of
              genuine components — ensuring your vehicle stays in peak
              condition.
            </p>
            <p>
              We operate under the guiding motto:
              <strong>"God Is Still Saying Something"</strong> — a reminder that
              with faith, vision, and hard work, extraordinary things are
              possible.
            </p>
          </div>
        </div>
      </section>

      <section class="section" style="padding-top: 0">
        <div class="section-header reveal">
          <span class="section-tag">✦ Our Values ✦</span>
          <h2 class="section-title">
            What <span class="gold">Defines</span> Us
          </h2>
          <div class="section-divider"></div>
        </div>
        <div class="values-grid">
          <div class="value-card reveal">
            <div class="value-icon">🏆</div>
            <div class="value-title">Excellence</div>
            <div class="value-text">
              We never settle for less than the best — in our vehicles, our
              service, and our relationships with every customer who walks
              through our doors.
            </div>
          </div>
          <div class="value-card reveal">
            <div class="value-icon">🤝</div>
            <div class="value-title">Trust</div>
            <div class="value-text">
              Honesty and transparency are at the core of everything we do. Our
              prices, our parts, and our promises — all genuine, all
              trustworthy.
            </div>
          </div>
          <div class="value-card reveal">
            <div class="value-icon">🌍</div>
            <div class="value-title">Global Access</div>
            <div class="value-text">
              We connect Nigerian customers to the world's fastest-growing
              automotive brands, bringing global-standard vehicles to local
              communities.
            </div>
          </div>
          <div class="value-card reveal">
            <div class="value-icon">⚡</div>
            <div class="value-title">Innovation</div>
            <div class="value-text">
              We stay ahead of the curve — embracing EVs, hybrid technology, and
              the latest automotive advancements to future-proof your
              investment.
            </div>
          </div>
          <div class="value-card reveal">
            <div class="value-icon">❤️</div>
            <div class="value-title">Community</div>
            <div class="value-text">
              We are proudly Nigerian. We reinvest in our communities, support
              local initiatives, and take pride in being a brand that uplifts
              those around us.
            </div>
          </div>
          <div class="value-card reveal">
            <div class="value-icon">🙏</div>
            <div class="value-title">Faith</div>
            <div class="value-text">
              "God Is Still Saying Something" — our motto is our foundation. We
              believe in purpose-driven business that honors faith, family, and
              future.
            </div>
          </div>
        </div>
      </section>

      <div class="cta-section reveal">
        <h2 class="cta-title">Join the <span class="gold">JIG Family</span></h2>
        <p class="cta-desc">
          Thousands of satisfied customers trust JIG Autos. Experience the
          difference today.
        </p>
        <div class="cta-actions">
          <button class="btn-primary" onclick="showPage('contact')">
            Get In Touch
          </button>
          <button class="btn-secondary" onclick="showPage('services')">
            Our Services
          </button>
        </div>
      </div>
    </div>

    <!-- ===================== SERVICES PAGE ===================== -->
    <div id="page-services" class="page">
      <div class="about-hero">
        <div class="page-hero-pattern"></div>
        <div>
          <div class="page-hero-sub">What We Offer</div>
          <h1 class="page-hero-title">
            Our <span class="gold">Services</span>
          </h1>
        </div>
      </div>

      <section class="section">
        <div class="section-header reveal">
          <span class="section-tag">✦ Complete Automotive Solutions ✦</span>
          <h2 class="section-title">
            Everything You <span class="gold">Need</span>
          </h2>
          <div class="section-divider"></div>
          <p class="section-desc">
            From new car sales to genuine spare parts — we are your one-stop
            automotive destination in Nigeria.
          </p>
        </div>
        <div class="services-grid">
          <div class="service-card reveal">
            <div class="service-icon">🚗</div>
            <div class="service-title">New Car Sales</div>
            <div class="service-desc">
              Browse our extensive inventory of brand-new Chinese automobiles
              from the world's leading manufacturers.
            </div>
            <ul class="service-list">
              <li>Latest 2024/2025 models</li>
              <li>Full warranty on all vehicles</li>
              <li>Flexible financing options</li>
              <li>Documentation support</li>
            </ul>
            <button class="btn-service" onclick="showPage('inventory')">
              Browse Inventory
            </button>
          </div>

          <div class="service-card reveal">
            <div class="service-icon">🔧</div>
            <div class="service-title">Chinese Spare Parts</div>
            <div class="service-desc">
              Nigeria's largest stock of genuine Chinese automotive spare parts
              — sourced directly from manufacturers.
            </div>
            <ul class="service-list">
              <li>OEM & aftermarket parts</li>
              <li>BYD, MG, JAC, Chery & more</li>
              <li>Fast nationwide delivery</li>
              <li>Price-match guarantee</li>
            </ul>
            <button class="btn-service" onclick="showPage('contact')">
              Order Parts
            </button>
          </div>

          <div class="service-card reveal">
            <div class="service-icon">💰</div>
            <div class="service-title">Vehicle Financing</div>
            <div class="service-desc">
              Drive your dream car today with our flexible financing and
              hire-purchase plans tailored to your budget.
            </div>
            <ul class="service-list">
              <li>Low interest rates</li>
              <li>Up to 48-month plans</li>
              <li>Minimal documentation</li>
              <li>Quick approval process</li>
            </ul>
            <button class="btn-service" onclick="showPage('contact')">
              Apply Now
            </button>
          </div>

          <div class="service-card reveal">
            <div class="service-icon">🔄</div>
            <div class="service-title">Trade-In Program</div>
            <div class="service-desc">
              Upgrade to a newer model by trading in your current vehicle. We
              offer the best trade-in valuations in the market.
            </div>
            <ul class="service-list">
              <li>Fair market valuation</li>
              <li>Any condition accepted</li>
              <li>Instant cash option</li>
              <li>Seamless transition</li>
            </ul>
            <button class="btn-service" onclick="showPage('contact')">
              Get Valuation
            </button>
          </div>

          <div class="service-card reveal">
            <div class="service-icon">🛡️</div>
            <div class="service-title">After-Sales Support</div>
            <div class="service-desc">
              Our relationship doesn't end at the sale. We provide comprehensive
              after-sales support for every vehicle purchased.
            </div>
            <ul class="service-list">
              <li>Service reminders</li>
              <li>Warranty claims assistance</li>
              <li>24/7 customer support</li>
              <li>Roadside assistance</li>
            </ul>
            <button class="btn-service" onclick="showPage('contact')">
              Learn More
            </button>
          </div>

          <div class="service-card reveal">
            <div class="service-icon">⚡</div>
            <div class="service-title">EV Consultancy</div>
            <div class="service-desc">
              Thinking of going electric? Our EV specialists help you choose the
              perfect electric vehicle for Nigerian roads.
            </div>
            <ul class="service-list">
              <li>Range analysis</li>
              <li>Charging setup advice</li>
              <li>Cost comparison</li>
              <li>Test drives available</li>
            </ul>
            <button class="btn-service" onclick="showPage('contact')">
              Book Consultation
            </button>
          </div>
        </div>
      </section>

      <!-- SPARE PARTS -->
      <section
        class="section"
        style="
          background: rgba(212, 175, 55, 0.03);
          border-top: 1px solid rgba(212, 175, 55, 0.08);
        "
      >
        <div class="section-header reveal">
          <span class="section-tag">✦ Parts Department ✦</span>
          <h2 class="section-title">
            Genuine <span class="gold">Spare Parts</span>
          </h2>
          <div class="section-divider"></div>
          <p class="section-desc">
            Over 1,000 part numbers in stock. Direct from Chinese manufacturers.
          </p>
        </div>
        <div class="parts-grid">
          <div class="part-item reveal">
            <div class="part-icon">🔋</div>
            <div class="part-name">Batteries</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🛞</div>
            <div class="part-name">Tyres & Rims</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🔦</div>
            <div class="part-name">Headlights</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">⚙️</div>
            <div class="part-name">Engine Parts</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🛠️</div>
            <div class="part-name">Transmission</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">❄️</div>
            <div class="part-name">AC Components</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🚿</div>
            <div class="part-name">Radiators</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🔩</div>
            <div class="part-name">Suspension</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🪟</div>
            <div class="part-name">Body Panels</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">💡</div>
            <div class="part-name">Electronics</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🛑</div>
            <div class="part-name">Brakes</div>
          </div>
          <div class="part-item reveal">
            <div class="part-icon">🔌</div>
            <div class="part-name">EV Charging</div>
          </div>
        </div>
      </section>

      <div class="cta-section reveal">
        <h2 class="cta-title">
          Can't Find Your <span class="gold">Part?</span>
        </h2>
        <p class="cta-desc">
          Contact our parts specialists. We can source any Chinese automotive
          part within days.
        </p>
        <div class="cta-actions">
          <button class="btn-primary" onclick="showPage('contact')">
            Request a Part
          </button>
        </div>
      </div>
    </div>

    <!-- ===================== INVENTORY PAGE ===================== -->
    <div id="page-inventory" class="page">
      <div class="about-hero">
        <div class="page-hero-pattern"></div>
        <div>
          <div class="page-hero-sub">Vehicle Collection</div>
          <h1 class="page-hero-title">
            Full <span class="gold">Inventory</span>
          </h1>
        </div>
      </div>

      <section class="section">
        <!-- Filter Tabs -->
        <div
          style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 40px"
          class="reveal"
        >
          <button
            class="filter-btn active"
            onclick="filterCars('all', this)"
            style="
              background: var(--gold);
              color: var(--black);
              border: 1px solid var(--gold);
              padding: 10px 22px;
              font-family: var(--font-heading);
              font-size: 10px;
              letter-spacing: 2px;
              text-transform: uppercase;
              cursor: none;
              border-radius: 2px;
              transition: all 0.3s;
            "
          >
            All
          </button>
          <button
            class="filter-btn"
            onclick="filterCars('suv', this)"
            style="
              background: transparent;
              color: var(--gold);
              border: 1px solid rgba(212, 175, 55, 0.3);
              padding: 10px 22px;
              font-family: var(--font-heading);
              font-size: 10px;
              letter-spacing: 2px;
              text-transform: uppercase;
              cursor: none;
              border-radius: 2px;
              transition: all 0.3s;
            "
          >
            SUV
          </button>
          <button
            class="filter-btn"
            onclick="filterCars('sedan', this)"
            style="
              background: transparent;
              color: var(--gold);
              border: 1px solid rgba(212, 175, 55, 0.3);
              padding: 10px 22px;
              font-family: var(--font-heading);
              font-size: 10px;
              letter-spacing: 2px;
              text-transform: uppercase;
              cursor: none;
              border-radius: 2px;
              transition: all 0.3s;
            "
          >
            Sedan
          </button>
          <button
            class="filter-btn"
            onclick="filterCars('ev', this)"
            style="
              background: transparent;
              color: var(--gold);
              border: 1px solid rgba(212, 175, 55, 0.3);
              padding: 10px 22px;
              font-family: var(--font-heading);
              font-size: 10px;
              letter-spacing: 2px;
              text-transform: uppercase;
              cursor: none;
              border-radius: 2px;
              transition: all 0.3s;
            "
          >
            Electric
          </button>
          <button
            class="filter-btn"
            onclick="filterCars('commercial', this)"
            style="
              background: transparent;
              color: var(--gold);
              border: 1px solid rgba(212, 175, 55, 0.3);
              padding: 10px 22px;
              font-family: var(--font-heading);
              font-size: 10px;
              letter-spacing: 2px;
              text-transform: uppercase;
              cursor: none;
              border-radius: 2px;
              transition: all 0.3s;
            "
          >
            Commercial
          </button>
        </div>

        <div class="cars-grid" id="inventoryGrid">
          <div class="car-card" data-cat="ev">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #001a2a, #00334d)"
            >
              <img
                src="https://i.pinimg.com/736x/c5/b8/55/c5b8552ac6a8a01da031b53ccd12e919.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">EV</div>
            </div>
            <div class="car-info">
              <div class="car-brand">BYD</div>
              <div class="car-name">Han EV</div>
              <div class="car-desc">
                China's best-selling electric sedan — a flagship luxury EV with
                605km range and 0-100 in 3.9 seconds.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⚡</span>605km</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">🏁</span>3.9s</span
                >
              </div>
              <div class="car-price">
                ₦75,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>

          <div class="car-card" data-cat="suv">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #1a1000, #3d2800)"
            >
              <img
                src="https://i.pinimg.com/736x/6d/8f/d9/6d8fd9a4020f04b21312aeb7b39ffa25.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">SUV</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Haval</div>
              <div class="car-name">H6 Hybrid</div>
              <div class="car-desc">
                Haval's iconic midsize SUV, now with a powerful hybrid
                powertrain delivering remarkable fuel economy.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">🔋</span>Hybrid</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">💺</span>5 Seats</span
                >
              </div>
              <div class="car-price">
                ₦38,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>

          <div class="car-card" data-cat="sedan">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #001a10, #003d20)"
            >
              <img
                src="https://i.pinimg.com/1200x/03/ac/30/03ac30c1b558f8ebe1d99d0814cc22bf.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Sedan</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Geely</div>
              <div class="car-name">Emgrand</div>
              <div class="car-desc">
                A refined and reliable sedan that's earned global acclaim for
                its comfort, safety ratings, and fuel efficiency.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span>Petrol</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">⭐</span>5-Star Safety</span
                >
              </div>
              <div class="car-price">
                ₦22,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>

          <div class="car-card" data-cat="suv ev">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #0a001a, #200040)"
            >
              <img
                src="https://i.pinimg.com/736x/e0/ff/fa/e0fffab855401dd87bc3a63aeb8a1a77.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">EV SUV</div>
            </div>
            <div class="car-info">
              <div class="car-brand">BYD</div>
              <div class="car-name">Tang EV</div>
              <div class="car-desc">
                A premium 7-seat electric SUV with a massive 108.8kWh battery,
                delivering 700km range and AWD performance.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⚡</span>700km</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">💺</span>7 Seats</span
                >
              </div>
              <div class="car-price">
                ₦90,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>

          <div class="car-card" data-cat="commercial">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #1a1010, #3d1a00)"
            >
              <img
                src="https://i.pinimg.com/1200x/89/62/65/8962652c2ae50d8df888e379618f44f1.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">Commercial</div>
            </div>
            <div class="car-info">
              <div class="car-brand">Foton</div>
              <div class="car-name">Aumark S</div>
              <div class="car-desc">
                A powerful light commercial truck built for the Nigerian market
                — tough, reliable, and built to carry more.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span>Diesel</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">📦</span>2T Load</span
                >
              </div>
              <div class="car-price">
                ₦28,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>

          <div class="car-card" data-cat="suv">
            <div
              class="car-image"
              style="background: linear-gradient(135deg, #001010, #003030)"
            >
              <img
                src="https://i.pinimg.com/736x/ab/37/d0/ab37d0efb791f444242b330c4679626e.jpg"
                alt=""
                width="100%"
                height="100%"
                style="object-fit: cover"
              />
              <div class="car-badge">AWD</div>
            </div>
            <div class="car-info">
              <div class="car-brand">GAC</div>
              <div class="car-name">GS8 SUV</div>
              <div class="car-desc">
                GAC's flagship full-size SUV with a turbocharged V6, 7-seat
                luxury cabin, and commanding AWD capability.
              </div>
              <div class="car-specs">
                <span class="car-spec"
                  ><span class="car-spec-icon">⛽</span>V6 Turbo</span
                ><span class="car-spec"
                  ><span class="car-spec-icon">💺</span>7 Seats</span
                >
              </div>
              <div class="car-price">
                ₦65,000,000 <span>starting from</span>
              </div>
              <a
                href="https://wa.me/2348032828460"
                style="position: relative"
                target="_blank"
              >
                <button class="btn-card">Enquire Now</button>
              </a>
            </div>
          </div>
        </div>
      </section>

      <div class="cta-section reveal">
        <h2 class="cta-title">
          Don't See What <span class="gold">You're Looking For?</span>
        </h2>
        <p class="cta-desc">
          We can source any Chinese vehicle model. Contact us with your
          requirements and we'll find it for you.
        </p>
        <div class="cta-actions">
          <button class="btn-primary" onclick="showPage('contact')">
            Make a Special Request
          </button>
        </div>
      </div>
    </div>

    <!-- ===================== CONTACT PAGE ===================== -->
    <div id="page-contact" class="page">
      <div class="about-hero">
        <div class="page-hero-pattern"></div>
        <div>
          <div class="page-hero-sub">Reach Out</div>
          <h1 class="page-hero-title">Contact us <span class="gold">Us</span></h1>
        </div>
      </div>

      <section class="section">
        <div class="contact-grid">
          <div class="contact-info-card reveal">
            <div class="contact-info-title">✦ Get In Touch ✦</div>
            <div class="contact-info-heading">We're Here<br />For You</div>

            <div class="contact-detail">
              <div class="contact-detail-icon">📍</div>
              <div class="contact-detail-text">
                <label>Showroom Address</label>
                <p>
                  4th Floor, 38 Xinhong Street, Zhongshan 8 Road, Liwan
                  District, Guangzhou City.
                </p>
                <br>
                <p>No 19 olakunle street papa ajao mushin lagos, Nigeria.</p>
              </div>
            </div>
            <div class="contact-detail">
              <div class="contact-detail-icon">📞</div>
              <div class="contact-detail-text">
                <label>Phone / WhatsApp</label>
                <p>+234-8032828460<br />+86-19510951256</p>
              </div>
            </div>
            <div class="contact-detail">
              <div class="contact-detail-icon">📧</div>
              <div class="contact-detail-text">
                <label>Email</label>
                <p>info@jigautos.com<br />sales@jigautos.com</p>
              </div>
            </div>
            <div class="contact-detail">
              <div class="contact-detail-icon">⏰</div>
              <div class="contact-detail-text">
                <label>Opening Hours</label>
                <p>
                  Mon – Sat: 8:00 AM – 7:00 PM<br />Sunday: 12:00 PM – 5:00 PM
                </p>
              </div>
            </div>

            <div class="social-links">
              <a href="#" class="social-link" title="Facebook"
                ><i class="ri-facebook-circle-fill"></i
              ></a>
              <a href="#" class="social-link" title="Instagram"
                ><i class="ri-instagram-fill"></i
              ></a>
              <a href="#" class="social-link" title="WhatsApp"
                ><i class="ri-whatsapp-fill"></i
              ></a>
              <a href="#" class="social-link" title="Twitter/X"
                ><i class="ri-twitter-x-fill"></i
              ></a>
              <a href="#" class="social-link" title="YouTube"
                ><i class="ri-youtube-fill"></i
              ></a>
            </div>
          </div>

          <div class="contact-form-wrap reveal">
            <div id="contactFormContainer">
              <div class="form-title">
                Send Us a <span style="color: var(--gold)">Message</span>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label>First Name</label>
                  <input type="text" id="fname" placeholder="Emeka" />
                </div>
                <div class="form-group">
                  <label>Last Name</label>
                  <input type="text" id="lname" placeholder="Okafor" />
                </div>
              </div>
              <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" placeholder="your@email.com" />
              </div>
              <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="phone" placeholder="+234 000 000 0000" />
              </div>
              <div class="form-group">
                <label>I'm Interested In</label>
                <select id="interest">
                  <option value="">Select an option...</option>
                  <option>Buying a New Car</option>
                  <option>Spare Parts</option>
                  <option>Vehicle Financing</option>
                  <option>Trade-In</option>
                  <option>EV Consultation</option>
                  <option>After-Sales Support</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label>Your Message</label>
                <textarea
                  id="message"
                  placeholder="Tell us what you're looking for..."
                ></textarea>
              </div>
              <button class="btn-submit" onclick="submitForm()">
                Send Message ✦
              </button>
            </div>
            <div class="form-success" id="formSuccess">
              <div class="icon">✅</div>
              <h3>Message Sent!</h3>
              <p>
                Thank you for reaching out. Our team will contact you within 24
                hours.<br /><br /><em>God Is Still Saying Something...</em>
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section
        class="section"
        style="padding-top: 0; max-width: 800px; margin: 0 auto"
      >
        <div class="section-header reveal">
          <span class="section-tag">✦ FAQ ✦</span>
          <h2 class="section-title">
            Common <span class="gold">Questions</span>
          </h2>
          <div class="section-divider"></div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you offer vehicle financing?
            <div class="faq-icon">+</div>
          </div>
          <div class="faq-answer">
            Yes! We offer flexible hire-purchase and financing plans through our
            banking partners. Plans range from 12 to 48 months with competitive
            interest rates. Contact us for your personalized plan.
          </div>
        </div>
        <div class="faq-item reveal">
          <div class="faq-question" onclick="toggleFaq(this)">
            Are your spare parts genuine OEM parts?
            <div class="faq-icon">+</div>
          </div>
          <div class="faq-answer">
            Yes. We source directly from Chinese automotive manufacturers and
            authorized distributors. All our parts come with proper
            documentation and are 100% genuine OEM or certified aftermarket
            components.
          </div>
        </div>
        <div class="faq-item reveal">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you deliver cars outside Kano?
            <div class="faq-icon">+</div>
          </div>
          <div class="faq-answer">
            Absolutely! We deliver nationwide across Nigeria. Delivery costs
            depend on location. We also work with trusted logistics partners to
            ensure safe delivery to your doorstep.
          </div>
        </div>
        <div class="faq-item reveal">
          <div class="faq-question" onclick="toggleFaq(this)">
            What warranty comes with new cars?
            <div class="faq-icon">+</div>
          </div>
          <div class="faq-answer">
            All new cars come with the manufacturer's standard warranty,
            typically 3 years or 100,000km. We also offer extended warranty
            packages through our after-sales program.
          </div>
        </div>
        <div class="faq-item reveal">
          <div class="faq-question" onclick="toggleFaq(this)">
            Can I trade in my current vehicle?
            <div class="faq-icon">+</div>
          </div>
          <div class="faq-answer">
            Yes! Our trade-in program accepts vehicles in any condition. We'll
            give you a fair market valuation and apply it toward your new
            purchase. Contact us with your vehicle details to get started.
          </div>
        </div>
      </section>
    </div>

    <!-- ===================== FOOTER (on all pages) ===================== -->
    <footer>
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">JIG AUTOS</div>
          <div class="footer-brand-sub">
            Johniyke Global Autos & Chinese Spare Parts
          </div>
          <p class="footer-brand-desc">
            Global's premier destination for Chinese automobiles and genuine
            spare parts. Quality you can trust, prices you'll love.
          </p>
          <div class="footer-motto">✦ God Is Still Saying Something ✦</div>
        </div>
        <div>
          <div class="footer-col-title">Quick Links</div>
          <ul class="footer-links">
            <li><a href="{{url('/')}}" onclick="showPage('home')">Home</a></li>
            <li><a href="#" onclick="showPage('about')">About Us</a></li>
            <li><a href="#" onclick="showPage('services')">Services</a></li>
            <li><a href="#" onclick="showPage('inventory')">Inventory</a></li>
            <li><a href="#" onclick="showPage('contact')">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <div class="footer-col-title">Car Brands</div>
          <ul class="footer-links">
            <li>
              <a href="#" onclick="showPage('inventory')">BYD Electric</a>
            </li>
            <li><a href="#" onclick="showPage('inventory')">MG Motor</a></li>
            <li><a href="#" onclick="showPage('inventory')">JAC Motors</a></li>
            <li><a href="#" onclick="showPage('inventory')">Chery</a></li>
            <li>
              <a href="#" onclick="showPage('inventory')">Geely & More</a>
            </li>
          </ul>
        </div>
        <div>
          <div class="footer-col-title">Contact</div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">📍</span>
            <span
              >4th Floor, 38 Xinhong Street, Zhongshan 8 Road, Liwan District,
              Guangzhou City.</span
            >
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">📍</span>
            <span>No 19 olakunle street papa ajao mushin lagos, Nigeria</span>
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">📞</span>
            <span>+234-8032828460</span>
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">📞</span>
            <span>+86-19510951256</span>
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">📧</span>
            <span>info@jigautos.com</span>
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon">⏰</span>
            <span>Mon–Sat: 8AM–7PM</span>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="footer-copy">
          © 2026 <span>JIG Autos</span>. All rights reserved.
        </div>
        <div class="footer-tagline">
          Johniyke Global Autos ✦ God Is Still Saying Something
        </div>
      </div>
    </footer>

    <script src="{{asset('JIG_AUTOS/js/script.js')}}"></script>
  </body>
</html>
