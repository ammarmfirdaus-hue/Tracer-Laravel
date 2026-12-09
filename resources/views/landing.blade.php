<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tracer Study SMK Mitra Industri</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
      background:#eeeeee;
      color:#333;
    }

    .topbar{
      background:#0b2c6f;
      color:#fff;
      padding:10px 30px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      flex-wrap:wrap;
    }

    .brand{
      display:flex;
      align-items:center;
      gap:10px;
      font-weight:bold;
    }

    .brand img{
      width:45px;
      height:45px;
    }

    .menu a{
      color:#fff;
      text-decoration:none;
      margin:0 12px;
      font-size:14px;
    }

    .menu a:hover{
      text-decoration:underline;
    }

    .hero{
      position:relative;
      background:url('{{ asset('assets/image/smk_mitra.jpg') }}') center/cover no-repeat;
      height:300px;
    }

    .hero .overlay{
      position:absolute;
      inset:0;
      background:rgba(0,0,0,0.5);
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:#fff;
    }

    .hero h1{
      font-size:36px;
      letter-spacing:2px;
    }

    .hero span{
      font-size:18px;
    }

    .hero-btn{
     margin-top:20px;
     background:#ffcc00;
     color:#000;
     padding:12px 28px;
     border-radius:30px;
     font-weight:bold;
     text-decoration:none;
     font-size:15px;
     transition:0.3s ease;
     border:none;
     cursor:pointer;
    }

    .hero-btn-2{
     margin-top:20px;
     background:#00c851;
     color:#000;
     padding:12px 28px;
     border-radius:30px;
     font-weight:bold;
     text-decoration:none;
     font-size:15px;
     transition:0.3s ease;
    }

    .hero-btn:hover{
     background:#ffc107;
     transform:scale(1.05);
    }

    .hero-btn-2:hover{
     background:#33d17a;
     transform:scale(1.05);
    }

    .container{
      max-width:1100px;
      margin:40px auto;
      background:#fff;
      padding:40px;
      border-radius:8px;
      box-shadow:0 2px 15px rgba(0,0,0,0.1);
    }

    .container h2{
      color:#0b2c6f;
      font-size:28px;
      font-weight:700;
      margin-bottom:20px;
      letter-spacing:0.5px;
    }

    .container h4{
      color:#0b2c6f;
      font-size:16px;
      font-weight:700;
      margin-top:25px;
      margin-bottom:15px;
      text-align:center;
    }

    .container h5{
      color:#0b2c6f;
      font-size:15px;
      font-weight:600;
      margin-top:20px;
      margin-bottom:12px;
    }

    .container p{
      line-height:1.8;
      margin-bottom:20px;
      font-size:15px;
      color:#333;
      text-align:justify;
    }

    ul{
      margin:15px 0 20px 30px;
      list-style-position:outside;
    }

    ul li{
      margin-bottom:10px;
      line-height:1.8;
      color:#333;
    }

    .result-title{
      text-align:center;
      font-weight:bold;
      margin:30px 0 15px;
      font-size:18px;
      color:#0b2c6f;
    }

    .cards{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:20px;
    }

    .card{
      border:2px solid #0a0808;
      border-radius:8px;
      overflow:hidden;
      background:#fafafa;
    }

    .card img{
      width:100%;
      height:160px;
      object-fit:cover;
    }

    .card-body{
      padding:12px;
    }

    .card-body h3{
      font-size:14px;
      margin-bottom:8px;
      color:#0b2c6f;
      text-align:center;
    }

    .btn-detail{
     display:block;
     width:100%;
     max-width:280px;
     margin:15px auto 5px;
     padding:12px 0;
     background: linear-gradient(135deg,#0b2c6f,#1f5eff);
     color:#fff;
     text-align:center;
     border-radius:50px;
     font-weight:600;
     letter-spacing:1px;
     text-decoration:none;
     transition:0.4s ease;
    }

    .btn-detail:hover{
     transform: scale(1.05);
     box-shadow:0 10px 20px rgba(0,0,0,0.2);
    }

    footer{
      background:#0b2c6f;
      color:#fff;
      text-align:center;
      padding:15px;
      margin-top:40px;
      font-size:14px;
    }

    @media(max-width:768px){
      .cards{grid-template-columns:1fr 1fr;}
      .hero h1{font-size:26px;}
    }

    @media(max-width:500px){
      .cards{grid-template-columns:1fr;}
      .menu{text-align:center;width:100%;margin-top:10px;}
    }

    .menu.active{
      display:flex;
    }

    .menu a{
     padding:12px;
     border-top:1px solid rgba(255,255,255,0.2);
    }

    @keyframes slideDown{
     from{
        opacity:0;
        transform:translateY(-10px);
      }
      to{
        opacity:1;
        transform:translateY(0);
      }
    }

    .burger{
     display:none;
     width:30px;
     height:22px;
     position:relative;
     cursor:pointer;
     z-index:999;
    }

    .burger span{
     position:absolute;
     width:100%;
     height:3px;
     background:#fff;
     border-radius:10px;
     transition:0.4s cubic-bezier(.68,-0.55,.27,1.55);
    }

    .burger span:nth-child(1){ top:0; }
    .burger span:nth-child(2){ top:9px; }
    .burger span:nth-child(3){ top:18px; }

    .burger.active span:nth-child(1){
     transform:rotate(45deg);
     top:9px;
    }
    .burger.active span:nth-child(2){
     opacity:0;
     transform:translateX(-20px);
    }
    .burger.active span:nth-child(3){
     transform:rotate(-45deg);
     top:9px;
    }

    @media(max-width:768px){
      .burger{
       display:block;
      }

      .menu{
       position:absolute;
       top:50px;
       left:0;
       width:100%;
       background:#0b2c6f;
       display:none;
       flex-direction:column;
       text-align:center;
       z-index:998;
       animation: slideDown 0.6s ease-in-out;
      }

      .menu a{
       padding:15px;
       display:block;
       font-size:15px;
       border-bottom:1px solid rgba(255, 255, 255, 0.2);
      }

      .menu.active{
       display:flex;
      }
    }

    .footer{
      background: linear-gradient(135deg, #021f5f, #042b7a);
      color: #fff;
      padding: 60px 20px;
      font-family: Arial, sans-serif;
    }

    .footer-container{
      max-width: 1200px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 40px;
    }

    .footer h3{
      margin-bottom: 15px;
      font-size: 20px;
    }

    .footer ul{
      list-style: none;
      padding: 0;
    }

    .footer ul li{
      margin-bottom: 12px;
    }

    .footer a{
      color: #ffffff;
      text-decoration: none;
      position: relative;
      display: inline-block;
      transition: 0.3s ease;
    }

    .footer-bottom{
      grid-column: 1 / -1;
      text-align:center;
      margin-top:40px;
      padding-top:15px;
      border-top:1px solid rgba(255,255,255,0.2);
      font-size:13px;
    }

    .footer a::after{
      content: "";
      position: absolute;
      left: 0;
      bottom: -4px;
      width: 0;
      height: 2px;
      background: #00b4ff;
      transition: 0.3s ease;
    }

    .footer a:hover{
      color: #00c3ff;
      transform: translateX(6px);
    }

    .footer a:hover::after{
      width: 100%;
    }

    .footer-col{
      animation: fadeUp 0.8s ease forwards;
    }

    .footer-bottom{
      animation: fadeUp 1s ease;
    }

    @keyframes fadeUp{
      from{
        opacity: 0;
        transform: translateY(30px);
      }
      to{
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px){
      .footer-container{
        grid-template-columns: 1fr;
        text-align: left;
      }
    }
  </style>
</head>
<body>
<div class="topbar">
  <div class="brand">
    <img src="{{ asset('assets/image/LogoMitra.png') }}" alt="Logo SMK Mitra Industri">
    <span>SMK Mitra Industri MM2100</span>
  </div>
  <div class="burger" onclick="toggleMenu()">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <div class="menu">
    <a href="https://smkind-mm2100.sch.id/">Beranda</a>
    <a href="https://smkind-mm2100.sch.id/profile/">Profil</a>
    <a href="https://smkind-mm2100.sch.id/fasilitas/">Fasilitas</a>
    <a href="https://sites.google.com/view/perpustakaandigitalsmkmitraind/">Perpustakaan</a>
    <a href="https://osismitraindustri.simdif.com/">OSIS</a>
  </div>
</div>

<section class="hero">
  <div class="overlay">
    <h1>TRACER STUDY</h1>
    <span>SMK MITRA INDUSTRI MM2100</span>
    <br>

    @auth
      @php
        $dashboardUrl = in_array(auth()->user()->role, ['admin', 'kepsek'], true)
          ? route('admin.dashboard')
          : route('alumni.dashboard');
      @endphp
      <a href="{{ $dashboardUrl }}" class="hero-btn">
        Ke Halaman {{ auth()->user()->role }}
      </a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="hero-btn">Logout</button>
      </form>
    @else
      <a href="{{ route('admin.login') }}" class="hero-btn">
        Login Admin
      </a>
      <a href="{{ route('login') }}" class="hero-btn-2">
        Login Alumni
      </a>
    @endauth
  </div>
</section>

<div class="container">
  <h2>Tentang <i>Tracer Study</i></h2>
  <p>SMK Mitra Industri MM2100 terus berkomitmen untuk meningkatkan kualitas pendidikan dan relevansi lulusannya dengan dunia kerja serta pendidikan tinggi melalui program <i>Tracer Study</i>. Program ini bertujuan untuk melacak dan menganalisis jejak alumni setelah mereka lulus dari sekolah, guna mendapatkan data yang akurat terkait dengan keberhasilan lulusan dalam dunia kerja, wirausaha, maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.</p>
  <h5>Melalui <i>Tracer Study</i>, SMK Mitra Industri dapat mengumpulkan informasi mengenai :</h5>
  <ul>
    <li>Status pekerjaan alumni (bekerja, wirausaha, atau melanjutkan pendidikan)</li>
    <li>Kesesuaian kompetensi yang didapat selama di sekolah dengan pekerjaan saat ini</li>
    <li>Masukan dari alumni untuk meningkatkan mutu pendidikan di sekolah</li>
    <li>Tantangan dan peluang yang dihadapi alumni di dunia kerja</li>
  </ul>
  <p>Hasil dari <i>Tracer Study</i> ini akan menjadi bahan evaluasi dan acuan bagi sekolah dalam menyusun kurikulum yang lebih relevan, meningkatkan program pelatihan, serta memperkuat kerja sama dengan dunia industri.</p>
  <p>SMK Mitra Industri mengajak seluruh alumni untuk berpartisipasi dalam program ini dengan mengisi kuesioner yang telah disediakan. Dengan dukungan dan partisipasi aktif dari para alumni, diharapkan <i>Tracer Study</i> ini dapat memberikan gambaran nyata tentang dampak pendidikan di SMK Mitra Industri dalam membentuk masa depan yang lebih cerah bagi para lulusannya. Mohon untuk Alumni bisa mengisikan <i>Link</i> telah di sediakan tersebut.</p>
  <h4>SMK MITRA INDUSTRI MM2100, PASTI BISA!</h4>

  <div class="result-title">HASIL <i>TRACER STUDY</i></div>
  <div class="cards">
    <div class="card">
      <img src="{{ asset('assets/image/HASILTS.png') }}" alt="Hasil Tracer Study Angkatan 1">
      <div class="card-body">
        <h3>ALUMNI ANGKATAN 1</h3>
        <a href="#" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="card">
      <img src="{{ asset('assets/image/HASILTS.png') }}" alt="Hasil Tracer Study Angkatan 2">
      <div class="card-body">
        <h3>ALUMNI ANGKATAN 2</h3>
        <a href="#" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="card">
      <img src="{{ asset('assets/image/HASILTS.png') }}" alt="Hasil Tracer Study Angkatan 3">
      <div class="card-body">
        <h3>ALUMNI ANGKATAN 3</h3>
        <a href="#" class="btn-detail">Lihat Detail</a>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleMenu(){
    const menu = document.querySelector(".menu");
    const burger = document.querySelector(".burger");

    menu.classList.toggle("active");
    burger.classList.toggle("active");
  }
</script>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h3>Sosial Media</h3>
      <ul>
        <li><a href="https://www.youtube.com/channel/UCXyS8encGuXjGfzZdpOHPYw" target="_blank"><i class="fab fa-youtube"></i> SMK Mitra Industri (Official)</a></li>
        <li><a href="https://www.instagram.com/mitra_industri/?hl=id" target="_blank"><i class="fab fa-instagram"></i> Mitra Industi (kab. Bekasi)</a></li>
        <li><a href="https://www.instagram.com/mitra_industri_02/" target="_blank"><i class="fab fa-instagram"></i> Mitra_Industri_02 (Kab. Pati)</a></li>
        <li><a href="https://www.facebook.com/SmkMitraIndustriMM2100/" target="_blank"><i class="fab fa-facebook"></i> SMK Mitra Industri</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Laman</h3>
      <ul>
        <li><a href="https://smkind-mm2100.sch.id/"><i class="fas fa-house"></i> Home</a></li>
        <li><a href="https://smkind-mm2100.sch.id/Profile/"><i class="fas fa-user"></i> Profil</a></li>
        <li><a href="http://smkind-mm2100.sch.id/fasilitas/"><i class="fas fa-building"></i> Fasilitas</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Link</h3>
      <ul>
        <li><a href="https://smkmitraindustrimm2100.com/login/"><i class="fas fa-book"></i> Akademik</a></li>
        <li><a href="https://smkind-mm2100.sch.id/ppdb/"><i class="fas fa-file-pen"></i> PPDB</a></li>
        <li><a href="https://bkk.smkmitraindustrimm2100.com/"><i class="fas fa-magnifying-glass"></i> BKK</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Kontak</h3>
      <ul>
        <li><a href="tel:02189983961"><i class="fas fa-phone"></i> (021) 8998-3961</a></li>
        <li><a href="mailto:smkmitraindustrimm2100@smkind-mm2100.sch.id"><i class="fas fa-envelope"></i> smkmitraindustrimm2100@smkind-mm2100.sch.id</a></li>
        <li><i class="fas fa-location-dot" style="color: #ffffff;"></i> <span style="color: #ffffff;">Kawasan Industri MM2100 Jl. Kalimantan Blok DD 1-1, Danau Indah, Kec. Cikarang Barat, Kabupaten Bekasi, Jawa Barat 17530</span></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <a href="https://polmind.ac.id/">© 2025 Politeknik Mitra Industri - Team NT</a>
  </div>
</footer>
</body>
</html>
