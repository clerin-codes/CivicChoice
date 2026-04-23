<?php
// PROJECT: CivicChoice | Reusable footer — include at bottom of every page
?>
</main>

<style>
/* ── CivicChoice Footer ────────────────────────────────────────────── */
.cf {
  margin-top: 5rem;
  background: #2d2d2d;
  color: #d1cdc7;
  border-top: 4px solid #2d2d2d;
  font-family: 'Patrick Hand', cursive;
  position: relative;
  overflow: hidden;
}
/* dot-grid overlay */
.cf::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(255,255,255,0.055) 1px, transparent 1px);
  background-size: 22px 22px;
  pointer-events: none;
}

/* ── inner row ── */
.cf-inner {
  position: relative;
  max-width: 1100px;
  margin: 0 auto;
  padding: 3.5rem 2rem 3rem;
  display: flex;
  flex-wrap: wrap;
  gap: 3rem;
  justify-content: space-between;
  align-items: flex-start;
}

/* ── brand column ── */
.cf-brand {
  display: flex;
  flex-direction: column;
  gap: 0.7rem;
  max-width: 280px;
  flex: 1 1 220px;
}
.cf-logo-link {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  text-decoration: none;
}
.cf-logo-img {
  width: 38px;
  height: 38px;
  min-width: 38px;
  max-width: 38px;
  object-fit: contain;
  border-radius: 8px;
  border: 2px solid rgba(255,255,255,0.18);
  flex: 0 0 38px;
  display: block;
  transition: transform 0.2s ease;
}
.cf-logo-link:hover .cf-logo-img {
  transform: rotate(-6deg) scale(1.1);
}
.cf-wordmark {
  font-family: 'Kalam', cursive;
  font-size: 1.5rem;
  font-weight: 700;
  color: #7aaee8;
  line-height: 1;
  text-decoration: none;
}
.cf-wordmark span { color: #ff7a7a; }
.cf-desc {
  font-size: 0.93rem;
  color: #9ca3af;
  line-height: 1.65;
  margin: 0;
}
.cf-badge {
  display: inline-block;
  background: rgba(255,255,255,0.07);
  border: 1px dashed rgba(255,255,255,0.18);
  border-radius: 99px;
  padding: 0.25rem 0.85rem;
  font-size: 0.8rem;
  color: #9ca3af;
  letter-spacing: 0.04em;
  width: fit-content;
}

/* ── nav group ── */
.cf-nav {
  display: flex;
  gap: 3.5rem;
  flex-wrap: wrap;
  flex: 1 1 auto;
  justify-content: flex-end;
}
.cf-col {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  min-width: 100px;
}
.cf-col-heading {
  font-family: 'Kalam', cursive;
  font-size: 0.88rem;
  font-weight: 700;
  color: #f3f0eb;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  margin: 0 0 0.3rem;
  padding-bottom: 0.4rem;
  border-bottom: 2px dashed rgba(255,255,255,0.12);
}
.cf-col a {
  font-family: 'Patrick Hand', cursive;
  font-size: 0.97rem;
  color: #9ca3af;
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 0.35rem;
  transition: color 0.15s, gap 0.15s;
}
.cf-col a::before {
  content: '›';
  opacity: 0;
  font-size: 1.1rem;
  color: #7aaee8;
  transition: opacity 0.15s, transform 0.15s;
  transform: translateX(-4px);
  line-height: 1;
}
.cf-col a:hover {
  color: #f3f0eb;
  gap: 0.55rem;
  text-decoration: none;
}
.cf-col a:hover::before {
  opacity: 1;
  transform: translateX(0);
}

/* ── divider ── */
.cf-divider {
  position: relative;
  max-width: 1100px;
  margin: 0 auto;
  border: none;
  border-top: 2px dashed rgba(255,255,255,0.09);
}

/* ── bottom bar ── */
.cf-bottom {
  position: relative;
  max-width: 1100px;
  margin: 0 auto;
  padding: 1.1rem 2rem;
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem 2rem;
  align-items: center;
  justify-content: space-between;
}
.cf-copyright {
  font-family: 'Patrick Hand', cursive;
  font-size: 0.88rem;
  color: #6b7280;
  margin: 0;
}
.cf-bottom-links {
  display: flex;
  gap: 1.25rem;
}
.cf-bottom-links a {
  font-family: 'Patrick Hand', cursive;
  font-size: 0.85rem;
  color: #6b7280;
  text-decoration: none;
  transition: color 0.15s;
}
.cf-bottom-links a:hover {
  color: #d1cdc7;
  text-decoration: none;
}

/* ── responsive ── */
@media (max-width: 640px) {
  .cf-inner  { padding: 2.5rem 1.25rem 2rem; gap: 2rem; }
  .cf-brand  { max-width: 100%; }
  .cf-nav    { justify-content: flex-start; gap: 2rem; }
  .cf-bottom { padding: 1rem 1.25rem; flex-direction: column; align-items: flex-start; }
}
</style>

<!-- ============================================================ FOOTER -->
<footer class="cf" role="contentinfo">
  <div class="cf-inner">

    <!-- ── Brand ── -->
    <div class="cf-brand">
      <a href="/civicChoice/index.php" class="cf-logo-link" aria-label="CivicChoice home">
        <img src="/civicChoice/assets/logo.png" alt=""
             class="cf-logo-img" width="38" height="38">
        <span class="cf-wordmark">Civic<span>Choice</span></span>
      </a>
      <p class="cf-desc">
        Discover, celebrate, and vote on the best local cultural products,
        events, and services in your community.
      </p>
      <span class="cf-badge">&#127912; Celebrating Local Culture</span>
    </div>

    <!-- ── Nav columns ── -->
    <nav class="cf-nav" aria-label="Footer navigation">

      <div class="cf-col">
        <span class="cf-col-heading">Explore</span>
        <a href="/civicChoice/index.php">Home</a>
        <a href="/civicChoice/top_rated.php">Top Rated</a>
        <a href="/civicChoice/vote.php">Vote Now</a>
      </div>

      <div class="cf-col">
        <span class="cf-col-heading">Account</span>
        <a href="/civicChoice/register.php">Register</a>
        <a href="/civicChoice/login.php">Login</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="/civicChoice/profile.php">My Profile</a>
        <?php endif; ?>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
          <a href="/civicChoice/admin/dashboard.php">Admin Panel</a>
        <?php endif; ?>
      </div>

    </nav>
  </div>

  <hr class="cf-divider">

  <!-- ── Bottom bar ── -->
  <div class="cf-bottom">
    <p class="cf-copyright">
      &copy; <?= date('Y') ?> CivicChoice &mdash; All rights reserved.
    </p>
    <div class="cf-bottom-links">
      <a href="/civicChoice/index.php">Home</a>
      <a href="/civicChoice/top_rated.php">Top Rated</a>
      <a href="/civicChoice/register.php">Register</a>
    </div>
  </div>
</footer>
<!-- ============================================================ / FOOTER -->

</body>
</html>
