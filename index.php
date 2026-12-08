
<?php
include("includes/header.php");
include("includes/navbar.php");
?>

<style>

/* ==============================
   GENERAL
============================== */

.vu-page-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.vu-section {
    padding: 75px 0;
}

.vu-section-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.vu-section-subtitle {
    color: #64748b;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.7;
}


/* ==============================
   HERO SECTION
============================== */

.vu-hero {
    min-height: 620px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5rem 1.25rem;

    background-color: #0d1526;

    background-image:
        linear-gradient(
            rgba(11, 17, 32, 0.74),
            rgba(11, 17, 32, 0.86)
        ),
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
    transform: translateY(-2px);
}


/* ==============================
   LIBRARY SHOWCASE
============================== */

.library-section {
    background: #f8fafc;
}

.library-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
}

.library-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.10);
}

.library-card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    display: block;
}

.library-card-body {
    padding: 24px;
}

.library-card-body h4 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.library-card-body p {
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 0;
}


/* ==============================
   ABOUT LIBRARY
============================== */

.about-section {
    background: #ffffff;
}

.about-image {
    width: 100%;
    height: 350px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
}

.about-content h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
}

.about-content p {
    color: #64748b;
    line-height: 1.9;
    font-size: 1rem;
}

.about-label {
    color: #0d6efd;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}


/* ==============================
   FOOTER
============================== */

.vu-footer {
    background-color: #070b14;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    font-size: 0.875rem;
    padding: 1.1rem 0;
    margin-top: auto;
}


/* ==============================
   RESPONSIVE
============================== */

@media (max-width: 768px) {

    .vu-hero {
        min-height: 500px;
        padding: 4rem 1rem;
    }

    .vu-section {
        padding: 50px 0;
    }

    .library-card img {
        height: 220px;
    }

    .about-image {
        height: 260px;
        margin-bottom: 25px;
    }

}

</style>


<div class="vu-page-wrapper">


    <!-- ==============================
         1. HERO SECTION
    ============================== -->

    <section class="vu-hero">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-10 col-lg-8 text-center">

                    <p class="vu-kicker">
                        Varendra University Central Library
                    </p>

                    <h1 class="vu-title">
                        VU BookVerse
                    </h1>

                    <p class="vu-subtitle">
                        Academic Book Catalog For Varendra University
                    </p>

                    <div class="vu-divider"></div>

                    <div class="d-flex flex-wrap justify-content-center gap-3">

                        <a href="auth/student-login.php"
                           class="btn btn-primary vu-btn shadow">

                            Student Login

                        </a>

                        <a href="auth/admin-login.php"
                           class="btn btn-danger vu-btn shadow">

                            Admin Login

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ==============================
         2. LIBRARY SHOWCASE
    ============================== -->

    <section class="vu-section library-section">

        <div class="container">

            <!-- Section Heading -->

            <div class="text-center mb-5">

                <h2 class="vu-section-title">
                    Explore Our Library
                </h2>

                <p class="vu-section-subtitle">

                    Discover the learning environment and
                    academic resources of Varendra University.

                </p>

            </div>


            <div class="row g-4">


                <!-- Library Card 1 -->

                <div class="col-md-6">

                    <div class="library-card">

                        <img
                            src="assets/images/vu-bg.jpg"
                            alt="Varendra University Library Building"
                        >

                        <div class="library-card-body">

                            <h4>
                                Central Library
                            </h4>

                            <p>

                                The university library provides
                                an academic environment that supports
                                students' learning, knowledge and
                                research activities.

                            </p>

                        </div>

                    </div>

                </div>



                <!-- Library Card 2 -->

                <div class="col-md-6">

                    <div class="library-card">

                        <img
                            src="assets/images/library1.png"
                            alt="University Library"
                        >

                        <div class="library-card-body">

                            <h4>
                                Academic Resources
                            </h4>

                            <p>

                                Explore academic books and learning
                                materials across different subjects
                                and departments through VU BookVerse.

                            </p>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- ==============================
         3. ABOUT LIBRARY
    ============================== -->

    <section class="vu-section about-section">

        <div class="container">

            <div class="row align-items-center g-5">


                <!-- About Image -->

                <div class="col-md-6">

                    <img
                        src="assets/images/library1.png"
                        alt="Varendra University Academic Library"
                        class="about-image"
                    >

                </div>



                <!-- About Content -->

                <div class="col-md-6">

                    <div class="about-content">

                        <div class="about-label">

                            About VU BookVerse

                        </div>

                        <h2>

                            Discover Knowledge,
                            Explore Books

                        </h2>

                        <p>

                            VU BookVerse is an academic book
                            catalog platform designed for
                            Varendra University students.

                        </p>

                        <p>

                            The platform helps students explore
                            available academic books, discover
                            learning resources and find relevant
                            books according to their academic
                            courses and departments.

                        </p>

                        <a href="auth/student-login.php"
                           class="btn btn-primary vu-btn mt-2">

                            Explore Books

                        </a>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- ==============================
         4. FOOTER
    ============================== -->

    <footer class="vu-footer">

        <div class="container d-flex flex-column flex-sm-row
                    justify-content-between align-items-center
                    gap-2 text-center">

            <span>

                &copy; <?php echo date("Y"); ?>
                VU BookVerse &middot; Varendra University

            </span>

            <span>

                Academic Book Catalog Portal

            </span>

        </div>

    </footer>


</div>


<?php
include("includes/footer.php");
?>
