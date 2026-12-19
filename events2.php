<?php
$page_title = 'CSR Funds';
include 'header.php';
?>
<style>
:root {
    --primary: #174b82;
    --accent: #16a6a0;
    --ink: #1d2939;
    --muted: #667085;
    --line: #e7edf3;
    --bg: #f4f7fb;
}

* {
    box-sizing: border-box
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--ink);
    font-family: Arial, Helvetica, sans-serif;
    line-height: 1.65
}

.hero {
    background: linear-gradient(120deg, #123b68, #176d91);
    color: #fff;
    padding: 54px 20px 46px;
    text-align: center
}

.hero .eyebrow {
    font-size: 12px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #c8edf0;
    font-weight: 700
}

.hero h1 {
    font-size: clamp(28px, 4vw, 42px);
    line-height: 1.2;
    margin: 12px auto;
    max-width: 900px
}

.hero p {
    max-width: 780px;
    margin: 0 auto;
    color: #e5f2f7;
    font-size: 16px
}

.wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 28px 18px 60px
}

.intro {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 24px;
    box-shadow: 0 4px 18px rgba(16, 24, 40, .04)
}

.intro h2 {
    font-size: 19px;
    margin: 0 0 6px;
    color: var(--primary)
}

.intro p {
    margin: 0;
    color: var(--muted)
}

.event-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    margin: 22px 0;
    box-shadow: 0 5px 22px rgba(16, 24, 40, .045)
}

.event-content {
    padding: 24px 26px 18px
}

.event-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap
}

.category {
    display: inline-flex;
    gap: 8px;
    align-items: center;
    background: #eaf5f7;
    color: #146b78;
    border-radius: 30px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 700
}

.event-no {
    font-size: 11px;
    letter-spacing: 1.2px;
    color: #98a2b3;
    font-weight: 700
}

h2 {
    font-size: 23px;
    line-height: 1.3;
    color: #173f6b;
    margin: 14px 0 9px
}

.event-content p {
    margin: 0;
    color: #475467;
    font-size: 15px
}

.details {
    display: flex;
    gap: 12px 24px;
    flex-wrap: wrap;
    list-style: none;
    padding: 14px 0 0;
    margin: 0;
    color: #667085;
    font-size: 13px
}

.details li {
    display: flex;
    align-items: flex-start;
    gap: 8px
}

.details i {
    color: var(--accent);
    margin-top: 4px
}

.event-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
    padding: 0 22px 22px
}

.event-image {
    margin: 0;
    background: #f8fafc;
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden
}

.event-image img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 560px;
    object-fit: contain;
    background: #fff;
    cursor: pointer
}

.event-image figcaption {
    padding: 8px 10px;
    color: #7b8794;
    font-size: 11px;
    border-top: 1px solid var(--line)
}

.footer {
    text-align: center;
    color: #98a2b3;
    font-size: 12px;
    padding: 22px
}

@media(max-width:640px) {
    .hero {
        padding: 38px 16px
    }

    .event-content {
        padding: 20px 18px 14px
    }

    .event-gallery {
        padding: 0 14px 16px;
        grid-template-columns: 1fr
    }

    h2 {
        font-size: 20px
    }
}

