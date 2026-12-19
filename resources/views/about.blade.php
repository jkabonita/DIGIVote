<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Meet the developer and organizing committee behind DEJAVOTE, the CSPC campus election platform.">
    <title>About DEJAVOTE | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/digivo.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="about-page">
    <div class="about-shell">
        <header class="about-header">
            <div class="about-header__inner">
                <a class="about-brand" href="{{ url('/') }}" aria-label="DEJAVOTE home">
                    <img src="{{ asset('logo/image_345de637.png') }}" alt="">
                    <span><strong>DEJAVOTE</strong><small>Campus elections, made clear</small></span>
                </a>
                <nav class="about-nav" aria-label="Main navigation">
                    <a class="about-nav__link is-active" href="{{ route('about') }}" aria-current="page">About</a>
                    <a class="about-nav__link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Sign in</a>
                </nav>
            </div>
        </header>

        <main class="about-main">
            <section class="about-intro" aria-labelledby="about-title">
                <div class="about-intro__eyebrow"><i class="bi bi-building-check" aria-hidden="true"></i> Built for CSPC campus elections</div>
                <h1 id="about-title">About <span>DEJAVOTE</span></h1>
                <p>DEJAVOTE (Digital Election Joint Access Voting System) is a campus election platform built to help students access eligible ballots and help election organizers manage candidates, voting, turnout, and results in one place.</p>
                <div class="about-highlights" aria-label="Platform highlights">
                    <span><i class="bi bi-envelope-check" aria-hidden="true"></i> CSPC email sign-in</span>
                    <span><i class="bi bi-ui-checks" aria-hidden="true"></i> Eligibility-based ballots</span>
                    <span><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Turnout and results</span>
                </div>
            </section>

            <section class="about-section" aria-labelledby="developer-title">
                <div class="about-section__heading">
                    <span class="about-section__eyebrow">The person behind the platform</span>
                    <h2 id="developer-title">Developer</h2>
                </div>
                <article class="about-developer">
                    <div class="about-developer__portrait">
                        <img src="{{ asset('branding/jancee-developer.webp') }}" alt="Jancee Kenn Escuro Abonita, DEJAVOTE lead developer" loading="lazy">
                    </div>
                    <div class="about-developer__details">
                        <span class="about-pill"><i class="bi bi-code-slash" aria-hidden="true"></i> Lead Developer</span>
                        <h3>Jancee Kenn Escuro Abonita</h3>
                        <p>Led the development of DEJAVOTE for CSPC Student Affairs and Services, shaping the platform around real campus election workflows and the needs of student voters and election organizers.</p>
                        <a class="about-text-link" href="https://jancee.vercel.app" target="_blank" rel="noopener noreferrer">View developer portfolio <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </article>
            </section>

            <section class="about-section about-organizers" id="organizers" aria-labelledby="organizers-title">
                <div class="about-section__heading">
                    <span class="about-section__eyebrow">Campus organizing committee</span>
                    <h2 id="organizers-title">Organizing committee</h2>
                    <p>DEJAVOTE supports the campus election work of these CSPC organizations.</p>
                </div>
                @include('components.cspc-branding')
            </section>

            <section class="about-section about-partnership" aria-labelledby="partnership-title">
                <div class="about-section__heading">
                    <span class="about-section__eyebrow">Community partnership</span>
                    <h2 id="partnership-title">Built with student organizations</h2>
                </div>
                <div class="about-partner-card">
                    <img src="{{ asset('branding/jpcs-cspc.webp') }}" alt="JPCS CSPC Chapter logo" loading="lazy">
                    <div>
                        <span class="about-partner-card__label">In partnership with</span>
                        <h3>JPCS CSPC Chapter</h3>
                        <p>Supporting student participation through campus election activities.</p>
                    </div>
                    <i class="bi bi-people-fill about-partner-card__icon" aria-hidden="true"></i>
                </div>
            </section>
        </main>

        <footer class="about-footer">
            <div><strong>DEJAVOTE</strong><span>Secure and transparent student elections</span></div>
            <a href="{{ url('/') }}">Back to home <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </footer>
    </div>
</body>
</html>
