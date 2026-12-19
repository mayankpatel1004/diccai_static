<?php 
include 'header.php';
?>
<style>
:root {
    --navy: #12345a;
    --blue: #1d5c91;
    --ink: #243447;
    --muted: #66788a;
    --line: #e4ebf2;
    --pale: #f3f7fb;
    --white: #fff
}

* {
    box-sizing: border-box
}

body {
    margin: 0;
    background: #f5f7fa;
    color: var(--ink);
    font-family: Inter, Segoe UI, Arial, sans-serif;
    line-height: 1.65
}

.site-header {
    background: linear-gradient(120deg, #102b4c, #1c5b8d);
    color: #fff;
    padding: 54px 22px 46px;
    position: relative;
}

.header-inner {
    max-width: 1180px;
    margin: auto
}

.kicker {
    text-transform: uppercase;
    letter-spacing: .14em;
    font-size: .78rem;
    font-weight: 700;
    color: #b8d8f4
}

h1 {
    font-size: clamp(2rem, 4vw, 3.1rem);
    line-height: 1.15;
    margin: 12px 0
}

.site-header p {
    max-width: 780px;
    margin: 14px 0 0;
    color: #e3eef8;
    font-size: 1.08rem
}

.container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 30px 20px 70px
}

.toolbar {
    display: flex;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 22px
}

.toolbar .count {
    color: var(--muted);
    font-weight: 600
}

.search-wrap {
    position: relative;
    min-width: min(100%, 320px)
}

.search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #8091a3
}

.search-wrap input {
    width: 100%;
    padding: 12px 14px 12px 42px;
    border: 1px solid #d6e0e9;
    border-radius: 10px;
    font: inherit;
    background: #fff;
    outline: none
}

.search-wrap input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px #1d5c9120
}

.event-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    margin: 0 0 22px;
    box-shadow: 0 5px 18px #1c36500a;
    overflow: hidden;
    display: grid;
    grid-template-columns: minmax(0, 1.1fr) minmax(300px, .9fr)
}

.event-copy {
    padding: 28px 30px
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--blue);
    font-size: .8rem;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase
}

.event-card h2 {
    color: var(--navy);
    font-size: 1.55rem;
    line-height: 1.28;
    margin: 10px 0 12px
}

.event-meta {
    display: flex;
    gap: 12px 20px;
    flex-wrap: wrap;
    color: var(--muted);
    font-size: .87rem;
    margin: 0 0 17px
}

.event-meta span {
    display: inline-flex;
    gap: 7px;
    align-items: flex-start
}

.summary {
    font-weight: 650;
    color: #314b64;
    font-size: 1.03rem
}

.event-card h3 {
    font-size: 1rem;
    color: var(--navy);
    margin: 18px 0 6px
}

.event-card ul {
    padding-left: 20px;
    margin: 6px 0 0
}

.event-card li {
    padding: 2px 0
}

.event-gallery {
    background: var(--pale);
    padding: 14px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
    gap: 12px;
    align-content: start
}

.event-photo {
    margin: 0;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden
}

.event-photo img {
    display: block;
    width: 100%;
    height: 220px;
    object-fit: contain;
    background: #fff;
    cursor: pointer
}

.event-photo figcaption {
    font-size: .72rem;
    color: var(--muted);
    padding: 6px 9px
}

.note {
    background: #edf4fa;
    border-left: 4px solid var(--blue);
    padding: 15px 18px;
    border-radius: 8px;
    color: #42576b;
    margin: 26px 0
}

.site-footer {
    background: #102b4c;
    color: #dce8f3;
    text-align: center;
    padding: 25px 18px;
    font-size: .9rem
}

.empty {
    display: none;
    padding: 30px;
    text-align: center;
    background: #fff;
    border: 1px dashed #ccd8e3;
    border-radius: 12px;
    color: var(--muted)
}

@media(max-width:820px) {
    .event-card {
        grid-template-columns: 1fr
    }

    .event-gallery {
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr))
    }

    .event-copy {
        padding: 23px
    }
}

