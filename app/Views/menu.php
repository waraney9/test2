<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Utama - PPKD Jakarta Utara</title>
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
      background-color: var(--light);
      color: var(--dark);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    
    .header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .logo {
      width: 100px;
      height: auto;
      margin-bottom: 15px;
    }
    
    h1 {
      color: var(--secondary);
      font-size: 2.2rem;
      margin-bottom: 10px;
    }
    
    .subtitle {
      color: var(--gray);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }
    
    .menu-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      width: 100%;
      max-width: 1000px;
    }
    
    .menu-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
    }
    
    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }
    
    .menu-link {
      display: block;
      padding: 30px 20px;
      text-decoration: none;
      color: var(--dark);
    }
    
    .menu-icon {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 15px;
    }
    
    .menu-title {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 10px;
      color: var(--secondary);
    }
    
    .menu-desc {
      color: var(--gray);
      font-size: 0.9rem;
    }
    
    footer {
      margin-top: 50px;
      text-align: center;
      color: var(--gray);
      font-size: 0.9rem;
    }
    
    @media (max-width: 768px) {
      h1 {
        font-size: 1.8rem;
      }
      
      .subtitle {
        font-size: 1rem;
      }
      
      .menu-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="header">
    <img src="logo.png" alt="Logo PPKD" class="logo">
    <h1>PPKD Jakarta Utara</h1>
    <p class="subtitle">Pusat Pelatihan Kerja Daerah untuk Meningkatkan Keterampilan dan Kompetensi Kerja</p>
  </div>
  
  <div class="menu-container">
    <div class="menu-card">
      <a href="<?= base_url('tentang') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-info-circle"></i>
        </div>
        <h3 class="menu-title">Tentang Kami</h3>
        <p class="menu-desc">Profil, visi, misi, dan struktur organisasi PPKD Jakarta Utara</p>
      </a>
    </div>
    
    <div class="menu-card">
      <a href="<?= base_url('layanan') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-hand-holding-heart"></i>
        </div>
        <h3 class="menu-title">Layanan</h3>
        <p class="menu-desc">Program pelatihan dan layanan yang tersedia di PPKD Jakarta Utara</p>
      </a>
    </div>
    
    <div class="menu-card">
      <a href="<?= base_url('lowongan') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-briefcase"></i>
        </div>
        <h3 class="menu-title">Lowongan Kerja</h3>
        <p class="menu-desc">Informasi lowongan kerja dari mitra industri kami</p>
      </a>
    </div>
    
    <div class="menu-card">
      <a href="<?= base_url('jadwal') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-calendar-alt"></i>
        </div>
        <h3 class="menu-title">Jadwal Pelatihan</h3>
        <p class="menu-desc">Kalender pelatihan dan kegiatan PPKD Jakarta Utara</p>
      </a>
    </div>
    
    <div class="menu-card">
      <a href="<?= base_url('latihan') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-laptop-code"></i>
        </div>
        <h3 class="menu-title">Materi Latihan</h3>
        <p class="menu-desc">Modul dan bahan ajar untuk peserta pelatihan</p>
      </a>
    </div>
    
    <div class="menu-card">
      <a href="<?= base_url('pendaftaran') ?>" class="menu-link">
        <div class="menu-icon">
          <i class="fas fa-user-edit"></i>
        </div>
        <h3 class="menu-title">Pendaftaran</h3>
        <p class="menu-desc">Formulir pendaftaran peserta pelatihan PPKD Jakarta Utara</p>
      </a>
    </div>
  </div>
  
  <footer>
    <p>&copy; 2023 PPKD Jakarta Utara. Hak Cipta Dilindungi.</p>
    <p>&copy; coverdby WmSecurity</p>
  </footer>
</body>
</html>


