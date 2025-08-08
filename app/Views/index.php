<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>JAKARTA UTARA</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .judul {
      text-align: center;
      font-size: 2rem;
      color: white;
      padding: 30px 60px;
      background-color: rgba(30, 146, 240, 0.51);
      border-radius: 50px;
      box-shadow: 0 9px 10px rgba(250, 4, 4, 0.2);
      backdrop-filter: blur(5px);
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .judul:hover {
      background-color: rgba(155, 91, 91, 0.5);
    }

    *, *:before, *:after { box-sizing: border-box; }
html { height: 100%; }
body {
  display:          flex;
  align-items:      center;
  justify-content:  center;
  min-height:       100%;
  background-color: #f5f6f9;
}

.logo-container {
  position: relative;
  
  &:before {
    content:  "";
    position: absolute;
    top:      calc( 100% - 2px );
    width:    100%;
    height:   4px;
    background-color: #cf0000;
    transform-origin: center center;
    transform: scaleX( 0 );
    
    animation: line-animation 3s ease infinite alternate;
  }
  
  h1#page-logo {
    font: bold 6rem 'Arial', sans-serif;
    
    animation: clip-path-reveal-1 3s ease infinite alternate;
  }
}

@keyframes line-animation {
  0% { transform: scaleX( 0 ); }
  15% { transform: scaleX( 0 ); }
  20%, 25% { transform: scaleX( 1 ); top: calc( 100% - 2px ); }
  50% { transform: scaleX( 1 ); top: 0px; }
  70% { transform: scaleX( 0.2 ); top: 0px; }
  80%, 100% { transform: scaleX( 0.2 ); top: 0px; }
}

@keyframes clip-path-reveal-1 {
  0%, 25% { clip-path: polygon(0 100%, 100% 100%, 100% 100%, 0% 100%); }
  50% { clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%); }
}

a{
  text-decoration: none;
}
  </style>
</head>
<body>
     <!-- <a mengaitkan url yang mau kita gunakan untuk masuk kedalam halaman yang lain nya, jadi disaat kita klik tulisan PPKD JAKARTA UTARA AKAN masuk kedalam halaman menu  -->
  
  
    <div class="logo-container">
  <h1 id="page-logo"><a href="/menu">PPKD JAKARTA UTARA</a></h1>
</div>


</body>
</html>

 