@media print {
    body {
        background: #fff
    }

    .event-card {
        break-inside: avoid;
        box-shadow: none
    }

    .hero {
        background: #174b82 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact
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
    color: #e5f2f7;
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
    color: #c8edf0;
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
    <div class="eyebrow">Events • Inclusion • Community Impact</div>
    <h1>DICCAI – Events & Community Initiatives</h1>
    <p>A structured English-language presentation of the activities, programmes and media coverage visible in the
        supplied source images.</p>
</header>
<main class="wrap">
    <section class="intro">
        <h2>About this collection</h2>
        <p>This page organises the supplied newspaper clippings, posters and photographs into individual event entries.
            Original images are displayed unchanged, including any Marathi, Hindi or other-language text that appears
            within them. Event titles and descriptions are written in English. Dates and locations are included only
            where they can be reasonably read from the source material; otherwise they are marked as not clearly stated.
        </p>
    </section>

    <article class="event-card" id="event-01">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Livelihood &amp;
                    Inclusion</span><span class="event-no">EVENT 01</span></div>
            <h2>Divyang Self-Reliance and Livelihood Development</h2>
            <p>An initiative focused on helping persons with disabilities become economically independent through access
                to livelihood opportunities, practical support and participation in income-generating activities. The
                material highlights the importance of enabling people to earn with dignity and participate more fully in
                society.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-01.webp" alt="Original source image 1" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-02.webp" alt="Original source image 2" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-05.webp" alt="Original source image 5" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-02">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Education &amp;
                    Creativity</span><span class="event-no">EVENT 02</span></div>
            <h2>International Drawing Competition for Students with Disabilities</h2>
            <p>A drawing competition created a platform for students with disabilities to express their creativity and
                artistic abilities. Newspaper coverage describes participation by students and recognition of selected
                young artists through prizes and certificates. The initiative encourages confidence, inclusion and equal
                opportunities in creative education.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Media coverage dated 12 March
                        2025</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-03.webp" alt="Original source image 3" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-04.webp" alt="Original source image 4" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-03">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Education &amp;
                    Science</span><span class="event-no">EVENT 03</span></div>
            <h2>Scientific Demonstrations for Children with Disabilities</h2>
            <p>A science-focused learning activity introduced children with disabilities to practical demonstrations and
                interactive learning. The programme encouraged curiosity, observation and hands-on participation,
                helping students experience scientific concepts beyond classroom theory.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Media coverage dated 29 February
                        2020</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-14.webp" alt="Original source image 14" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-11.webp" alt="Original source image 11" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-18.webp" alt="Original source image 18" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-04">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Employment &amp;
                    Skills</span><span class="event-no">EVENT 04</span></div>
            <h2>Creating Employment through Mask Manufacturing</h2>
            <p>A livelihood initiative highlighted the creation of work opportunities for differently-abled people
                through the production of protective face masks. The newspaper feature describes collaboration among
                social organisations and supporters to help participants earn an income while contributing to public
                needs during the pandemic.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> During the COVID-19 period; exact
                        date not stated</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-05.webp" alt="Original source image 5" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-11.webp" alt="Original source image 11" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-05">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Health &amp;
                    Accessibility</span><span class="event-no">EVENT 05</span></div>
            <h2>Home Vaccination Support for Persons with Disabilities</h2>
            <p>A newspaper feature reports an effort to make vaccination more accessible to persons with disabilities by
                bringing vaccination support closer to their homes. The initiative reflects an inclusive approach to
                public health, with attention to people who may face mobility or access barriers.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-02.webp" alt="Original source image 2" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-05.webp" alt="Original source image 5" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-06">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Employment &amp;
                    Skills</span><span class="event-no">EVENT 06</span></div>
            <h2>Self-Reliant Divyang Employment through Skill-Based Work</h2>
            <p>The campaign promotes the use of suitable tools, training and work opportunities to help persons with
                disabilities become self-reliant. One poster specifically depicts a woman working with a sewing machine,
                illustrating how skill-based activities can support independent livelihoods.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-10.webp" alt="Original source image 10" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-07.webp" alt="Original source image 7" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-07">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Women Empowerment</span><span
                    class="event-no">EVENT 07</span></div>
            <h2>Financial Empowerment through Women&#x27;s Savings Groups</h2>
            <p>An initiative aimed at strengthening women&#x27;s financial independence through savings-group activities
                and opportunities to build sustainable income. The campaign encourages women to organise, develop
                practical skills and participate in economic activity with support from the institution.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Aatmanirbhar Bharat campaign
                        material; exact date not stated</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-07.webp" alt="Original source image 7" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-08">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Rural Livelihood</span><span
                    class="event-no">EVENT 08</span></div>
            <h2>Aatmanirbhar Farmers Initiative</h2>
            <p>A campaign message recognising farmers as an important part of India&#x27;s economy and encouraging
                self-reliance in agriculture. The poster promotes the dignity of farming and the goal of reducing
                dependence by strengthening farmers&#x27; ability to sustain their livelihoods.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Aatmanirbhar Bharat campaign
                        material; exact date not stated</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Maharashtra</span></li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-10.webp" alt="Original source image 10" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-09">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Community Welfare</span><span
                    class="event-no">EVENT 09</span></div>
            <h2>Livelihood Support for Senior Citizens</h2>
            <p>A community-support initiative focused on helping elderly people who may be living alone or facing
                financial difficulty. The campaign encourages livelihood-linked support so that senior citizens can
                improve their financial security and live with dignity.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Aatmanirbhar Bharat campaign
                        material; exact date not stated</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-10.webp" alt="Original source image 10" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-10">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Food &amp; Community
                    Service</span><span class="event-no">EVENT 10</span></div>
            <h2>Daily Prasadam and Food Distribution Programme</h2>
            <p>A food-service initiative described as daily distribution of prasadam and meals to people in need. The
                promotional material refers to multiple distribution points and community participation. The programme
                reflects a commitment to food support and service to the wider community.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Recurring initiative; schedule
                        not specified</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-08.webp" alt="Original source image 8" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-11">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Relief &amp; Humanitarian
                    Support</span><span class="event-no">EVENT 11</span></div>
            <h2>Food and Essential-Kit Distribution</h2>
            <p>Photographic coverage documents the distribution of food or essential supplies with the participation of
                volunteers and community representatives. The activity is presented as practical assistance for people
                and families who need support.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-06.webp" alt="Original source image 6" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-08.webp" alt="Original source image 8" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-12">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Recognition &amp;
                    Inclusion</span><span class="event-no">EVENT 12</span></div>
            <h2>International Day of Persons with Disabilities – Talent Felicitation</h2>
            <p>A public felicitation programme recognising the talent, achievements and contributions of persons with
                disabilities. The event photographs show participants being honoured on stage, with awards and
                certificates presented in recognition of their accomplishments and service.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> International Day of Persons with
                        Disabilities; year not clearly stated for the pictured ceremony</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-09.webp" alt="Original source image 9" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-16.webp" alt="Original source image 16" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-13">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Awareness &amp;
                    Inclusion</span><span class="event-no">EVENT 13</span></div>
            <h2>Divyang Awareness Week</h2>
            <p>A week-long awareness initiative designed to increase understanding, participation and inclusion of
                persons with disabilities. The campaign poster highlights participation by schools and students, a range
                of activities and recognition for participants. It promotes awareness, equal opportunity and positive
                community engagement.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> 3–10 December 2019</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-14.webp" alt="Original source image 14" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-16.webp" alt="Original source image 16" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-14">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Food &amp; Community
                    Service</span><span class="event-no">EVENT 14</span></div>
            <h2>Community Roti Bank Initiative</h2>
            <p>A Roti Bank initiative was presented as a community effort to help people in need access food. The poster
                refers to the inauguration at a Lions Club International, Pune gathering and acknowledges the
                involvement of DICCAI leadership and community members.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Inauguration date not clearly
                        stated in the source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-11.webp" alt="Original source image 11" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-15">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Awards &amp;
                    Recognition</span><span class="event-no">EVENT 15</span></div>
            <h2>Sir C. V. Raman Awards and Recognition Programme</h2>
            <p>A recognition programme celebrating contributions and achievements associated with science, education and
                social development. The newspaper clipping reports the presentation of Sir C. V. Raman awards, with
                dignitaries and participants attending the ceremony.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Newspaper coverage dated 15
                        December 2022</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-15.webp" alt="Original source image 15" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-13.webp" alt="Original source image 13" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-16">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Sports &amp;
                    Inclusion</span><span class="event-no">EVENT 16</span></div>
            <h2>Divyang Cricket Team and Sporting Participation</h2>
            <p>A newspaper photograph features a cricket team of players with disabilities, highlighting their
                participation in sport and the importance of accessible sporting opportunities. The initiative supports
                teamwork, confidence, fitness and wider recognition of sporting ability.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Media coverage dated 7 December
                        2023</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-17.webp" alt="Original source image 17" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-17">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Social Welfare</span><span
                    class="event-no">EVENT 17</span></div>
            <h2>A Social Welfare Organisation&#x27;s Efforts to Empower People with Disabilities</h2>
            <p>A newspaper feature profiles efforts to empower people with disabilities through community support,
                inclusion and opportunities for greater independence. It presents the role of social organisations in
                helping people access resources, participate in society and improve their quality of life.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Sunday Times feature; publication
                        date not clearly readable</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-18.webp" alt="Original source image 18" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-18">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Innovation &amp;
                    Healthcare</span><span class="event-no">EVENT 18</span></div>
            <h2>Innovation for Healthcare: Step-Up Wound Protector Bandage</h2>
            <p>A media feature highlights an innovation described as a step-up wound protector bandage, alongside a
                broader message about combining science, spirituality and innovation for social benefit. The item is
                presented as an effort to develop practical solutions that can support healthcare and protection.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Times of India Independence Day
                        Special; year not clearly readable</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> India</span></li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-18.webp" alt="Original source image 18" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-19">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Entrepreneurship &amp;
                    Inclusion</span><span class="event-no">EVENT 19</span></div>
            <h2>Divyang-Made Products and Inclusive Entrepreneurship</h2>
            <p>A campaign encourages people to purchase products made by persons with disabilities and to support goods
                made by people who need livelihood opportunities. The message promotes inclusive entrepreneurship,
                market access and dignified income generation.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-02.webp" alt="Original source image 2" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-10.webp" alt="Original source image 10" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-20">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Safety &amp; Social
                    Protection</span><span class="event-no">EVENT 20</span></div>
            <h2>Accident Protection and Insurance Awareness</h2>
            <p>A newspaper item describes an effort to spread awareness about an accident-protection insurance scheme.
                The initiative is presented as an information and social-protection activity intended to help people
                understand available support and coverage.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-12.webp" alt="Original source image 12" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-21">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Education &amp;
                    Rehabilitation</span><span class="event-no">EVENT 21</span></div>
            <h2>Disability Education, Rehabilitation and Community Support</h2>
            <p>The media material refers to the work of disability-focused organisations and educational or
                rehabilitation institutions. This event entry brings together the documented emphasis on education,
                practical assistance, rehabilitation and community participation for people with disabilities.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Date not clearly stated in the
                        source</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-01.webp" alt="Original source image 1" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-04.webp" alt="Original source image 4" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-06.webp" alt="Original source image 6" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

    <article class="event-card" id="event-22">
        <div class="event-content">
            <div class="event-meta"><span class="category"><i class="fa-solid fa-tag"></i> Media &amp; Public
                    Engagement</span><span class="event-no">EVENT 22</span></div>
            <h2>Public Recognition and Media Coverage of DICCAI Initiatives</h2>
            <p>A collection of newspaper and television coverage documenting community programmes, disability inclusion,
                employment initiatives, educational activities and public-service work associated with DICCAI and its
                partners. The original clippings are retained as supplied for reference.</p>
            <ul class="details">
                <li><i class="fa-regular fa-calendar"></i><span><strong>Date:</strong> Various publication dates visible
                        across the supplied clippings</span></li>
                <li><i class="fa-solid fa-location-dot"></i><span><strong>Location:</strong> Pune, Maharashtra</span>
                </li>
            </ul>
        </div>
        <div class="event-gallery">
            <figure class="event-image"><img src="images/source-19.webp" alt="Original source image 19" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-20.webp" alt="Original source image 20" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-01.webp" alt="Original source image 1" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
            <figure class="event-image"><img src="images/source-03.webp" alt="Original source image 3" loading="lazy">
                <figcaption>Original source image — preserved unchanged</figcaption>
            </figure>
        </div>
    </article>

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
    const galleryImages = [...document.querySelectorAll('.event-image img')];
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

    function showAt(index) {
        if (!galleryImages.length) return;
        currentIndex = (index + galleryImages.length) % galleryImages.length;
        const img = galleryImages[currentIndex];
        const fig = img.closest('figure');
        const cap = fig ? fig.querySelector('figcaption') : null;
        const altText = img.getAttribute('alt') || '';
        const captionText = cap ? cap.textContent.trim() : altText;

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
<?php include 'footer.php'; ?>