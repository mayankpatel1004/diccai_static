<?php include 'header.php';?>
<style>
:root {
    --navy: #102a43;
    --blue: #1769aa;
    --teal: #0e8a8a;
    --ink: #243447;
    --muted: #66788a;
    --paper: #f4f7fb;
    --line: #e2e8f0;
    --white: #fff;
}

* {
    box-sizing: border-box
}

html {
    scroll-behavior: smooth
}

body {
    margin: 0;
    background: var(--paper);
    color: var(--ink);
    font: 16px/1.65 Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif
}

a {
    color: inherit
}

.hero {
    background: linear-gradient(120deg, #102a43, #1769aa 65%, #0e8a8a);
    color: #fff;
    padding: 64px 22px 54px
}

.wrap {
    width: min(1160px, calc(100% - 36px));
    margin: auto
}

.brandline {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
    font-size: .85rem;
    opacity: .9
}

.brandmark {
    width: 42px;
    height: 42px;
    border: 1px solid #ffffff80;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 1.1rem
}

.hero h1 {
    font-size: clamp(2.2rem, 5vw, 4rem);
    line-height: 1.08;
    margin: 26px 0 14px;
    max-width: 850px
}

.hero p {
    max-width: 760px;
    color: #e7f1fa;
    font-size: 1.1rem;
    margin: 0
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 28px
}

.hero-actions a {
    text-decoration: none;
    border: 1px solid #ffffff88;
    padding: 10px 16px;
    border-radius: 9px;
    font-weight: 650
}

.hero-actions a.primary {
    background: #fff;
    color: var(--navy);
    border-color: #fff
}

.intro {
    padding: 38px 0 10px
}

.section-kicker {
    color: var(--teal);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .12em;
    font-size: .75rem
}

.intro h2,
.support h2 {
    font-size: clamp(1.7rem, 3vw, 2.35rem);
    color: var(--navy);
    margin: 6px 0 10px
}

.intro p {
    max-width: 850px;
    color: var(--muted);
    margin: 0
}

.event-list {
    display: grid;
    gap: 22px;
    padding: 26px 0 54px
}

.event-card {
    display: grid;
    grid-template-columns: minmax(260px, 38%) 1fr;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 28px #102a430c
}

.event-gallery {
    background: #eaf0f6;
    display: grid;
    align-content: start;
    gap: 8px;
    padding: 10px;
    grid-template-columns: 1fr
}

.event-image {
    width: 100%;
    height: auto;
    max-height: 460px;
    object-fit: contain;
    background: #fff;
    border-radius: 9px;
    display: block;
    cursor: pointer
}

.event-content {
    padding: 28px 30px
}

.eyebrow {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    font-weight: 800;
    color: var(--teal)
}

.event-content h2 {
    font-size: 1.55rem;
    line-height: 1.25;
    color: var(--navy);
    margin: 8px 0 12px
}

.meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 20px;
    color: var(--muted);
    font-size: .88rem;
    margin-bottom: 16px
}

.meta i {
    color: var(--blue);
    margin-right: 5px
}

.event-content p {
    margin: 0 0 18px
}

.event-content h3 {
    font-size: 1rem;
    color: var(--navy);
    margin: 14px 0 6px
}

.event-content ul {
    padding-left: 20px;
    margin: 0
}

.event-content li {
    padding: 2px 0
}

.programme {
    background: #eaf2f8;
    padding: 44px 0
}

.programme-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 22px
}

.programme-item {
    background: #fff;
    border: 1px solid var(--line);
    padding: 18px;
    border-radius: 14px
}

.programme-item i {
    font-size: 1.25rem;
    color: var(--teal);
    margin-bottom: 10px
}

.programme-item h3 {
    font-size: 1rem;
    color: var(--navy);
    margin: 4px 0
}

.programme-item p {
    color: var(--muted);
    font-size: .92rem;
    margin: 0
}

.support {
    padding: 46px 0
}

.support-intro {
    color: var(--muted);
    max-width: 820px
}

.support-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-top: 22px
}

.support-card {
    margin: 0;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden
}

.support-image {
    width: 100%;
    height: 230px;
    object-fit: contain;
    background: #edf2f7;
    display: block;
    cursor: pointer
}

