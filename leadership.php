<?php 
include 'header.php';
?>
<style>
/* Minimal layout helper styles to complement https://www.diccai.com/styles.css */
.diccai-nav {
    background: #0b2c59;
    color: #fff;
    padding: 12px 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
}

.diccai-nav .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.2rem;
}

.diccai-nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.diccai-nav a {
    color: #e2e8f0;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 10px;
    border-radius: 4px;
}

.diccai-nav a:hover,
.diccai-nav a.active {
    background: #1e4b8f;
    color: #fff;
}

.page-container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 30px 20px;
}

.section-header {
    text-align: center;
    margin-bottom: 30px;
}

.section-header h1,
.section-header h2 {
    color: #0b2c59;
    margin-bottom: 8px;
}

.grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
}

.grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 24px;
}

.card {
    background: #fff;
    border: 1px solid #d9e2ec;
    border-radius: 8px;
    padding: 22px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.card h3 {
    color: #0b2c59;
    margin-top: 0;
}

.badge-num {
    display: inline-block;
    background: #0b2c59;
    color: #fff;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    text-align: center;
    line-height: 28px;
    font-weight: bold;
    margin-right: 8px;
}

.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.info-table th,
.info-table td {
    border: 1px solid #d9e2ec;
    padding: 10px 14px;
    text-align: left;
}

.info-table th {
    background: #f0f4f8;
    color: #0b2c59;
    width: 35%;
}

.hero-banner {
    background: linear-gradient(135deg, #0b2c59 0%, #1d4e89 100%);
    color: #fff;
    padding: 50px 20px;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 30px;
}

.hero-banner h1 {
    margin: 0 0 10px;
    font-size: 2.2rem;
    color: #fff;
}

.hero-banner p {
    margin: 6px 0;
    font-size: 1.1rem;
}

.diccai-footer {
    background: #0b2c59;
    color: #e2e8f0;
    padding: 30px 20px;
    margin-top: 40px;
    text-align: center;
}

.diccai-footer a {
    color: #93c5fd;
    text-decoration: none;
}

.profile-photo {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #cbd5e1;
    display: block;
    margin: 0 auto 15px;
}

.page-img {
    width: 100%;
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    border: 1px solid #d9e2ec;
    margin-bottom: 18px;
    display: block;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}
</style>
<main class="page-container">

    <section class="section-header">
        <h1>Our Purpose &amp; Commitment</h1>
        <p>Inspired by the blessings of our revered Gurus and guided by Padma Bhushan Dr. Vijay Bhatkar, DICCAI was
            founded by Raghunath Yemul (Guruji) and Dr. Nilima Yemul (Ph.D. in Vedic Psychology) to empower persons with
            disabilities through skill development, employment and entrepreneurship. We aim to promote Divyang-made
            products, create market opportunities and help Divyangjan become financially independent and self-reliant.
        </p>
    </section>

    <section style="margin-bottom: 40px;">
        <div class="section-header">
            <h2>Our Leadership &amp; Advisory Guidance</h2>
        </div>
        <div class="grid-3">
            <div class="card">
                <img src="images/page_02_img_01.png" alt="Padma Bhushan Dr. Vijay P. Bhatkar" class="profile-photo">
                <h3><span class="badge-num">1</span> Padma Bhushan Dr. Vijay P. Bhatkar</h3>
                <p><strong>Our Mentor &amp; Guiding Light</strong><br><em>Under his guidance and blessings, we are
                        carrying forward this initiative.</em></p>
                <h4>Key Responsibilities / Profile</h4>
                <ul>
                    <li>Pioneer of India's Supercomputing Mission (PARAM)</li>
                    <li>Ph.D. (Computer Science), IIT Delhi</li>
                    <li>Padma Shri (2000) &amp; Padma Bhushan (2015)</li>
                    <li>Renowned Technologist, Scientist &amp; Innovation Leader</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;Technology and innovation must be used for an inclusive society. I am delighted to mentor
                    DICCAI in its mission to create equal opportunities, empowerment and a dignified life for Divyang
                    individuals.&rdquo;</p>
            </div>

            <div class="card">
                <img src="images/page_02_img_02.png" alt="Raghunath Yemul (Guruji)" class="profile-photo">
                <h3><span class="badge-num">2</span> Raghunath Yemul (Guruji)</h3>
                <p><strong>Founder &amp; Managing Director</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Engineer &amp; Innovator</li>
                    <li>Patent Filings (Multiple Innovations)</li>
                    <li>In the Field Since 2010</li>
                    <li>Integrating Innovation with Spiritual &amp; Holistic Values</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;DICCAI was established with a single yet strong belief - to create equal opportunities,
                    dignity and self-reliance for persons with disabilities (Divyang) through innovation, skill
                    development and entrepreneurship. I also believe in the power of inner strength, values and service
                    (seva) to build an inclusive and caring society for all.&rdquo;</p>
            </div>

            <div class="card">
                <img src="images/page_02_img_03.png" alt="Dr. Nelima Yemul" class="profile-photo">
                <h3><span class="badge-num">3</span> Dr. Nelima Yemul</h3>
                <p><strong>Executive Director</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Psychologist &amp; Counsellor</li>
                    <li>Mental Health &amp; Emotional Well-being</li>
                    <li>Counselling &amp; Support Programs</li>
                    <li>FertiliWell (Mind &amp; Well-being App)</li>
                    <li>Mindfulness, Resilience &amp; Holistic Care</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;True empowerment begins when every Divyang individual gets dignity, equal opportunities and
                    the confidence to achieve their dreams. Through DICCAI, we are committed to building an inclusive
                    society where every ability is recognized, nurtured and transformed into strength.&rdquo;</p>
            </div>
        </div>
    </section>

    <section>
        <div class="section-header">
            <h2>Our Leadership Team</h2>
        </div>
        <div class="grid-3">
            <div class="card">
                <img src="images/page_03_img_01.png" alt="Mr. Amit Agarwal" class="profile-photo">
                <h3><span class="badge-num">1</span> Mr. Amit Agarwal</h3>
                <p><strong>CEO / Director</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Strategic Planning &amp; Growth</li>
                    <li>Business &amp; Partnership Development</li>
                    <li>Program Expansion &amp; Scaling</li>
                    <li>Innovation &amp; Sustainability</li>
                    <li>Leadership &amp; Team Building</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;As CEO, I am committed to driving the overall growth and strategic direction of DICCAI. We aim
                    to build strong industry partnerships, expand our programs and create sustainable opportunities that
                    enable Divyang individuals to become skilled, self-reliant and confident members of society.&rdquo;
                </p>
            </div>

            <div class="card">
                <img src="images/page_03_img_02.png" alt="Mr. Nitin Kulkarni" class="profile-photo">
                <h3><span class="badge-num">2</span> Mr. Nitin Kulkarni</h3>
                <p><strong>Manager</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Operations &amp; Program Management</li>
                    <li>Skill Development &amp; Training Coordination</li>
                    <li>Project Implementation &amp; Monitoring</li>
                    <li>Team &amp; Resource Management</li>
                    <li>Efficiency &amp; Impact Delivery</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;DICCAI is a platform to unlock the potential of Divyang individuals by providing opportunities
                    for entrepreneurship, skill development and economic growth. Together, we aspire to create an
                    Atmanirbhar and Shashakt Divyang Bharat where every individual can lead with confidence, dignity and
                    independence.&rdquo;</p>
            </div>

            <div class="card">
                <img src="images/page_03_img_03.png" alt="Mr. Shekhar Yadav" class="profile-photo">
                <h3><span class="badge-num">3</span> Mr. Shekhar Yadav</h3>
                <p><strong>Secretary</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Organizational Coordination</li>
                    <li>Member &amp; Stakeholder Engagement</li>
                    <li>Meetings, Documentation &amp; Compliance</li>
                    <li>Internal &amp; External Communication</li>
                    <li>Integrating Innovation with Spiritual &amp; Holistic Values</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;Our commitment is to convert good intentions into meaningful action and build an Atmanirbhar
                    and Shashakt Divyang Bharat. I work closely with the team to ensure effective coordination,
                    transparent communication and timely execution of DICCAI's programs and initiatives.&rdquo;</p>
            </div>

            <div class="card">
                <img src="images/page_04_img_01.png" alt="Mr. Prashant Moholkar" class="profile-photo">
                <h3><span class="badge-num">4</span> Mr. Prashant Moholkar</h3>
                <p><strong>Director</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Program Leadership &amp; Oversight</li>
                    <li>Strategic Collaborations</li>
                    <li>Assistive &amp; Inclusive Initiatives</li>
                    <li>Business &amp; Livelihood Support</li>
                    <li>Long-term Impact &amp; Growth</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;Strong institutions are built on transparency, responsibility and collective commitment.
                    Through DICCAI, we aim to create sustainable opportunities that empower Divyang individuals to
                    become financially independent. Our commitment is to build an Atmanirbhar and Shashakt Divyang
                    Bharat.&rdquo;</p>
            </div>

            <div class="card">
                <img src="images/page_04_img_02.png" alt="Mr. Jitendra Bagga" class="profile-photo">
                <h3><span class="badge-num">5</span> Mr. Jitendra Bagga</h3>
                <p><strong>Media &amp; Planning Head</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Media Management &amp; Communications</li>
                    <li>Program Planning &amp; Coordination</li>
                    <li>Advocacy for Disability Rights</li>
                    <li>Employment &amp; Entrepreneurship Promotion</li>
                    <li>Stakeholder &amp; Public Engagement</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;As an advocate for disability rights, I oversee media and planning for DICCAI. We work to
                    create awareness, build partnerships and promote employment and entrepreneurship opportunities for
                    persons with disabilities, enabling them to live with dignity, confidence and independence.&rdquo;
                </p>
            </div>

            <div class="card">
                <img src="images/page_04_img_03.png" alt="Mr. Kumar Sanu Pandey" class="profile-photo">
                <h3><span class="badge-num">6</span> Mr. Kumar Sanu Pandey</h3>
                <p><strong>Marketing &amp; Outreach Head</strong></p>
                <h4>Key Responsibilities</h4>
                <ul>
                    <li>Nationwide Marketing &amp; Outreach</li>
                    <li>Production Management</li>
                    <li>Educational Support Initiatives</li>
                    <li>Program Promotion &amp; Engagement</li>
                    <li>National Network Expansion</li>
                </ul>
                <h4>Message</h4>
                <p>&ldquo;I oversee DICCAI's nationwide marketing, outreach, production and educational support. Our
                    focus is to take DICCAI's initiatives to every part of the country, create wider awareness and
                    ensure that more Divyang individuals get access to skilling, education and livelihood
                    opportunities.&rdquo;</p>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php';?>