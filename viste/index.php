<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tiwnikli International School</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: Arial, sans-serif;
    }

    /* Video as background */
    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      object-fit: cover;
      z-index: -1;
    }

    /* Navigation */
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      background: rgba(0, 0, 0, 0.5);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      z-index: 1000;
    }

    nav .logo img { height: 40px; }
    nav ul { list-style: none; display: flex; }
    nav ul li { position: relative; }
    nav ul li a {
      color: #fff;
      text-decoration: none;
      padding: 10px 15px;
      display: block;
    }
    nav ul li a:hover { background: rgba(255,255,255,0.2); border-radius:5px; }
    nav ul li ul {
      position: absolute;
      top: 40px;
      left: 0;
      background: rgba(0,0,0,0.8);
      display: none;
      flex-direction: column;
      min-width: 150px;
    }
    nav ul li:hover > ul { display: flex; }
    nav ul li ul li a { padding: 10px; }
    .menu-toggle { display: none; font-size:28px; color:#fff; cursor:pointer; }

    /* Banner Overlay Text */
    .video-overlay {
      position: relative;
      width: 100%;
      height: 100vh;
      background-color: rgba(22,34,57,0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
      z-index: 1;
    }
    .caption h6 { font-size: 18px; margin-bottom: 10px; color: #FFD700; }
    .caption h2 { font-size: 40px; color: white; text-transform: uppercase; margin-bottom: 20px; }
    .main-button { display: flex; gap:15px; justify-content:center; flex-wrap:wrap; align-items:center; }
    .btn { padding: 10px 20px; border-radius: 5px; text-decoration:none; color:white; font-weight:bold; transition: background 0.3s ease; }
    .btn-blue { background-color:#063d76; } .btn-blue:hover { background-color:#0a58ca; }
    .btn-orange { background-color:orange; } .btn-orange:hover { background-color:darkorange; }

    /* Content Section */
    .content {
      padding: 50px 20px;
      background-color: rgba(255,255,255,0);
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .content h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #063d76;
      background-color: #cce6ff;
      display: inline-block;
      padding: 10px 20px;
      border-radius: 10px;
    }

    /* Program Cards */
    .card-container {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      justify-items: center;
      margin-top: 30px;
    }
    .card {
      background-color:white;
      border-radius:10px;
      overflow:hidden;
      width:320px;
      box-shadow:0 5px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover { transform:translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.3); }
    .card img { width:100%; height:auto; display:block; object-fit:contain; }
    .card-text { padding:15px; text-align:center; }
    .card-text h3 { margin-bottom:10px; color:#063d76; font-size:22px; }
    .card-text p { font-size:15px; color:#333; }

    /* Trustees Section */
    #trustees { padding:60px 20px; background-color: rgba(255,255,255,0); display:flex; flex-direction:column; align-items:center; }
    .trustee-container { position: relative; width:90%; max-width:900px; overflow:hidden; }
    .trustee { display:none; flex-direction:column; align-items:center; text-align:center; transition:opacity 0.5s ease; }
    .trustee.active { display:flex; }
    .trustee img { width:200px; height:200px; object-fit:cover; border-radius:50%; margin-bottom:20px; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
    .trustee h3 { color:#063d76; margin-bottom:15px; font-size:22px; }
    .trustee p { font-size:15px; color:#333; line-height:1.6; max-width:700px; }
    .trustee-nav { margin-top:30px; display:flex; gap:20px; }
    .trustee-nav button {
      background-color: #063d76; color:white; border:none; padding:10px 20px; border-radius:10px; font-size:20px; cursor:pointer; transition:background 0.3s ease;
    }
    .trustee-nav button:hover { background-color:#0a58ca; }

    /* Responsive */
    @media (max-width:768px){
      .menu-toggle { display:block; }
      nav ul { position:absolute; top:60px; right:0; background:rgba(0,0,0,0.95); flex-direction:column; width:220px; display:none; z-index:1001; }
      nav ul.showing { display:flex; }
      nav ul li ul { position:static; display:none; flex-direction:column; }
      nav ul li.show > ul { display:flex; }
      nav ul li > a::after { content:" ▾"; float:right; }
      .caption h2 { font-size:26px; }
      .caption h6 { font-size:14px; }
      .card-container { grid-template-columns:1fr; align-items:center; }
      .card { width:95%; }
      .trustee img { width:150px; height:150px; }
      .trustee p { font-size:14px; }
      .trustee-nav button { padding:8px 16px; font-size:18px; }
    }

      .curriculum-card:hover {
    transform: translateY(-5px);
    box-shadow:0 12px 30px rgba(0,0,0,0.2);
  }

    footer a:hover {
    color:#FFD700;
  }
  footer .fab:hover {
    color:#FFD700;
    transform: scale(1.2);
    transition: transform 0.3s, color 0.3s;
  }
  .partners-wrapper {
    width: 100%;
    overflow: hidden;
    position: relative;
  }

  .partners-scroll {
    display: flex;
    gap: 40px;
    animation: scrollLeft 25s linear infinite;
  }

  .partner {
    flex: 0 0 auto;
    min-width: 180px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .partner img {
    max-width: 120px;
    max-height: 60px;
    object-fit: contain;
  }

  /* Infinite scroll animation */
  @keyframes scrollLeft {
    from {
      transform: translateX(0);
    }
    to {
      transform: translateX(-50%);
    }
  }
  .btn-readmore {
  display: inline-block;
  background-color: #063d76;
  color: white;
  padding: 12px 25px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.btn-readmore:hover {
  background-color: #042b54;
  transform: scale(1.05);
}

  </style>
</head>
<body>

  <!-- Video Background -->
  <video autoplay muted loop playsinline id="bg-video">
    <source src="assets/videos/advert-video.mp4" type="video/mp4">
  </video>

  <?php include 'includes/menu.php'; ?>
  <?php include 'includes/banner.php'; ?>

  <!-- Program Cards Section -->
  <section class="content">
    <h2>OUR SCHOOLS</h2>
    <div class="card-container">
      <div class="card">
        <img src="assets/img/school-1.jpg" alt="Pre-School">
        <div class="card-text"><h3>Pre-School</h3><p>Helping The Growth Of The Upcoming Future</p></div>
      </div>
      <div class="card">
        <img src="assets/img/school-2.jpg" alt="Junior High School Boys">
        <div class="card-text"><h3>Junior High School Boys</h3><p>Teaching The Leaders Of Tomorrow</p></div>
      </div>
      <div class="card">
        <img src="assets/img/school-3.jpg" alt="Senior High School Boys">
        <div class="card-text"><h3>Senior High School Boys</h3><p>Giving Them The Strong Values They Would Need</p></div>
      </div>
      <div class="card">
        <img src="assets/img/school-4.jpg" alt="Senior High School Girls">
        <div class="card-text"><h3>Senior High School Girls</h3><p>Science</p></div>
      </div>
    </div>
  </section>






  <!-- Trustees Section -->
  <section class="content" id="trustees">
    <h2>OUR TRUSTEES</h2>
<p style="text-align:center; max-width:700px; margin:10px auto 40px auto; font-size:16px; color:white; background-color:#063d76; padding:15px 20px; border-radius:10px;">
  Visionary leaders guiding TINASCO's educational excellence
</p>


   <div class="trustee-container">
  <div class="trustee active" id="trustee1">
    <div style="background-color:white; padding:30px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.2); text-align:center;">
      <img src="assets/img/abdullah.jpg" alt="Abdullah Tivnikli" style="width:200px; height:200px; border-radius:50%; object-fit:cover; margin-bottom:20px;">
      <h3 style="color:#063d76; margin-bottom:15px; font-size:22px;">Abdullah TİVNİKLİ</h3>
      <p style="font-size:15px; color:#333; line-height:1.6; max-width:700px; margin:0 auto;">
    Born in Erzurum in 1959, Abdullah Tivnikli completed his primary and secondary education in Erzurum. He earned his undergraduate degree in Mechanical Engineering from Istanbul Technical University (ITU) and his Master's degree in Business Administration. In 1986, alongside his brother Fahreddin Tivnikli, he founded Eksim Dış Ticaret AŞ. Abdullah Tivnikli continued his success in food and foreign trade through investments in energy and real estate, turning Eksim Holding into one of Turkey's leading industrial holdings. He was a visionary entrepreneur in numerous sectors, including participation banking, telecommunications, food, and energy.

During his time in the UK, Abdullah Tivnikli closely studied and initiated the modeling of participation banking. He played a pioneering role in establishing the legal framework for participation banking in Türkiye and in the founding of Albaraka Türk and Kuveyt Türk. From 1988, he served as a Board Member of Kuveyt Türk Participation Bank, became the Vice Chairman of the Board in 2001, and served as a Board Member of Türk Telekom from 2008 onwards.

Abdullah Tivnikli did not limit his life to business and trade. He always dedicated time and resources to charitable and foundation activities both domestically and internationally. In 2009, he founded the Istanbul Research and Education Foundation (İSAR), also known as İSAR Vakfı. He was among the founders of many foundations and organizations, including İSAR Vakfı and SETA. Additionally, he was a Member of the Board of Trustees of Istanbul Sabahattin Zaim University and served as the Honorary Consul of Bahrain. Abdullah Tivnikli passed away on November 6, 2018. Following his death, İSAR Vakfı was renamed Abdullah Tivnikli İSAR Vakfı.
     </p>
    </div>
  </div>

  <div class="trustee" id="trustee2">
    <div style="background-color:white; padding:30px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.2); text-align:center;">
      <img src="assets/img/ismail.jpg" alt="İsmail Fahreddin Tivnikli" style="width:200px; height:200px; border-radius:50%; object-fit:cover; margin-bottom:20px;">
      <h3 style="color:#063d76; margin-bottom:15px; font-size:22px;">İsmail Fahreddin TİVNİKLİ</h3>
      <p style="font-size:15px; color:#333; line-height:1.6; max-width:700px; margin:0 auto;">
Born in Erzurum in 1954, İsmail Fahreddin Tivnikli completed his primary, secondary, and high school education in Erzurum. He graduated from Istanbul Technical University (ITU) with a degree in Mechanical Engineering.

As a member of one of Erzurum's established merchant families, along with his brother Abdullah Tivnikli, laid the foundations of Eksim Holding in 1986 by establishing Eksim Dış Ticaret AŞ in Istanbul. The story of Eksim Holding, which began with food and foreign trade, continued in later years with successes in energy production, electricity distribution, and real estate.

Until his passing, Fahreddin Tivnikli was actively involved in the management of Eksim Holding. He dedicated a significant portion of his time outside of his business activities to charitable and foundation work, leading numerous initiatives both domestically and internationally.

As one of the founders and long-time trustee members of the Aziz Mahmud Hüdayi Foundation, he actively participated in and contributed to many foundations and charitable initiatives.

İsmail Fahreddin Tivnikli passed away on December 4, 2014.
     </p>
    </div>
  </div>
</div>

<div class="trustee-nav">
  <button class="prev">
    <img src="assets/img/abdullah.jpg" alt="Previous Trustee" style="width:60px; height:60px; border-radius:50%; object-fit:cover;">
  </button>
  <button class="next">
    <img src="assets/img/ismail.jpg" alt="Next Trustee" style="width:60px; height:60px; border-radius:50%; object-fit:cover;">
  </button>
</div>


  </section>





  <!-- Our Managers Section -->
<section style="padding:60px 20px; text-align:center; font-family:Arial, sans-serif;">
  <h2 style="text-align:center; margin-bottom:50px; color:#063d76; background-color:#cce6ff; display:inline-block; padding:10px 20px; border-radius:10px;">
    Our Managers
  </h2>

  <p style="text-align:center; max-width:700px; margin:10px auto 40px auto; font-size:16px; color:white; background-color:#063d76; padding:15px 20px; border-radius:10px;">
    Leading with vision and dedication to ensure the success of TINASCO.
  </p>

  <div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap;">
    <!-- Manager -->
    <div style="background:white; border-radius:15px; padding:20px; width:250px; box-shadow:0 4px 12px rgba(0,0,0,0.1); text-align:center;">
      <img src="assets/img/manager1.png" alt="Manager" style="width:180px; height:180px; border-radius:50%; object-fit:cover; margin-bottom:15px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
      <h3 style="color:#063d76; font-size:20px; margin-bottom:8px;">Mr. Orhun KIYCI</h3>
      <p style="font-size:14px; color:#555;">General Manager</p>
    </div>

    <!-- Assistant Manager -->
    <div style="background:white; border-radius:15px; padding:20px; width:250px; box-shadow:0 4px 12px rgba(0,0,0,0.1); text-align:center;">
      <img src="assets/img/assistant-manager.jpg" alt="Assistant Manager" style="width:180px; height:180px; border-radius:50%; object-fit:cover; margin-bottom:15px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
      <h3 style="color:#063d76; font-size:20px; margin-bottom:8px;">Mr. M.M. KHALIL</h3>
      <p style="font-size:14px; color:#555;">Assistant General Manager</p>
    </div>
  </div>
</section>


<!-- Curriculum Section -->
<section class="content" id="curriculum" style="padding:60px 20px; background-color:transparent;">
  <h2 style="text-align:center; margin-bottom:50px; color:#063d76; background-color:#cce6ff; display:inline-block; padding:10px 20px; border-radius:10px;">Our Curriculum</h2>

  <!-- GSE Curriculum -->
  <div class="curriculum-container">
    <div class="curriculum-card" style="background:white; border-radius:15px; padding:30px; box-shadow:0 8px 25px rgba(0,0,0,0.15); margin-bottom:40px; transition: transform 0.3s ease;">
      <h3 style="color:#063d76; margin-bottom:20px;">GSE Curriculum Overview</h3>
      <p style="font-size:16px; color:#333; margin-bottom:20px;">
        Our GES-based academic program offers a comprehensive educational journey from Nursery through Senior High School, nurturing students at every stage of development.
      </p>

      <!-- GSE Levels -->
      <div class="level-card" style="margin-bottom:20px; padding:20px; border-left:5px solid #063d76; background:#f9fbff; border-radius:10px;">
        <h4 style="color:#0a58ca; margin-bottom:10px;">Nursery with Crèche (Ages 3 months – 5 years)</h4>
        <p style="font-size:15px; color:#333;">We provide a warm, supportive environment where young children thrive. Our classrooms are fully equipped with engaging learning materials, and our library encourages early reading habits and imagination.</p>
      </div>

      <div class="level-card" style="margin-bottom:20px; padding:20px; border-left:5px solid #063d76; background:#f9fbff; border-radius:10px;">
        <h4 style="color:#0a58ca; margin-bottom:10px;">Junior High School (JHS)</h4>
        <p style="font-size:15px; color:#333;">Our three-year JHS program is rooted in the GES curriculum and prepares students for the BECE. A unique two-semester Special Intensive Programme is offered students.</p>
      </div>

      <div class="level-card" style="padding:20px; border-left:5px solid #063d76; background:#f9fbff; border-radius:10px;">
        <h4 style="color:#0a58ca; margin-bottom:10px;">Senior High School (SHS)</h4>
        <p style="font-size:15px; color:#333;">Our SHS program is designed to prepare students for the WASSCE. We offer a range of electives, including Science, Arts, and Business, ensuring students receive a well-rounded education.</p>
      </div>
    </div>

    <!-- IGCSE Curriculum -->
    <div class="curriculum-card" style="background:white; border-radius:15px; padding:30px; box-shadow:0 8px 25px rgba(0,0,0,0.15); margin-bottom:40px; transition: transform 0.3s ease;">
      <h3 style="color:#063d76; margin-bottom:20px;">IGCSE Curriculum Overview</h3>
      <p style="font-size:16px; color:#333; margin-bottom:20px;">
        Secondary education is undergoing considerable transformation worldwide to improve quality and suitability for each student. After extensive consultation with international educationists, the IGCSE was developed for ages 14–16.
      </p>
      <p style="font-size:15px; color:#333; margin-bottom:20px;">
        TINASCO has introduced this curriculum, fusing it with the GES curriculum to prepare students for the IGCSE in the secondary department.
      </p>

      <h4 style="color:#0a58ca; margin-bottom:15px;">The aims of the IGCSE are:</h4>
      <ul style="font-size:15px; color:#333; line-height:1.8;">
        <li>To promote international understanding</li>
        <li>To support modern curriculum development</li>
        <li>To set widely-recognized standards</li>
        <li>To encourage good teaching practice</li>
      </ul>
    </div>
  </div>
</section>

  


<!-- Partners Section -->
<section style="padding:60px 20px; text-align:center; font-family:Arial, sans-serif; overflow:hidden;">
  <h2 style="text-align:center; margin-bottom:50px; color:#063d76; background-color:#cce6ff; display:inline-block; padding:10px 20px; border-radius:10px;">Our Partners</h2>

  <p style="text-align:center; max-width:700px; margin:10px auto 40px auto; font-size:16px; color:white; background-color:#063d76; padding:15px 20px; border-radius:10px;">
    We are proud to collaborate with organizations and institutions that share our vision of educational excellence.
</p>

  <!-- Auto-scroll wrapper -->
  <div class="partners-wrapper">
    <div class="partners-scroll">
      <!-- Partner Logos (repeat to create infinite effect) -->
      <div class="partner"><img src="assets/img/partner1.png" alt="Partner 1"></div>
      <div class="partner"><img src="assets/img/partner2.png" alt="Partner 2"></div>
      <div class="partner"><img src="assets/img/partner3.png" alt="Partner 3"></div>
      <div class="partner"><img src="assets/img/partner4.png" alt="Partner 4"></div>
      <div class="partner"><img src="assets/img/partner5.png" alt="Partner 5"></div>
      <div class="partner"><img src="assets/img/partner6.png" alt="Partner 6"></div>

      <!-- Duplicate set for seamless infinite loop -->
      <div class="partner"><img src="assets/img/partner1.png" alt="Partner 1"></div>
      <div class="partner"><img src="assets/img/partner2.png" alt="Partner 2"></div>
      <div class="partner"><img src="assets/img/partner3.png" alt="Partner 3"></div>
      <div class="partner"><img src="assets/img/partner4.png" alt="Partner 4"></div>
      <div class="partner"><img src="assets/img/partner5.png" alt="Partner 5"></div>
      <div class="partner"><img src="assets/img/partner6.png" alt="Partner 6"></div>
    </div>
  </div>
</section>

<style>

</style>


  <?php include 'includes/footer.php'; ?>
</body>
</html>
