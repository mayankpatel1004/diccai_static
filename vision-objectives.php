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


    <section style="margin-bottom: 30px;">
        <img src="images/page_05_img_01.jpg" alt="DICCAI Vision, Mission and Key Objectives" class="page-img">
    </section>

    <section class="grid-2" style="margin-bottom: 35px;">
        <div class="card">
            <h3><i class="fas fa-eye"></i> Vision</h3>
            <p>Enable persons with disabilities to build skills and economic independence, pursue dignified employment,
                operate successful enterprises and create jobs for others.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-bullseye"></i> Mission</h3>
            <p>Prepare persons with disabilities for employment and enterprise through counselling, life skills,
                assistive technology and practical training. Provide a shared platform connecting Divyang producers and
                enterprises with buyers, mentors, financial institutions and industry partners.</p>
        </div>
    </section>

    <section>
        <div class="section-header">
            <h2>10 Key Objectives</h2>
        </div>
        <div class="grid-2">
            <div class="card">
                <h3><span class="badge-num">1</span> Counselling, Personal Development and Life Skills</h3>
                <p>Build confidence, communication, decision-making, stress management and resilience.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">2</span> Practical Training, Assistive Technology and Employment</h3>
                <p>Train in production, quality checks, packing and safe use of assistive technologies. Support job
                    readiness and placement.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">3</span> Entrepreneurship, Mentoring and Business Setup</h3>
                <p>Guide aspiring entrepreneurs in business choice, costing, project reports and company setup. Arrange
                    mentoring and capacity building.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">4</span> Financial Support through Institutional Linkages</h3>
                <p>Connect with banks, financial institutions, government schemes and CSR initiatives. Help with
                    financing and documentation.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">5</span> Shared Platform for Divyang Producers</h3>
                <p>Bring together Divyang producers, collectives, cooperatives, companies and units for joint production
                    and market access.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">6</span> Entrepreneurship and Trade</h3>
                <p>Promote Divyang enterprise and expand access to domestic and international markets through trade
                    fairs, exhibitions, buyer-seller meetings and business partnerships.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">7</span> Skills and Higher Education</h3>
                <p>Facilitate vocational training, mentoring and access to higher-education scholarships.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">8</span> Arts, Culture and Sports</h3>
                <p>Showcase the work of Divyang artists and artisans, including handicrafts, and help artists and
                    sportspersons access training, events, competitions and sponsorship.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">9</span> Assistive Devices and Mobility</h3>
                <p>Facilitate the supply and distribution of wheelchairs, manual and motorised tricycles, adapted
                    vehicles, artificial limbs and other assistive devices and accessories. Help arrange assessment and
                    fitting through specialist partners.</p>
            </div>
            <div class="card">
                <h3><span class="badge-num">10</span> Research and Development</h3>
                <p>Encourage research and innovation in accessibility, assistive technology and adaptive equipment.</p>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php';?>