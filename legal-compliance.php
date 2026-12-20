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
        <h1>Legal Identity &amp; Registration Details</h1>
        <p>The organisation is a legally registered not-for-profit entity, established to promote inclusion, skill
            development, entrepreneurship and livelihood opportunities for persons with disabilities (Divyang) in India.
        </p>
    </section>

    <section style="margin-bottom: 30px;">
        <img src="images/page_06_img_01.png" alt="DICCAI Legal Identity and Registration Details" class="page-img">
    </section>

    <section class="card" style="margin-bottom: 30px;">
        <h2>Key Legal Details</h2>
        <table class="info-table">
            <tr>
                <th>Organisation Name</th>
                <td>Divyang Indian Chamber of Commerce &amp; Industry (DICCAI)</td>
            </tr>
            <tr>
                <th>Registered Number</th>
                <td>187079</td>
            </tr>
            <tr>
                <th>CIN</th>
                <td>U85320PN2019NPL187079</td>
            </tr>
            <tr>
                <th>PAN</th>
                <td>AAHCD4570E</td>
            </tr>
            <tr>
                <th>TAN</th>
                <td>PPNED15137D</td>
            </tr>
            <tr>
                <th>CSR-1 Registration ID</th>
                <td>CSR00078734</td>
            </tr>
            <tr>
                <th>NGO Darpan ID</th>
                <td>MH/2025/0508435</td>
            </tr>
            <tr>
                <th>Section 12A Registration Number</th>
                <td>AAHCD4570EE20206</td>
            </tr>
            <tr>
                <th>80G Exemption Certificate Number</th>
                <td>AAHCD4570EF20221</td>
            </tr>
            <tr>
                <th>Year Established</th>
                <td>2019</td>
            </tr>
            <tr>
                <th>Office Address</th>
                <td>1005, Shree Dhawalgiri CHS, Ivory Estate, Baner Road, Pune, Maharashtra - 411045, India</td>
            </tr>
            <tr>
                <th>Email</th>
                <td><a href="mailto:info@diccai.com">info@diccai.com</a></td>
            </tr>
        </table>
    </section>

    <section class="grid-2">
        <div class="card">
            <h3><i class="fas fa-file-contract"></i> Registration &amp; Compliance Documents</h3>
            <ul>
                <li><i class="fas fa-check-circle"></i> Incorporation Certificate</li>
                <li><i class="fas fa-check-circle"></i> CSR-1 Registration</li>
                <li><i class="fas fa-check-circle"></i> 12A Certificate</li>
                <li><i class="fas fa-check-circle"></i> 80G Exemption Certificate</li>
                <li><i class="fas fa-check-circle"></i> Income-tax Return Acknowledgements</li>
            </ul>
        </div>
        <div class="card">
            <h3><i class="fas fa-balance-scale"></i> Legal Status &amp; Governance</h3>
            <p><strong>Legal Status &amp; Purpose:</strong> A not-for-profit organisation working to promote economic
                empowerment, skill development, entrepreneurship, livelihood and inclusion for persons with
                disabilities.</p>
            <ul>
                <li>Compliant with the provisions of the Companies Act, 2013 (Section 8).</li>
                <li>Operates as a non-profit organisation with a social and charitable objective.</li>
                <li>Governed by its Memorandum and Articles of Association (MoA &amp; AoA).</li>
            </ul>
        </div>
    </section>

</main>


<?php include 'footer.php';?>