@media(max-width:480px) {
    .event-photo img {
        height: 190px
    }

    .container {
        padding: 20px 12px 50px
    }
}

/* ---- Lightbox styles ---- */
.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(10, 20, 32, .94);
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
    color: #e3eef8;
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
    color: #cfe0ef;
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

<header class="site-header">
    <div class="header-inner1 text-center">
        <div class="kicker"><i class="fa-solid fa-handshake-angle"></i> Divyang Indian Chamber of Commerce & Industry
        </div>
        <h1>Events, Initiatives & Impact</h1>
        <div class="text-center">Stories of inclusion, enterprise, education, community service and empowerment of persons with disabilities.
            The photographs and press clippings below are reproduced in their original form; event descriptions are
            provided in English.</div>
    </div>
</header>
<main class="container">
    <div class="toolbar">
        <div class="count"><i class="fa-regular fa-folder-open"></i> 10 event and initiative stories</div>
        <label class="search-wrap"><i class="fa-solid fa-magnifying-glass"></i><input id="eventSearch" type="search"
                placeholder="Search events, initiatives or locations..." aria-label="Search events"></label>
    </div>
    <div id="eventList">
        <article class="event-card" id="bvg-joint-venture" data-category="partnership &amp; employment">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Partnership &amp; Employment
                </div>
                <h2>DICCAI–BVG Group Strategic Joint Venture for Divyang Empowerment</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Date not specified
                        in the source clipping</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        India</span></p>
                <p class="summary">A strategic collaboration between the Divyang Indian Chamber of Commerce and Industry
                    (DICCAI) and BVG Group to expand skill training, employment and enterprise opportunities for persons
                    with disabilities.</p>
                <p>DICCAI announced a strategic joint venture with BVG Group, founded by Dr. Hanmantrao Gaikwad. The
                    collaboration is intended to connect Divyang talent and products with BVG’s infrastructure,
                    facility-management, sanitation and services ecosystem. The initiative aims to create stable
                    employment and enterprise opportunities at scale, while supporting training, market access and
                    long-term financial independence.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Skill training and employment opportunities for persons with disabilities</li>
                    <li>Integration of Divyang manpower and products into BVG’s operational ecosystem</li>
                    <li>DICCAI’s Divya VIP Mart platform to showcase and sell Divyang-made products</li>
                    <li>A focus on sustainable income generation and financial independence</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-01.webp"
                        alt="DICCAI–BVG Group Strategic Joint Venture for Divyang Empowerment — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 1</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="painting-competition" data-category="education, art &amp; inclusion">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Education, Art &amp; Inclusion
                </div>
                <h2>Inclusive Inter-School Painting Competition for Divyang Students</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Newspaper
                        coverage: March 12 and March 16, 2025; event date not specified</span><span><i
                            class="fa-solid fa-location-dot" aria-hidden="true"></i> New English School, Ramnagar,
                        Pune</span></p>
                <p class="summary">DICCAI organised an inter-school painting competition to encourage artistic
                    expression, confidence and participation among children with disabilities.</p>
                <p>The press coverage reports an enthusiastic response to an inter-school painting competition organised
                    through DICCAI. More than 600 students and artists are mentioned in the coverage. The programme
                    provided children with disabilities an opportunity to demonstrate their creativity, receive
                    recognition and participate alongside other students. The reports also describe support from school
                    representatives, art teachers and volunteers.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Inclusive platform for artistic expression and participation</li>
                    <li>More than 600 students and artists reported in the coverage</li>
                    <li>Recognition and encouragement for participating students</li>
                    <li>Collaboration with school staff, art teachers and community supporters</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-02.webp"
                        alt="Inclusive Inter-School Painting Competition for Divyang Students — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 2</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-10.webp"
                        alt="Inclusive Inter-School Painting Competition for Divyang Students — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 10</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-11.webp"
                        alt="Inclusive Inter-School Painting Competition for Divyang Students — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 11</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="community-development" data-category="community development">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Community Development</div>
                <h2>Community Development, Farmer Guidance and Children’s Activities</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Date not specified
                        in the source clipping</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        Pune and surrounding communities</span></p>
                <p class="summary">A collection of DICCAI community initiatives focused on social development, guidance
                    for farmers and opportunities for children.</p>
                <p>A Lokmat newspaper feature presents the wider community work associated with Raghunath Yemul and
                    DICCAI. The visible headings refer to guidance for farmers and the organisation of a children’s joy
                    fair, alongside a broader focus on social development and service. The clipping describes activities
                    intended to encourage participation, learning and community wellbeing. Individual programme dates
                    and detailed attendance figures are not provided in the supplied image.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Guidance and support activities for farmers</li>
                    <li>Children’s joy fair and recreational activities</li>
                    <li>Community participation and social development</li>
                    <li>Promotion of service, education and inclusive opportunities</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-03.webp"
                        alt="Community Development, Farmer Guidance and Children’s Activities — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 3</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="essential-food-kits" data-category="relief &amp; community support">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Relief &amp; Community Support
                </div>
                <h2>Essential Food Kit Distribution for Persons with Disabilities and Vulnerable Families</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Date not specified
                        in the source clippings</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        Pune and parts of Maharashtra</span></p>
                <p class="summary">DICCAI coordinated food-kit distribution to support persons with disabilities and
                    families facing hardship, including during the COVID-19 period.</p>
                <p>The supplied newspaper clippings and campaign screenshot describe DICCAI’s efforts to distribute
                    essential food supplies to people in need. The coverage mentions food-kit distribution in several
                    locations and support for persons with disabilities, older people and vulnerable households. A
                    campaign appeal also invited supporters to contribute groceries so that challenged families would
                    not remain hungry during lockdown-related hardship.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Distribution of essential grocery and food kits</li>
                    <li>Support for persons with disabilities and vulnerable households</li>
                    <li>Community and volunteer participation in relief activities</li>
                    <li>A campaign appeal for additional grocery support during the COVID-19 period</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-04.webp"
                        alt="Essential Food Kit Distribution for Persons with Disabilities and Vulnerable Families — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 4</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-06.jpeg"
                        alt="Essential Food Kit Distribution for Persons with Disabilities and Vulnerable Families — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 6</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-16.webp"
                        alt="Essential Food Kit Distribution for Persons with Disabilities and Vulnerable Families — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 16</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="home-vaccination" data-category="health &amp; accessibility">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Health &amp; Accessibility</div>
                <h2>Doorstep COVID-19 Vaccination Support for Persons with Disabilities</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Date not specified
                        in the source clipping</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        Pune</span></p>
                <p class="summary">A reported initiative to make COVID-19 vaccination more accessible by helping persons
                    with disabilities receive vaccination closer to home.</p>
                <p>A Lokmat report describes an effort to address access barriers faced by persons with disabilities
                    during the vaccination drive. The initiative focused on facilitating vaccination at or near people’s
                    homes, reducing the difficulty of travelling to vaccination centres. The article highlights
                    coordination and support intended to make the process more accessible.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Improved access to COVID-19 vaccination</li>
                    <li>Reduced travel barriers for persons with disabilities</li>
                    <li>Doorstep or locally facilitated vaccination support</li>
                    <li>A focus on health access and inclusion</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-05.webp"
                        alt="Doorstep COVID-19 Vaccination Support for Persons with Disabilities — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 5</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="auto-rickshaw-ambulance" data-category="health &amp; accessible transport">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Health &amp; Accessible
                    Transport</div>
                <h2>Auto-Rickshaw Ambulance Initiative for Patients with Mobility Challenges</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> COVID-19 period;
                        exact date not specified</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        Pune</span></p>
                <p class="summary">An adapted auto-rickshaw ambulance initiative aimed to help patients reach hospitals
                    when conventional transport was difficult to access.</p>
                <p>The newspaper feature explains how an auto-rickshaw was adapted to transport patients to hospitals.
                    The initiative was presented as a practical response to transport shortages and access difficulties
                    during the COVID-19 period. The article describes the vehicle as a community service intended to
                    help persons with disabilities, older people and other patients reach medical care.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>An auto-rickshaw adapted for patient transport</li>
                    <li>Support for people who faced difficulty accessing hospital transport</li>
                    <li>Community-oriented response during the COVID-19 period</li>
                    <li>A focus on accessible and affordable mobility</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-07.webp"
                        alt="Auto-Rickshaw Ambulance Initiative for Patients with Mobility Challenges — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 7</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="food-insurance" data-category="food security &amp; policy">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Food Security &amp; Policy</div>
                <h2>Advocacy for a Food Security Insurance Scheme</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Newspaper clipping
                        dated November 15, 2020</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        India</span></p>
                <p class="summary">DICCAI founder Raghunath Yemul advocated a food-security insurance approach to help
                    protect vulnerable families from hunger.</p>
                <p>The supplied Prabhat clipping describes an effort to promote a food security insurance scheme. The
                    proposal is presented as a way to help ensure access to food for vulnerable people, including
                    persons with disabilities and families facing economic hardship. The article discusses the role of
                    government and voluntary organisations in supporting food security. The clipping does not provide
                    evidence that the proposed scheme was formally launched.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Advocacy for food security as a social protection measure</li>
                    <li>Focus on vulnerable households and persons with disabilities</li>
                    <li>Call for cooperation between government and voluntary organisations</li>
                    <li>A proposal intended to reduce the risk of hunger</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-09.webp"
                        alt="Advocacy for a Food Security Insurance Scheme — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 9</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="insurance-policy-advocacy" data-category="policy &amp; partnerships">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Policy &amp; Partnerships</div>
                <h2>DICCAI’s Educational Term Insurance and Food Insurance Policy Advocacy</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> ANI report dated
                        December 7, 2022</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> New
                        Delhi, India</span></p>
                <p class="summary">Raghunath Yemul called for government and investor support for policy initiatives
                    including Educational Term Insurance and Food Insurance.</p>
                <p>The ANI report describes DICCAI’s appeal for support for new policy initiatives, specifically an
                    Educational Term Insurance Policy (ETI) and a Food Insurance Policy. The report presents these as
                    proposals intended to address education-related and food-security needs. The supplied excerpt
                    identifies DICCAI as an organisation working for the benefit of persons with disabilities and
                    seeking broader support for inclusive initiatives.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Advocacy for an Educational Term Insurance Policy (ETI)</li>
                    <li>Advocacy for a Food Insurance Policy</li>
                    <li>Appeal for government and investor support</li>
                    <li>Focus on inclusion and support for persons with disabilities</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-08.webp"
                        alt="DICCAI’s Educational Term Insurance and Food Insurance Policy Advocacy — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 8</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="inclusive-enterprise" data-category="livelihoods &amp; enterprise">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Livelihoods &amp; Enterprise
                </div>
                <h2>Inclusive Manufacturing and Employment through DICCAI and Sohum Udyog</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> ET News clipping
                        dated October 30, 2024</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        India</span></p>
                <p class="summary">DICCAI’s work with Sohum Udyog highlights enterprise development, product
                    manufacturing and employment opportunities for persons with disabilities.</p>
                <p>The Economic Times clipping describes efforts to make persons with disabilities capable, self-reliant
                    and entrepreneurial. It refers to DICCAI’s collaboration with Sohum Udyog and its work to create
                    opportunities through manufacturing and product development. The article mentions food products and
                    other consumer goods, alongside a broader emphasis on preserving tradition, innovation, quality and
                    inclusive employment.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Enterprise and self-employment opportunities for persons with disabilities</li>
                    <li>Collaboration involving DICCAI and Sohum Udyog</li>
                    <li>Product development and manufacturing as livelihood pathways</li>
                    <li>Emphasis on quality, innovation and self-reliance</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-13.jpeg"
                        alt="Inclusive Manufacturing and Employment through DICCAI and Sohum Udyog — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 13</figcaption>
                </figure>
            </div>
        </article>

        <article class="event-card" id="business-award" data-category="recognition &amp; awards">
            <div class="event-copy">
                <div class="eyebrow"><i class="fa-solid fa-tag" aria-hidden="true"></i> Recognition &amp; Awards</div>
                <h2>DICCAI Recognised at the Economic Times Business Awards 2025</h2>
                <p class="event-meta"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Newspaper clipping
                        dated January 2, 2026; award edition named 2025</span><span><i class="fa-solid fa-location-dot"
                            aria-hidden="true"></i> India</span></p>
                <p class="summary">DICCAI’s work in inclusive enterprise and its strategic partnership with BVG Group
                    received coverage in connection with the Economic Times Business Awards 2025.</p>
                <p>The Economic Times clipping features DICCAI’s efforts to advance an Atmanirbhar and empowered India
                    by integrating persons with disabilities into mainstream economic growth through enterprise-led
                    empowerment. It highlights Divyang-made products, skill development, market access through Divya VIP
                    Mart and the strategic joint venture with BVG Group. The accompanying photographs show the award
                    presentation and event-stage recognition. The clipping is dated January 2, 2026 and refers to the
                    awards as the 2025 edition.</p>
                <h3>Key highlights</h3>
                <ul>
                    <li>Recognition associated with the Economic Times Business Awards 2025</li>
                    <li>Enterprise-led empowerment and inclusive economic participation</li>
                    <li>Promotion of Divyang-made products and market access</li>
                    <li>Strategic collaboration with BVG Group</li>
                </ul>
            </div>
            <div class="event-gallery">
                <figure class="event-photo"><img src="images/source-image-01.webp"
                        alt="DICCAI Recognised at the Economic Times Business Awards 2025 — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 1</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-12.webp"
                        alt="DICCAI Recognised at the Economic Times Business Awards 2025 — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 12</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-14.webp"
                        alt="DICCAI Recognised at the Economic Times Business Awards 2025 — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 14</figcaption>
                </figure>
                <figure class="event-photo"><img src="images/source-image-15.webp"
                        alt="DICCAI Recognised at the Economic Times Business Awards 2025 — original press clipping or event photograph"
                        loading="lazy">
                    <figcaption>Original supplied image 15</figcaption>
                </figure>
            </div>
        </article>
    </div>
    <div class="empty" id="emptyState">No matching events found. Try another keyword.</div>
    <div class="note"><strong>Editorial note:</strong> Event descriptions have been prepared from the supplied images
        and visible press coverage. Where an exact event date, venue or outcome was not stated clearly in the source, it
        has been marked as not specified rather than assumed. The original multilingual images have intentionally not
        been edited or translated.</div>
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
(function() {
    const input = document.getElementById('eventSearch');
    const cards = [...document.querySelectorAll('.event-card')];
    const empty = document.getElementById('emptyState');
    input.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const show = card.innerText.toLowerCase().includes(q);
            card.style.display = show ? 'grid' : 'none';
            if (show) visible++;
        });
        empty.style.display = visible ? 'none' : 'block';
    });
})();