.support-card figcaption {
    padding: 10px 12px;
    font-size: .86rem;
    color: var(--muted)
}

.note {
    background: #fff;
    border-left: 4px solid var(--teal);
    padding: 16px 18px;
    border-radius: 8px;
    color: var(--muted);
    margin: 24px 0
}

footer {
    background: var(--navy);
    color: #d8e5f0;
    padding: 26px 0;
    font-size: .9rem
}

footer p {
    margin: 4px 0
}

@media(max-width:820px) {
    .event-card {
        grid-template-columns: 1fr
    }

    .event-gallery {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr))
    }

    .programme-grid {
        grid-template-columns: repeat(2, 1fr)
    }

    .support-grid {
        grid-template-columns: repeat(2, 1fr)
    }
}

@media(max-width:520px) {
    .hero {
        padding: 44px 0
    }

    .event-content {
        padding: 22px 18px
    }

    .programme-grid,
    .support-grid {
        grid-template-columns: 1fr
    }

    .support-image {
        height: 260px
    }
}

@media print {
    body {
        background: #fff
    }

    .hero {
        padding: 28px
    }

    .event-card {
        break-inside: avoid;
        box-shadow: none
    }

    .hero-actions {
        display: none
    }

    .lightbox {
        display: none !important
    }
}

/* ---- Lightbox styles ---- */
.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(8, 18, 30, .94);
    align-items: center;
    justify-content: center;
    padding: 16px;
    touch-action: pan-y pinch-zoom;
}

.lightbox.open {
    display: flex;
}

.lightbox-stage {
    position: relative;
    max-width: 94vw;
    max-height: 88vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.lightbox-image {
    display: block;
    max-width: 94vw;
    max-height: 78vh;
    width: auto;
    height: auto;
    object-fit: contain;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 18px 50px rgba(0, 0, 0, .55);
    -webkit-user-select: none;
    user-select: none;
}

.lightbox-caption {
    margin: 12px 0 0;
    color: #e7f1fa;
    font-size: .9rem;
    text-align: center;
    max-width: 90vw;
    line-height: 1.4;
}

.lightbox-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 0;
    background: rgba(255, 255, 255, .16);
    color: #fff;
    font-size: 1.4rem;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    -webkit-tap-highlight-color: transparent;
    transition: background .18s ease;
}

.lightbox-btn:hover,
.lightbox-btn:focus-visible {
    background: rgba(255, 255, 255, .32);
    outline: none;
}

.lightbox-prev {
    left: max(8px, 2vw);
}

.lightbox-next {
    right: max(8px, 2vw);
}

.lightbox-close {
    position: absolute;
    top: max(10px, env(safe-area-inset-top));
    right: max(10px, env(safe-area-inset-right));
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 0;
    background: rgba(255, 255, 255, .16);
    color: #fff;
    font-size: 1.5rem;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    -webkit-tap-highlight-color: transparent;
    transition: background .18s ease;
    z-index: 2;
}

.lightbox-close:hover,
.lightbox-close:focus-visible {
    background: rgba(255, 255, 255, .32);
    outline: none;
}

.lightbox-counter {
    position: absolute;
    bottom: max(12px, env(safe-area-inset-bottom));
    left: 50%;
    transform: translateX(-50%);
    color: #cfe6f5;
    font-size: .82rem;
    letter-spacing: .04em;
    background: rgba(0, 0, 0, .35);
    padding: 5px 14px;
    border-radius: 999px;
    white-space: nowrap;
}

@media(max-width:600px) {
    .lightbox {
        padding: 8px;
    }

    .lightbox-image {
        max-width: 96vw;
        max-height: 72vh;
    }

    .lightbox-btn {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }

    .lightbox-close {
        width: 40px;
        height: 40px;
        font-size: 1.35rem;
    }

    .lightbox-caption {
        font-size: .82rem;
        margin-top: 8px;
    }
}

