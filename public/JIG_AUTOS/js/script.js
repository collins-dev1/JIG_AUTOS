// ===== CURSOR =====
const cursor = document.getElementById("cursor");
const ring = document.getElementById("cursorRing");
let cx = 0,
  cy = 0,
  rx = 0,
  ry = 0;

document.addEventListener("mousemove", (e) => {
  cx = e.clientX;
  cy = e.clientY;
  cursor.style.left = cx + "px";
  cursor.style.top = cy + "px";
});

function lerpRing() {
  rx += (cx - rx) * 0.15;
  ry += (cy - ry) * 0.15;
  ring.style.left = rx + "px";
  ring.style.top = ry + "px";
  requestAnimationFrame(lerpRing);
}
lerpRing();

document
  .querySelectorAll(
    "a,button,.car-card,.value-card,.service-card,.part-item,.faq-question,.social-link,.filter-btn,.testimonial-card",
  )
  .forEach((el) => {
    el.addEventListener("mouseenter", () => {
      cursor.classList.add("hovered");
      ring.classList.add("hovered");
    });
    el.addEventListener("mouseleave", () => {
      cursor.classList.remove("hovered");
      ring.classList.remove("hovered");
    });
  });

// ===== PRELOADER =====
const fill = document.getElementById("preloaderFill");
const pct = document.getElementById("preloaderPct");
let progress = 0;
const interval = setInterval(() => {
  progress += Math.random() * 4 + 1;
  if (progress >= 100) {
    progress = 100;
    clearInterval(interval);
    finishLoad();
  }
  fill.style.width = progress + "%";
  pct.textContent = Math.floor(progress) + "%";
}, 60);

function finishLoad() {
  setTimeout(() => {
    document.getElementById("preloader").classList.add("hidden");
    document.body.style.cursor = "none";
    triggerReveal();
  }, 400);
}

// ===== PARTICLES =====
const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");
let W,
  H,
  particles = [];

function resizeCanvas() {
  W = canvas.width = window.innerWidth;
  H = canvas.height = window.innerHeight;
}
window.addEventListener("resize", resizeCanvas);
resizeCanvas();

for (let i = 0; i < 70; i++) {
  particles.push({
    x: Math.random() * W,
    y: Math.random() * H,
    r: Math.random() * 1.5 + 0.3,
    vx: (Math.random() - 0.5) * 0.3,
    vy: (Math.random() - 0.5) * 0.3,
    o: Math.random() * 0.4 + 0.1,
  });
}

function drawParticles() {
  ctx.clearRect(0, 0, W, H);
  particles.forEach((p) => {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(212,175,55,${p.o})`;
    ctx.fill();
    p.x += p.vx;
    p.y += p.vy;
    if (p.x < 0 || p.x > W) p.vx *= -1;
    if (p.y < 0 || p.y > H) p.vy *= -1;
  });
  requestAnimationFrame(drawParticles);
}
drawParticles();

// ===== NAV SCROLL =====
window.addEventListener("scroll", () => {
  if (window.scrollY > 60)
    document.getElementById("navbar").classList.add("scrolled");
  else document.getElementById("navbar").classList.remove("scrolled");
});

// ===== PAGE NAVIGATION =====
function showPage(name) {
  document
    .querySelectorAll(".page")
    .forEach((p) => p.classList.remove("active"));
  document.getElementById("page-" + name).classList.add("active");
  document
    .querySelectorAll(".nav-links a")
    .forEach((a) => a.classList.remove("active"));
  const navEl = document.getElementById("nav-" + name);
  if (navEl) navEl.classList.add("active");
  window.scrollTo({ top: 0, behavior: "smooth" });
  setTimeout(triggerReveal, 100);
}

function closeMobileNav() {
  document.getElementById("mobileOverlay").classList.remove("open");
}

// ===== REVEAL ON SCROLL =====
function triggerReveal() {
  const reveals = document.querySelectorAll(".page.active .reveal");
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e, i) => {
        if (e.isIntersecting) {
          setTimeout(() => e.target.classList.add("visible"), i * 80);
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.1 },
  );
  reveals.forEach((el) => {
    el.classList.remove("visible");
    io.observe(el);
  });
}

window.addEventListener("scroll", triggerReveal);

// ===== COUNTER ANIMATION =====
function animateCounters() {
  document.querySelectorAll("[data-count]").forEach((el) => {
    const target = +el.getAttribute("data-count");
    let current = 0;
    const step = target / 60;
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent =
        Math.floor(current) +
        (el.parentElement.nextElementSibling.textContent.includes("%")
          ? ""
          : "+");
    }, 25);
  });
}
setTimeout(animateCounters, 1200);

// ===== FAQ TOGGLE =====
function toggleFaq(el) {
  const item = el.parentElement;
  const isOpen = item.classList.contains("open");
  document
    .querySelectorAll(".faq-item")
    .forEach((i) => i.classList.remove("open"));
  if (!isOpen) item.classList.add("open");
}

// ===== FILTER INVENTORY =====
function filterCars(cat, btn) {
  document.querySelectorAll(".filter-btn").forEach((b) => {
    b.style.background = "transparent";
    b.style.color = "var(--gold)";
  });
  btn.style.background = "var(--gold)";
  btn.style.color = "var(--black)";

  document.querySelectorAll("#inventoryGrid .car-card").forEach((card) => {
    if (cat === "all" || (card.dataset.cat && card.dataset.cat.includes(cat))) {
      card.style.display = "block";
      setTimeout(() => (card.style.opacity = "1"), 50);
    } else {
      card.style.opacity = "0";
      setTimeout(() => (card.style.display = "none"), 300);
    }
  });
}

// ===== CONTACT FORM =====
function submitForm() {
  const fname = document.getElementById("fname").value.trim();
  const email = document.getElementById("email").value.trim();
  const message = document.getElementById("message").value.trim();

  if (!fname || !email || !message) {
    alert("Please fill in all required fields.");
    return;
  }

  document.getElementById("contactFormContainer").style.display = "none";
  document.getElementById("formSuccess").classList.add("show");
}

// ===== INIT =====
document.addEventListener("DOMContentLoaded", () => {
  setTimeout(triggerReveal, 1500);
  document.getElementById("navbar").classList.remove("scrolled");
});
