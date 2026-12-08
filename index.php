<?php
include("includes/header.php");
include("includes/navbar.php");
?>

<style>
  .vu-page-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .vu-hero {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5rem 1.25rem;
    background-color: #0d1526;
    background-image:
      linear-gradient(rgba(11, 17, 32, 0.74), rgba(11, 17, 32, 0.86)),
      url("assets/images/vu-bg.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #ffffff;
  }

  .vu-kicker {
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #fcd34d;
    margin-bottom: 0.85rem;
  }

  .vu-title {
    font-size: clamp(2.25rem, 4.5vw, 3.5rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    margin-bottom: 0.75rem;
  }

  .vu-subtitle {
    font-size: 1.1rem;
    color: rgba(241, 245, 249, 0.88);
    max-width: 34rem;
    margin: 0 auto 1.75rem;
  }

  .vu-divider {
    width: 64px;
    height: 1px;
    background-color: rgba(251, 191, 36, 0.55);
    margin: 0 auto 2rem;
  }

  .vu-btn {
    padding: 0.72rem 1.75rem;
    font-weight: 600;
    border-radius: 0.5rem;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }

  .vu-btn:hover {
    transform: translateY(-1px);
  }

  .vu-footer {
    background-color: #070b14;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    font-size: 0.875rem;
    padding: 1.1rem 0;
  }
</style>

<div class="vu-page-wrapper">
  <section class="vu-hero">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8 text-center">
          <p class="vu-kicker">Varendra University Central Library</p>

          <h1 class="vu-title">VU BookVerse</h1>

          <p class="vu-subtitle">
            Academic Book Catalog For Varendra University
          </p>

          <div class="vu-divider"></div>

          <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="auth/student-login.php" class="btn btn-primary vu-btn shadow">
              Student Login
            </a>

            <a href="auth/admin-login.php" class="btn btn-danger vu-btn shadow">
              Admin Login
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
   <footer class="vu-footer">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center">
      <span>&copy; <?php echo date("Y"); ?> VU BookVerse &middot; Varendra University</span>
      <span>Academic Book Catalog Portal</span>
    </div>
  </footer>
   
</div>

<?php
include("includes/footer.php");
?>