@media(max-height:520px) {
    .lightbox-image {
        max-height: 70vh;
    }

    .lightbox-caption {
        display: none;
    }
}
</style>
<header class="hero">
    <div class="wrap">
        <div class="brandline"><span class="brandmark"><i class="fa-solid fa-hands-holding-circle"></i></span> Divyang
            Indian Chamber of Commerce & Industry</div>
        <h1>Events, Initiatives & Community Impact</h1>
        <p>Stories of inclusive entrepreneurship, accessible services, education, sports and community welfare. This
            page presents the supplied newspaper coverage and programme material in English.</p>
        <div class="hero-actions"><a class="primary" href="#events"><i class="fa-solid fa-calendar-days"></i> Explore
                events</a><a href="#programmes"><i class="fa-solid fa-lightbulb"></i> Our initiatives</a><a
                href="#gallery"><i class="fa-regular fa-images"></i> Photo gallery</a></div>
    </div>
</header>

<main>
    <section class="intro wrap" id="events">
        <span class="section-kicker">News & documentation</span>
        <h2>Events and initiatives</h2>
        <p>Each item below is presented as an individual event or initiative based on the headings and readable text in
            the supplied images. Dates and locations are shown only where the source material supports them.</p>
    </section>
    <section class="event-list wrap">

        <article class="event-card" id="inclusive-entrepreneurship">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.55 PM (1).jpeg"
                    alt="Entrepreneurship for Self-Reliance" loading="lazy">
                <img class="event-image" src="images/WhatsApp Image 2026-12-18 at 9.02.55 PM.jpeg"
                    alt="Entrepreneurship for Self-Reliance" loading="lazy">
            </div>
            <div class="event-content">
                <span class="eyebrow">Flagship Initiative</span>
                <h2>Entrepreneurship for Self-Reliance</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> Date not specified</span><span><i
                            class="fa-solid fa-location-dot"></i> India</span></div>
                <p>DICCAI’s entrepreneurship programme is designed to help persons with disabilities become capable,
                    self-reliant entrepreneurs. It promotes livelihood generation, skills training, innovation and
                    inclusive participation by building accessible business opportunities and support systems.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Promote entrepreneurship among persons with disabilities.</li>
                    <li>Generate self-employment and sustainable livelihood opportunities.</li>
                    <li>Support skill development and vocational training.</li>
                    <li>Encourage inclusive participation in business.</li>
                    <li>Develop practical livelihood models such as Divya Stall and Divya VIP Mart.</li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="soham-udyog-partnership">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.53 PM.jpeg"
                    alt="DICCAI–Soham Udyog Partnership for Divyang Employment" loading="lazy">
                <img class="event-image" src="images/WhatsApp Image 2026-12-18 at 9.02.54 PM.jpeg"
                    alt="DICCAI–Soham Udyog Partnership for Divyang Employment" loading="lazy">
                <img class="event-image" src="images/WhatsApp Image 2026-12-18 at 9.02.52 PM (1).jpeg"
                    alt="DICCAI–Soham Udyog Partnership for Divyang Employment" loading="lazy">
            </div>
            <div class="event-content">
                <span class="eyebrow">Industry Partnership</span>
                <h2>DICCAI–Soham Udyog Partnership for Divyang Employment</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> Date not specified</span><span><i
                            class="fa-solid fa-location-dot"></i> India</span></div>
                <p>DICCAI announced a collaboration with Soham Udyog to create employment and enterprise opportunities
                    for persons with disabilities. The coverage describes support for making and selling food products,
                    including khada masala, green tea, dehydrated sprouts, flour, spices, papad and other items. The
                    initiative aims to connect Divyang entrepreneurs with established product businesses and markets.
                </p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Create work and business opportunities through an industry partnership.</li>
                    <li>Support the development and sale of food products.</li>
                    <li>Connect persons with disabilities with established brands, NGOs and business networks.</li>
                    <li>Encourage sustainable income and self-reliance.</li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="divyang-cricket">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.53 PM (1).jpeg" alt="Divyang Cricket Team Achievement"
                    loading="lazy"></div>
            <div class="event-content">
                <span class="eyebrow">Sports &amp; Inclusion</span>
                <h2>Divyang Cricket Team Achievement</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> December 7, 2023 (newspaper edition
                        date)</span><span><i class="fa-solid fa-location-dot"></i> Location not specified</span></div>
                <p>A newspaper photograph documents a Divyang cricket team with its trophy. The accompanying Marathi
                    caption describes a cricket competition organised to encourage young persons with disabilities to
                    participate in sport and experience the joy of playing as a team. The image records the team and its
                    achievement; the exact competition name and match details are not legible in the supplied clipping.
                </p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Celebrate the participation and achievement of a Divyang cricket team.</li>
                    <li>Promote confidence, teamwork and inclusion through sport.</li>
                    <li>Recognise opportunities for young people with disabilities to take part in community activities.
                    </li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="home-vaccination">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.56 PM.jpeg"
                    alt="At-Home COVID-19 Vaccination Initiative for Persons with Disabilities" loading="lazy"></div>
            <div class="event-content">
                <span class="eyebrow">Community Health Initiative</span>
                <h2>At-Home COVID-19 Vaccination Initiative for Persons with Disabilities</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> May 30 (year not clearly stated in
                        clipping)</span><span><i class="fa-solid fa-location-dot"></i> Pune, India</span></div>
                <p>A Marathi newspaper report describes an effort by DICCAI, with support from industry and community
                    participants, to make COVID-19 vaccination accessible to persons with disabilities at their homes.
                    The initiative aimed to reduce travel and access barriers by arranging vaccination support where
                    beneficiaries lived.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Improve access to COVID-19 vaccination for persons with disabilities.</li>
                    <li>Reduce the need for beneficiaries to travel to vaccination centres.</li>
                    <li>Coordinate with community members and supporting organisations.</li>
                    <li>Promote accessible public-health services.</li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="painting-competition">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.56 PM (1).jpeg"
                    alt="DICCAI Inter-School Painting Competition &amp; Prize Distribution" loading="lazy"></div>
            <div class="event-content">
                <span class="eyebrow">Arts, Education &amp; Recognition</span>
                <h2>DICCAI Inter-School Painting Competition &amp; Prize Distribution</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> March 16, 2025 (newspaper edition
                        date)</span><span><i class="fa-solid fa-location-dot"></i> Pune, India</span></div>
                <p>DICCAI organised an inter-school painting competition to encourage students with disabilities to
                    explore and showcase their artistic abilities. The newspaper feature reports that winners received
                    certificates, awards and cash prizes in a prize distribution ceremony.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Provide students with disabilities a platform to express their creativity.</li>
                    <li>Encourage artistic learning and confidence.</li>
                    <li>Recognise winning participants with certificates, awards and cash prizes.</li>
                    <li>Promote inclusive participation in school and cultural activities.</li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="food-security-proposal">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.53 PM.jpeg"
                    alt="Proposal for Lifelong Food Security for Divyang and Vulnerable Citizens" loading="lazy">
                <img class="event-image" src="images/WhatsApp Image 2026-12-18 at 9.02.54 PM.jpeg"
                    alt="Proposal for Lifelong Food Security for Divyang and Vulnerable Citizens" loading="lazy">
            </div>
            <div class="event-content">
                <span class="eyebrow">Policy &amp; Social Welfare</span>
                <h2>Proposal for Lifelong Food Security for Divyang and Vulnerable Citizens</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> Date not specified</span><span><i
                            class="fa-solid fa-location-dot"></i> India</span></div>
                <p>The newspaper coverage records a proposal by DICCAI founder-president Raghunath Yemul Guruji, with
                    the guidance of Dr. Vijay Bhatkar, urging the government and insurance companies to consider a
                    long-term food-security policy for persons with disabilities, senior citizens, orphans and people in
                    need. The proposal envisages affordable food grains through a low-premium arrangement, including
                    continued support if a policyholder later becomes disabled, orphaned or seriously ill. This is
                    presented as a proposal, not as an implemented or approved policy.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Advocate affordable, long-term access to essential food grains.</li>
                    <li>Explore a low-premium food-security model beginning early in life.</li>
                    <li>Provide continued support to people who become disabled or otherwise vulnerable.</li>
                    <li>Encourage government and insurance-sector participation.</li>
                </ul>
            </div>
        </article>
        <article class="event-card" id="leadership-felicitation">
            <div class="event-gallery"><img class="event-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.54 PM (1).jpeg"
                    alt="DICCAI Leadership Recognised at a Felicitation Event" loading="lazy"></div>
            <div class="event-content">
                <span class="eyebrow">Recognition</span>
                <h2>DICCAI Leadership Recognised at a Felicitation Event</h2>
                <div class="meta"><span><i class="fa-regular fa-calendar"></i> December 30, 2024 (newspaper issue
                        date)</span><span><i class="fa-solid fa-location-dot"></i> Pune, India</span></div>
                <p>A Times of India photo feature includes DICCAI representatives Raghunath Yemul and Neelima Yemul
                    among individuals shown receiving recognition. The supplied image caption identifies them with the
                    Divyang Indian Chamber of Commerce &amp; Industry. The exact award title and event name are not
                    readable in the photograph, so they have not been assumed.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Acknowledge the work of DICCAI representatives in the wider business and community ecosystem.
                    </li>
                    <li>Highlight public recognition of inclusive enterprise and social-impact leadership.</li>
                </ul>
            </div>
        </article>
    </section>

    <section class="programme" id="programmes">
        <div class="wrap">
            <span class="section-kicker">DICCAI initiatives</span>
            <h2 style="color:var(--navy);margin:6px 0 8px">Entrepreneurship for self-reliance</h2>
            <p style="color:var(--muted);max-width:820px;margin:0">The programme poster describes a connected ecosystem
                of accessible services and enterprise opportunities. The following initiative names are rendered in
                English.</p>
            <div class="programme-grid">
                <div class="programme-item"><i class="fa-solid fa-house"></i>
                    <h3>Divya Samarth Gram</h3>
                    <p>Accessible housing, education and care.</p>
                </div>
                <div class="programme-item"><i class="fa-solid fa-industry"></i>
                    <h3>Divya Samarth Industry</h3>
                    <p>Divyang-led production and sales.</p>
                </div>
                <div class="programme-item"><i class="fa-solid fa-restroom"></i>
                    <h3>Divya Service Lounge</h3>
                    <p>Accessible toilets and waiting rooms.</p>
                </div>
                <div class="programme-item"><i class="fa-solid fa-store"></i>
                    <h3>Divya Smart Stall & VIP Mart</h3>
                    <p>Retail stalls and online sales.</p>
                </div>
                <div class="programme-item"><i class="fa-solid fa-landmark"></i>
                    <h3>Divya Temple Service</h3>
                    <p>Paid guide roles under temple arrangements.</p>
                </div>
                <div class="programme-item"><i class="fa-solid fa-award"></i>
                    <h3>Divya Prerna Service Award</h3>
                    <p>Awards, honoraria and enterprise support.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="support wrap" id="gallery">
        <span class="section-kicker">Additional photographs</span>
        <h2>People & supporting photographs</h2>
        <p class="support-intro">These supplied photographs appear to be portraits or supporting documentation. They are
            retained unchanged and are not assigned names or roles where the image itself does not provide reliable
            identification.</p>
        <div class="support-grid">
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.57 PM.jpeg" alt="DICCAI leadership portrait"
                    loading="lazy">
                <figcaption>DICCAI leadership portrait</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.57 PM (1).jpeg" alt="DICCAI leadership portrait"
                    loading="lazy">
                <figcaption>DICCAI leadership portrait</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.58 PM.jpeg" alt="DICCAI leadership portrait"
                    loading="lazy">
                <figcaption>DICCAI leadership portrait</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.58 PM (1).jpeg" alt="DICCAI leadership portrait"
                    loading="lazy">
                <figcaption>DICCAI leadership portrait</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.59 PM.jpeg" alt="Presentation photograph"
                    loading="lazy">
                <figcaption>Presentation photograph</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.02.59 PM (1).jpeg" alt="Portrait photograph"
                    loading="lazy">
                <figcaption>Portrait photograph</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.03.00 PM.jpeg" alt="Portrait photograph" loading="lazy">
                <figcaption>Portrait photograph</figcaption>
            </figure>
            <figure class="support-card"><img class="support-image"
                    src="images/WhatsApp Image 2026-12-18 at 9.03.02 PM.jpeg" alt="Portrait photograph" loading="lazy">
                <figcaption>Portrait photograph</figcaption>
            </figure>
        </div>
        <div class="note"><strong>Editorial note:</strong> One supplied newspaper page contains an unrelated
            OnePlusVastu real-estate advertisement and general newspaper content. It is preserved unchanged in the ZIP
            under <em>images</em>, but is not presented as a DICCAI event. Some source clippings contain Hindi or
            Marathi text; the event descriptions above are English summaries, while the original images remain unedited.
        </div>
    </section>
