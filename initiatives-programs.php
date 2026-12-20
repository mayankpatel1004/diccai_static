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
        <h1>DICCAI Initiatives</h1>
    </section>

    <section style="margin-bottom: 30px;">
        <img src="images/page_07_img_01.jpg" alt="DICCAI Initiatives" class="page-img">
    </section>

    <section class="grid-3" style="margin-bottom: 40px;">
        <div class="card">
            <h3><span class="badge-num">1</span> Samarth Gram</h3>
            <p>Accessible housing, education and care.</p>
        </div>
        <div class="card">
            <h3><span class="badge-num">2</span> Samarth Industry</h3>
            <p>Divyang-led production and sales.</p>
        </div>
        <div class="card">
            <h3><span class="badge-num">3</span> Service Lounge</h3>
            <p>Accessible toilets and waiting rooms.</p>
        </div>
        <div class="card">
            <h3><span class="badge-num">4</span> Smart Stall &amp; VIP Mart</h3>
            <p>Retail stalls and online sales.</p>
        </div>
        <div class="card">
            <h3><span class="badge-num">5</span> Temple Service</h3>
            <p>Paid guide roles under temple rules.</p>
        </div>
        <div class="card">
            <h3><span class="badge-num">6</span> Prerna Award</h3>
            <p>Awards, honoraria and enterprise support.</p>
        </div>
    </section>

    <section class="section-header">
        <h2>Our Key Initiatives &amp; Programs</h2>
    </section>

    <section style="margin-bottom: 30px;">
        <img src="images/page_08_img_01.jpg" alt="DICCAI Key Initiatives and Programs" class="page-img">
    </section>

    <section class="grid-3" style="margin-bottom: 40px;">
        <div class="card">
            <h3><i class="fas fa-graduation-cap"></i> Skill Development &amp; Training</h3>
            <p>Vocational and industry-relevant training to build skills, confidence and employability for Divyang
                individuals.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-briefcase"></i> Divyang Business Promotion</h3>
            <p>Supporting Divyang entrepreneurs through mentoring, market access and business networking opportunities.
            </p>
        </div>
        <div class="card">
            <h3><i class="fas fa-lightbulb"></i> Assistive Innovation &amp; Technology</h3>
            <p>Designing and developing practical, affordable and accessible assistive solutions, with a focus on
                real-life independence.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-handshake"></i> Industry &amp; Institutional Partnerships</h3>
            <p>Collaborating with industry, academia and government bodies to create inclusive employment and business
                ecosystems.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-users"></i> Community Support &amp; Inclusion</h3>
            <p>Providing need-based support, awareness programs and inclusive initiatives for the well-being and dignity
                of the Divyang community.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-bullhorn"></i> Awareness &amp; Advocacy</h3>
            <p>Creating awareness, promoting accessibility, and advocating for the rights and opportunities of persons
                with disabilities (Divyang).</p>
        </div>
    </section>

    <section class="card">
        <h2><i class="fas fa-palette"></i> भव्य बाल चित्रकला स्पर्धा (Grand Children's Drawing Competition)</h2>
        <img src="images/page_09_img_01.jpg" alt="Grand Children's Drawing Competition" class="page-img">
        <div class="grid-2">
            <div>
                <h4>Objective</h4>
                <p>To encourage creativity, self-expression and confidence among children and youth with disabilities
                    (Divyang).</p>
                <h4>Participants</h4>
                <p>Students with and without disabilities (Divyang) from schools and colleges.</p>
            </div>
            <div>
                <h4>Key Activities</h4>
                <ul>
                    <li>Drawing and art competition</li>
                    <li>Creative expression and interaction</li>
                    <li>Recognition and award ceremony</li>
                </ul>
                <h4>Impact</h4>
                <ul>
                    <li>Showcased the talent and creativity of Divyang students</li>
                    <li>Promoted inclusion and sensitization in society</li>
                    <li>Boosted confidence, motivation and self-belief</li>
                </ul>
            </div>
        </div>
    </section>

</main>


<?php include 'footer.php';?>