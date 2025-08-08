<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #fdfbfb, #ebedee);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 450px;
    }

    h1 {
      text-align: center;
      color: #1e92f0;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      transition: 0.3s ease;
    }

    input:focus, select:focus {
      border-color: #1e92f0;
      outline: none;
      box-shadow: 0 0 0 2px rgba(30, 146, 240, 0.2);
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #1e92f0;
      color: white;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #145fab;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Form Pendaftaran</h1>
    <form action="#" method="post">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="pelatihan">Pelatihan</label>
        <select id="pelatihan" name="pelatihan" required>
          <option value="">-- Pilih Pelatihan --</option>
          <option value="Desain Grafis">Desain Grafis</option>
          <option value="Otomotif">Otomotif</option>
          <option value="Administrasi Perkantoran">Administrasi Perkantoran</option>
        </select>
      </div>

      <button type="submit">Daftar Sekarang</button>
    </form>
  </div>

</body>
</html>