/* ---- Image lightbox ---- */
(function() {
    const galleryImages = [...document.querySelectorAll('.event-photo img')];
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

    function isVisible(img) {
        // skip images inside a search-hidden card
        const card = img.closest('.event-card');
        return !card || card.style.display !== 'none';
    }

    function visibleImages() {
        return galleryImages.filter(isVisible);
    }

    function showAt(index) {
        const imgs = visibleImages();
        if (!imgs.length) return;
        currentIndex = (index + imgs.length) % imgs.length;
        const img = imgs[currentIndex];
        const fig = img.closest('figure');
        const cap = fig ? fig.querySelector('figcaption') : null;
        const altText = img.getAttribute('alt') || '';
        const captionText = cap ? cap.textContent.trim() : altText;

        lbImage.src = img.currentSrc || img.src;
        lbImage.alt = altText;
        lbCaption.textContent = captionText || '';
        lbCounter.textContent = (currentIndex + 1) + ' / ' + imgs.length;

        // Hide navigation when only one image is available
        const multiple = imgs.length > 1;
        btnPrev.style.display = multiple ? 'flex' : 'none';
        btnNext.style.display = multiple ? 'flex' : 'none';
    }

    function openLightbox(img) {
        const imgs = visibleImages();
        const idx = imgs.indexOf(img);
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