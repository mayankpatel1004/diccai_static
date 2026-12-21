<?php
$page_title = 'Vision Mission';
include 'header.php';
?>
  <style>
    /* Minimal layout helper styles to complement https://www.diccai.com/styles.css */
    .diccai-nav { background: #0b2c59; color: #fff; padding: 12px 20px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; }
    .diccai-nav .brand { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; font-weight: bold; font-size: 1.2rem; }
    .diccai-nav ul { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 15px; }
    .diccai-nav a { color: #e2e8f0; text-decoration: none; font-weight: 500; padding: 6px 10px; border-radius: 4px; }
    .diccai-nav a:hover, .diccai-nav a.active { background: #1e4b8f; color: #fff; }
    .page-container { max-width: 1180px; margin: 0 auto; padding: 30px 20px; }
    .section-header { text-align: center; margin-bottom: 30px; }
    .section-header h1, .section-header h2 { color: #0b2c59; margin-bottom: 8px; }
    .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
    .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px; }
    .card { background: #fff; border: 1px solid #d9e2ec; border-radius: 8px; padding: 22px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
    .card h3 { color: #0b2c59; margin-top: 0; }
    .badge-num { display: inline-block; background: #0b2c59; color: #fff; border-radius: 50%; width: 28px; height: 28px; text-align: center; line-height: 28px; font-weight: bold; margin-right: 8px; }
    .info-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .info-table th, .info-table td { border: 1px solid #d9e2ec; padding: 10px 14px; text-align: left; }
    .info-table th { background: #f0f4f8; color: #0b2c59; width: 35%; }
    .hero-banner { background: linear-gradient(135deg, #0b2c59 0%, #1d4e89 100%); color: #fff; padding: 50px 20px; text-align: center; border-radius: 8px; margin-bottom: 30px; }
    .hero-banner h1 { margin: 0 0 10px; font-size: 2.2rem; color: #fff; }
    .hero-banner p { margin: 6px 0; font-size: 1.1rem; }
    .diccai-footer { background: #0b2c59; color: #e2e8f0; padding: 30px 20px; margin-top: 40px; text-align: center; }
    .diccai-footer a { color: #93c5fd; text-decoration: none; }
    .profile-photo { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid #cbd5e1; display: block; margin: 0 auto 15px; }
    .page-img { width: 100%; max-width: 100%; height: auto; border-radius: 8px; border: 1px solid #d9e2ec; margin-bottom: 18px; display: block; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
  </style>

  <main class="page-container">

    <section class="hero-banner">
      <p><strong>Empower &bull; Include &bull; Excel</strong></p>
      <h1>DICCAI</h1>
      <h2>Divyang Indian Chamber of Commerce and Industry</h2>
      <p>Atmanirbhar Divyang | Shashakt Divyang Abhiyan</p>
      <p><em>Ek Haath Divyang Ke Saath</em></p>
    </section>

    

    <section class="grid-2" style="margin-bottom: 30px;">
      <div class="card">
        <h3><i class="fas fa-bullseye"></i> Our Mission</h3>
        <p>To empower Divyang citizens, promote inclusive growth and build an Atmanirbhar Bharat.</p>
      </div>
      <div class="card">
        <h3><i class="fas fa-eye"></i> Our Vision</h3>
        <p>A Self-Reliant and Inclusive India, where every Divyang person lives with dignity and opportunity.</p>
      </div>
    </section>

    <section>
      <div class="section-header">
        <h2>Our Focus Areas</h2>
      </div>
      <div class="grid-3">
        <div class="card">
          <h3><i class="fas fa-tools"></i> Empowerment &amp; Skill Development</h3>
          <p>Building skills, confidence, and employability for Divyang citizens.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-briefcase"></i> Inclusive Business &amp; Entrepreneurship</h3>
          <p>Supporting Divyang-led enterprises and self-employment opportunities.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-heartbeat"></i> Healthcare &amp; Wellbeing</h3>
          <p>Promoting mental health, holistic care, and community support.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-graduation-cap"></i> Education &amp; Research</h3>
          <p>Facilitating vocational training, scholarships, and assistive innovation.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-chart-line"></i> Market Access &amp; Economic Growth</h3>
          <p>Connecting Divyang producers with domestic and international markets.</p>
        </div>
      </div>
    </section>

    <section style="margin-bottom: 30px;">
      <img src="images/page_01_img_01.png" alt="DICCAI - Divyang Indian Chamber of Commerce and Industry Overview" class="page-img">
    </section>

  </main>

<?php include 'footer.php'; ?>