</main>

<!-- Lightbox markup -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer">
    <button class="lightbox-close" id="lightboxClose" type="button" aria-label="Close image viewer">&times;</button>
    <div class="lightbox-stage">
        <button class="lightbox-btn lightbox-prev" id="lightboxPrev" type="button" aria-label="Previous image">&#8249;</button>
        <img class="lightbox-image" id="lightboxImage" src="" alt="">
        <button class="lightbox-btn lightbox-next" id="lightboxNext" type="button" aria-label="Next image">&#8250;</button>
        <p class="lightbox-caption" id="lightboxCaption"></p>
    </div>
    <div class="lightbox-counter" id="lightboxCounter"></div>
</div>

<script>
/* ---- Image lightbox ---- */
(function() {
    const galleryImages = [...document.querySelectorAll('.event-image, .support-image')];
    if (!galleryImages.length) return;

    const lightbox = document.getElementById('lightbox');
    const lbImage = document.getElementById('lightboxImage');
    const lbCaption = document.getElementById('lightboxCaption');
    const lbCounter = document.getElementById('lightboxCounter');
    const btnClose = document.getElementById('lightboxClose');
    const btnPrev = document.getElementById('lightboxPrev');
    const btnNext = document.getElementById('lightboxNext');

    let currentIndex = 0;
    let lastFocused = null;

    function captionFor(img) {
        // Prefer an explicit figcaption when the image sits inside a figure
        const fig = img.closest('figure');
        const cap = fig ? fig.querySelector('figcaption') : null;
        if (cap && cap.textContent.trim()) return cap.textContent.trim();
        return img.getAttribute('alt') || '';
    }

    function showAt(index) {
        if (!galleryImages.length) return;
        currentIndex = (index + galleryImages.length) % galleryImages.length;
        const img = galleryImages[currentIndex];
        const altText = img.getAttribute('alt') || '';
        const captionText = captionFor(img);

        lbImage.src = img.currentSrc || img.src;
        lbImage.alt = altText;
        lbCaption.textContent = captionText || '';
        lbCounter.textContent = (currentIndex + 1) + ' / ' + galleryImages.length;

        // Hide navigation when only one image is available
        const multiple = galleryImages.length > 1;
        btnPrev.style.display = multiple ? 'flex' : 'none';
        btnNext.style.display = multiple ? 'flex' : 'none';
    }

    function openLightbox(img) {
        const idx = galleryImages.indexOf(img);
        if (idx === -1) return;
        lastFocused = document.activeElement;
        showAt(idx);
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
        btnClose.focus();
    }

    function closeLightbox() {
        lightbox.classList.remove('open');
        lbImage.src = '';
        document.body.style.overflow = '';
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    function nextImage() { showAt(currentIndex + 1); }
    function prevImage() { showAt(currentIndex - 1); }

    // Click / tap on an image opens the lightbox
    galleryImages.forEach(img => {
        img.setAttribute('tabindex', '0');
        img.setAttribute('role', 'button');
        img.setAttribute('aria-label', 'Open image in viewer: ' + (img.getAttribute('alt') || 'event image'));

        img.addEventListener('click', () => openLightbox(img));
        img.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(img);
            }
        });
    });

    btnClose.addEventListener('click', closeLightbox);
    btnNext.addEventListener('click', nextImage);
    btnPrev.addEventListener('click', prevImage);

    // Close when clicking the dark backdrop area
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    // Keyboard support
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') { closeLightbox(); }
        else if (e.key === 'ArrowRight') { nextImage(); }
        else if (e.key === 'ArrowLeft') { prevImage(); }
    });

    // Touch swipe support (mobile friendly)
    let touchStartX = 0;
    let touchStartY = 0;
    let touchActive = false;

    lightbox.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
        touchActive = true;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    }, { passive: true });

    lightbox.addEventListener('touchend', (e) => {
        if (!touchActive) return;
        touchActive = false;
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        // Require a clear horizontal swipe and ignore vertical scrolls
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) nextImage();
            else prevImage();
        }
    }, { passive: true });
})();
</script>
<?php include 'footer.php';?>