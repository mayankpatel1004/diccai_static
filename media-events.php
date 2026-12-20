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
        <h1>Media Coverage, Events &amp; Impact Highlights</h1>
        <p>Glimpses of DICCAI's social welfare initiatives, industry collaborations, awards, and community programs
            across India.</p>
    </section>

    <section class="grid-2">
        <div class="card">
            <img src="images/page_10_img_01.jpg" alt="DICCAI & BVG Group JV and Sohum Udyog" class="page-img">
            <h3>Strategic Joint Ventures &amp; Self-Reliance</h3>
            <ul>
                <li><strong>DICCAI &amp; BVG Group Joint Venture:</strong> Skill training and employment opportunities
                    for persons with disabilities; Divya VIP Mart retail platform with 25+ market-tested Divyang-made
                    products.</li>
                <li><strong>Sohum Udyog Collaboration:</strong> Developing nutritious food products and creating
                    inclusive livelihoods for Divyang individuals.</li>
                <li><strong>COVID-19 Home Vaccination &amp; Relief:</strong> Doorstep vaccination drive and relief kit
                    distribution with Badve Industries in Pune.</li>
            </ul>
        </div>

        <div class="card">
            <img src="images/page_11_img_01.jpg" alt="Lokmat Best NGO Award 2026 & Divyang Cricket Team"
                class="page-img">
            <h3>Awards, Sports &amp; Awareness</h3>
            <ul>
                <li><strong>Lokmat - Best NGO Award 2026:</strong> Honored for sustained impact in disability
                    empowerment.</li>
                <li><strong>Divyang Cricket Team:</strong> Organized cricket tournament awarding winners ₹20,000 and
                    trophy.</li>
                <li><strong>TV9 Marathi Awareness Program:</strong> Positive Thinking &amp; Meditation and scientific
                    demonstrations for Divyang students.</li>
                <li><strong>Assistive Equipment Distribution:</strong> Artificial limbs and modular equipment support
                    with Bharat Vikas Parishad.</li>
            </ul>
        </div>

        <div class="card">
            <img src="images/page_12_img_01.jpg" alt="Art Competition, Industry Opportunities and Food Security"
                class="page-img">
            <h3>Art Competition &amp; Policy Advocacy</h3>
            <p>Press coverage highlighting the inter-school drawing competition, industry opportunities for Divyang
                empowerment, food security insurance proposals, and home vaccination drives.</p>
        </div>

        <div class="card">
            <img src="images/page_13_img_01.jpg" alt="Roti Bank and Mask-Making Initiative" class="page-img">
            <h3>Food Security &amp; Livelihood Drives</h3>
            <ul>
                <li><strong>Roti Bank Inauguration:</strong> Launched three Roti Bank centers in Pune in partnership
                    with Lions Club International.</li>
                <li><strong>Divyang Mask-Making Initiative:</strong> Distribution of sewing machines and raw materials
                    to support self-reliance.</li>
            </ul>
        </div>

        <div class="card">
            <img src="images/page_14_img_01.jpg" alt="National Science Day & Essential Kits" class="page-img">
            <h3>Science Learning &amp; Essential Kits</h3>
            <p>Promoting scientific learning for Divyang students on National Science Day in Aundh, Pune, and
                distributing essential grain kits across Kolhapur, Baramati, Pimpri Chinchwad, and Pune district.</p>
        </div>

        <div class="card">
            <img src="images/page_15_img_01.jpg" alt="Sanitizer Stand Distribution & Honouring Achievers"
                class="page-img">
            <h3>Education Support &amp; Achiever Honours</h3>
            <p>Distribution of contactless sanitizer stands to 15 special schools in Pune and honoring Divyang achievers
                in partnership with Avani Sanstha.</p>
        </div>

        <div class="card">
            <img src="images/page_16_img_01.jpg" alt="Researcher Day Celebration" class="page-img">
            <h3>Researcher Day &amp; Inter-School Art</h3>
            <p>Celebrating Researcher Day (10 Dec) in collaboration with Avani Sanstha and honoring winners of the
                DICCAI Inter-School Painting Competition.</p>
        </div>

        <div class="card">
            <img src="images/page_17_img_01.jpg" alt="Inclusive Social Development & Youth Researcher Honours"
                class="page-img">
            <h3>Inclusive Social Development</h3>
            <p>Media coverage of food security insurance advocacy, grain distribution drives, and youth researcher
                recognition ceremonies.</p>
        </div>
    </section>

</main>

<?php include 'footer.php';?>