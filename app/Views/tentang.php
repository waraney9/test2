<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - PPKD Jakarta Utara</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    :root {
      --primary: #0066cc;
      --secondary: #004080;
      --accent: #00a0e0;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      line-height: 1.7;
      color: var(--dark);
      background-color: var(--light);
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    /* Header Section */
    .about-header {
      background: linear-gradient(rgba(207, 17, 17, 0.7), rgba(74, 184, 70, 0.7)), url('https://ppkdju.com/assets/img/hero-bg.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      text-align: center;
      padding: 50px 10px;
      margin-bottom: 50px;
      position: relative;
    }
    
    .about-header h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
      color: white;
    }
    
    .nav-buttons {
      position: absolute;
      top: 20px;
      left: 20px;
      display: flex;
      gap: 10px;
    }
    
    .nav-button {
      padding: 8px 15px;
      background-color: rgba(255, 255, 255, 0.2);
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 0.9rem;
    }
    
    .nav-button:hover {
      background-color: rgba(255, 255, 255, 0.3);
      transform: translateY(-2px);
    }
    
    .breadcrumb {
      display: flex;
      justify-content: center;
      list-style: none;
    }
    
    .breadcrumb li {
      margin: 0 10px;
      color: rgba(255, 255, 255, 0.8);
    }
    
    .breadcrumb li a {
      color: white;
      text-decoration: none;
      transition: 0.3s;
    }
    
    .breadcrumb li a:hover {
      color: var(--accent);
    }
    
    .breadcrumb li::after {
      content: '/';
      margin-left: 10px;
    }
    
    .breadcrumb li:last-child::after {
      content: '';
    }
    
    /* About Content */
    .about-content {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      margin-bottom: 60px;
    }
    
    .about-text {
      flex: 1;
      min-width: 300px;
    }
    
    .about-text h2 {
      color: var(--primary);
      font-size: 2rem;
      margin-bottom: 20px;
      position: relative;
      padding-bottom: 10px;
    }
    
    .about-text h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: var(--accent);
    }
    
    .about-text p {
      margin-bottom: 15px;
      color: var(--gray);
    }
    
    .about-image {
      flex: 1;
      min-width: 300px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .about-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.5s;
    }
    
    .about-image:hover img {
      transform: scale(1.03);
    }
    
    /* Vision Mission */
    .vision-mission {
      background-color: white;
      padding: 60px 0;
      margin-bottom: 60px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .vm-container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }
    
    .vision, .mission {
      flex: 1;
      min-width: 300px;
    }
    
    .vm-title {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }
    
    .vm-icon {
      width: 60px;
      height: 60px;
      background-color: var(--primary);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 20px;
      font-size: 1.5rem;
    }
    
    .vm-content h3 {
      color: var(--secondary);
      font-size: 1.5rem;
      margin-bottom: 15px;
    }
    
    .vm-content p {
      color: var(--gray);
    }
    
    .mission-list {
      list-style: none;
    }
    
    .mission-list li {
      margin-bottom: 10px;
      padding-left: 25px;
      position: relative;
      color: var(--gray);
    }
    
    .mission-list li::before {
      content: '\f00c';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: var(--accent);
      position: absolute;
      left: 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .about-header h1 {
        font-size: 2rem;
      }
      
      .breadcrumb {
        flex-direction: column;
        align-items: center;
      }
      
      .breadcrumb li {
        margin: 5px 0;
      }
      
      .breadcrumb li::after {
        display: none;
      }
      
      .nav-buttons {
        position: static;
        justify-content: center;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Header Section -->
  <section class="about-header">
    <div class="nav-buttons">
      <button class="nav-button" onclick="window.history.back()">
        <i class="fas fa-arrow-left"></i> Kembali
      </button>      
    </div>
    <div class="container">
      <h1>PPKD Jakarta Utara</h1>
    </div>
  </section>

  <!-- About Content -->
  <section class="container about-content">
    <div class="about-text">
      <h2>Selamat Datang di PPKD Jakarta Utara</h2>
      <p>PPKD (Pusat Pelatihan Kerja Daerah) Jakarta Utara merupakan unit pelaksana teknis Dinas Tenaga Kerja Provinsi DKI Jakarta yang bergerak di bidang pelatihan dan pengembangan kompetensi kerja.</p>
      <p>Sejak berdiri tahun 2005, kami telah melatih lebih dari 15.000 peserta dengan tingkat penyerapan tenaga kerja mencapai 78%. Kami berkomitmen untuk terus meningkatkan kualitas pelatihan guna memenuhi kebutuhan dunia kerja.</p>
      <p>PPKD Jakarta Utara dilengkapi dengan fasilitas pelatihan modern dan instruktur yang berpengalaman di bidangnya. Program pelatihan kami dirancang sesuai dengan kebutuhan industri terkini.</p>
    </div>
    <div class="about-image">
      <img src="images.jpg" alt="Gedung PPKD Jakarta Utara">
    </div>
  </section>

  <!-- Vision Mission Section -->
  <section class="vision-mission">
    <div class="container vm-container">
      <div class="vision">
        <div class="vm-title">
          <div class="vm-icon">
            <i class="fas fa-eye"></i>
          </div>
          <div class="vm-content">
            <h3>Visi Kami</h3>
            <p>"Menjadi pusat pelatihan kerja terdepan yang menghasilkan tenaga kerja kompeten, berdaya saing, dan berkarakter untuk mendukung pembangunan ekonomi daerah."</p>
          </div>
        </div>
      </div>
      
      <div class="mission">
        <div class="vm-title">
          <div class="vm-icon">
            <i class="fas fa-bullseye"></i>
          </div>
          <div class="vm-content">
            <h3>Misi Kami</h3>
            <ul class="mission-list">
              <li>Menyelenggarakan pelatihan kerja berbasis kompetensi</li>
              <li>Meningkatkan akses pelatihan bagi masyarakat</li>
              <li>Membangun kemitraan dengan dunia usaha/industri</li>
              <li>Mengembangkan kurikulum sesuai standar nasional</li>
              <li>Menyediakan fasilitas pelatihan yang memadai</li>
              <li>Mendorong jiwa kewirausahaan peserta</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    // Fallback untuk tombol back jika history kosong
    document.querySelector('.nav-button').addEventListener('click', function(e) {
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.location.href = 'index.html'; // Ganti dengan halaman default jika tidak ada history
      }
    });
  </script>
</body>
</html>