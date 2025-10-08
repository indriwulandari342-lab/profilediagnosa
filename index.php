<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Klinik Utama Diagnosa</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="logo atas.png">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>

  <!-- Google Fonts (pakai Nunito 400 & 700 supaya bold jalan) -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@700;900&display=swap" rel="stylesheet">
  <style>
    .font-didot {
    font-family: 'Didot', serif;
  }
    body {
      font-family: 'Nunito', sans-serif;
    }
  </style>
  <style>
    .check-circle {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9999px; /* full bulat */
    width: 20px;
    height: 20px;
    margin-right: 0.5rem;
    position: relative;
  }

  /* Ceklis putih */
  .check-circle::before {
    content: "✔";
    color: #fff; /* ceklis selalu putih */
    font-size: 12px;
    font-weight: bold;
    position: absolute;
  }
    /* Promo Spesial - gaya Latin */
    .promo-text {
      font-family: 'Great Vibes', cursive;
      font-size: 3rem;       /* agak besar biar anggun */
      font-weight: 400;      /* font ini udah tebal alami */
      background: linear-gradient(to right, #16a34a, #86efac);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Medical Check Up Jantung - bold, outline putih */
     .title-text {
      font-family: 'Poppins', sans-serif;
      font-weight: 900;
      color: #16a34a; /* hijau utama */
      -webkit-text-stroke: 2px #ffffff; /* outline putih */
      text-shadow: 2px 2px 5px rgba(0,0,0,0.25); /* biar lebih tegas */
    }
  </style>
</head>

<body class="bg-green-100 text-gray-900">

  <!-- Tombol WhatsApp -->
  <a href="https://wa.me/6282130471300?text=Halo saya ingin mendaftar" 
     target="_blank"
     class="fixed bottom-4 right-4 bg-green-600 text-white p-4 rounded-full shadow-lg hover:bg-green-700 transition transform hover:scale-110 z-50">
    <i class="fab fa-whatsapp text-3xl"></i>
  </a>

  <!-- Header / Navbar -->
  <header class="shadow-md sticky top-0 bg-green-200 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-3">
      
      <!-- Logo -->
      <a class="flex items-center space-x-3 flex-shrink-0" href="#">
        <img alt="Medicare logo" class="w-80 md:w-100 h-auto" src="navbar-removebg.png"/>
      </a>

       <!-- Desktop Navbar -->
      <nav>
        <ul class="hidden md:flex space-x-8 text-green-900 relative font-bold">
          <li><a class="hover:text-green-700 transition" href="index.php">Home</a></li>
          <li><a class="hover:text-green-700 transition" href="Layanankami.php">Tentang Kami</a></li>
          <li><a class="hover:text-green-700 transition" href="promo.html">Promo</a></li>
          <li class="relative">
            <button aria-haspopup="true" aria-expanded="false" id="services-btn" 
              class="flex items-center space-x-1 hover:text-green-700 transition focus:outline-none font-bold">
              <span>Pelayanan</span>
              <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <ul aria-label="submenu" 
                class="absolute left-0 top-full mt-1 w-56 bg-green-200 border border-green-400 rounded-md shadow-lg opacity-0 invisible transition-all duration-300 z-50 origin-top scale-95">
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html">Radiologi</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#ekg">Electrocardiography [EKG]</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#usg">Ultrasonography [USG]</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#audio">Audiometri</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#spiro">Spirometri</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#mcu">Medical Check Up [MCU]</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#lab">Laboratorium Patalogi Klinik</a></li>
              <li><a class="block px-4 py-2 hover:bg-green-300 text-green-900 font-bold" href="radiologi.html#treadmill">Treadmill</a></li>
            </ul>
          </li>
          <li><a class="hover:text-green-700 transition" href="review.php">Review</a></li>
        </ul>
      </nav>

      <!-- Mobile Button -->
      <div class="md:hidden flex items-center">
        <button aria-label="Toggle menu" class="text-green-900 focus:outline-none" id="menu-btn">
          <i class="fas fa-bars fa-2x"></i> 
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden bg-green-200 shadow-md" id="mobile-menu">
      <ul class="flex flex-col space-y-2 px-4 py-4 font-bold text-green-900">
        <li><a class="block hover:text-green-700 transition" href="index.php">Home</a></li>
        <li><a class="block hover:text-green-700 transition" href="Layanankami.php">Tentang Kami</a></li>
       <li><a class="block hover:text-green-700 transition" href="promo.html">Promo</a></li>
        <li>
          <button aria-haspopup="true" aria-expanded="false" id="mobile-services-btn" 
            class="w-full flex justify-between items-center px-2 py-2 font-bold hover:text-green-700 focus:outline-none">
            <span>Pelayanan</span>
            <i class="fas fa-chevron-down"></i>
          </button>
          <ul aria-label="submenu" 
              class="hidden flex-col pl-6 mt-1 space-y-1 text-green-900 font-bold" 
              id="mobile-services-menu">
            <li><a class="block hover:text-green-700 transition" href="radiologi.html">Radiologi</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#ekg">Electrocardiography [EKG]</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#usg">Ultrasonography [USG]</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#audio">Audiometri</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#spiro">Spirometri</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#mcu">Medical Check Up [MCU]</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#lab">Laboratorium Patalogi Klinik</a></li>
            <li><a class="block hover:text-green-700 transition" href="radiologi.html#treadmill">Treadmill</a></li>
          </ul>
        </li>
        <li><a class="block hover:text-green-700 transition" href="review.php">Review</a></li>
      </ul>
    </div>
  </header>
  <!-- Script menu dropdown -->
  <script>
    constmenuBtn = document.getElementById("menu-btn");
    constmobileMenu = document.getElementById("mobile-menu");
    constmobileServicesBtn = document.getElementById("mobile-services-btn");
    constmobileServicesMenu = document.getElementById("mobile-services-menu");

    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });

    mobileServicesBtn.addEventListener("click", () => {
      mobileServicesMenu.classList.toggle("hidden");
    });
  </script>
</body>
</html>





  <!-- Hero Section -->
  <section class="relative bg-green-100">
   <div class="max-w-7xl mx-auto px-4 py-20 flex flex-col md:flex-row items-center md:items-start">
    <div class="md:w-1/2 space-y-6">
    <h1 class="text-5xl font-bold text-green-900 " style="font-family: 'poppins'; ">
    Kesehatan Adalah Aset Berharga
  </h1>
     <p class="text-green-900 text-lg max-w-xl animate-fadeIn delay-200">
Bersama Klinik Utama Diagnosa, wujudkan hidup sehat dan berkualitas. Didukung dokter ahli, perawat profesional, serta fasilitas lengkap, kami berkomitmen untuk selalu memberikan layanan medis yang aman, nyaman, dan terpercaya.     </p>
     <div class="flex space-x-4 animate-fadeIn delay-400">
      <a class="bg-green-800 hover:bg-green-900 text-white px-6 py-3 rounded-md font-semibold transition transform hover:scale-105" href="#form-daftar">
       Daftar Online
      </a>
     </div>
    </div>
    <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center animate-fadeIn delay-600 relative w-full max-w-[600px] h-[400px]">
     <img alt="A friendly doctor consulting with a patient in a modern clinic room with medical equipment" class="rounded-lg shadow-lg max-w-full h-auto absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000" id="hero-image" src="icon2 (2).png" width="600" height="400"/>
 </div>
   </div>
  </section>
  <!-- Services Section -->
  <head>
  <!-- Tambah font cantik dari Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Raleway:wght@800&family=Open+Sans&display=swap" rel="stylesheet">
</head>
</section>

<section class="w-full py-20 bg-white">
  <div class="w-full">  <section id="layanan" class="mt-20"></section>
  
  <!-- Judul -->
  <div class="flex justify-center">
  <h2 class="text-4xl font-extrabold text-green-900 mb-16 relative text-center"
      style="font-family: 'Raleway', sans-serif;"
      data-aos="fade-up">
    PELAYANAN KAMI
    <span class="block w-24 h-1 bg-gradient-to-r from-green-700 to-green-400 mx-auto mt-3 rounded-full"></span>
  </h2>
</div>


  <div class="px-6 md:px-12">
  <div class="grid md:grid-cols-3 gap-8">
    <!-- Card Radiologi -->
    <a href="radiologi.html#radiologi" 
       class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
              hover:shadow-xl transition transform hover:-translate-y-2 
              hover:scale-105 duration-300">
      
      <img src="radiologi.jpg" alt="Radiologi" 
           class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
      
      <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
        Radiologi
      </h3>
      
      <p class="text-green-700 leading-relaxed" >
        Radiologi adalah layanan pemeriksaan medis menggunakan teknologi pencitraan seperti rontgen, USG, CT Scan, dan MRI.
      </p>
    </a>
  
    <a href="radiologi.html#ekg" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="ekg.jpg" alt="EKG" 
       class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
  
  <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
    Electrocardiography [EKG]
  </h3>
  
  <p class="text-green-700 leading-relaxed" >
    Electrocardiography (EKG) adalah pemeriksaan medis yang merekam aktivitas listrik jantung.
  </p>
</a>


   <!-- Card USG -->
<div class="bg-green-200 rounded-lg shadow-md p-6 text-center hover:shadow-xl transition transform hover:-translate-y-2 hover:scale-105 duration-300">
  <a href="radiologi.html#usg">
    <img src="usg.jpg" alt="USG" class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
    <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
      Ultrasonography [USG]
    </h3>
    <p class="text-green-700 leading-relaxed" >
      Ultrasonography (USG) adalah pemeriksaan medis menggunakan gelombang suara berfrekuensi tinggi untuk menghasilkan gambar organ dalam tubuh.
    </p>
  </a>
</div>

    <a href="radiologi.html#audio" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="audio.jpg" alt="Audiometri" class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
  <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
    Audiometri
  </h3>
 <p class="text-green-700 leading-relaxed text-center">
    Audiometri adalah pemeriksaan untuk mengukur kemampuan pendengaran seseorang.
  </p>

</a>
    <a href="radiologi.html#spiro" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="spiro.jpg" alt="Spirometri" 
       class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
  
  <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
    Spirometri
  </h3>
  
  <p class="text-green-700 leading-relaxed text-center">
    Spirometri adalah pemeriksaan fungsi paru-paru yang mengukur kapasitas dan aliran udara saat bernapas.
  </p>

</a>
    <a href="radiologi.html#mcu" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="mcu.jpg" alt="Medical Check Up" 
       class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
  
  <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
    Medical Check Up [MCU]
  </h3>
  
  <p class="text-green-700 leading-relaxed text-center">
    Pemeriksaan kesehatan menyeluruh untuk mendeteksi kondisi medis sejak dini.
  </p>

</a>
    <a href="radiologi.html#lab" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="patalogi 2.png" alt="Laboratorium Patologi Klinik" class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
    <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
      Laboratorium Patologi Klinik
    </h3>
    <p class="text-green-700 leading-relaxed">
      Pemeriksaan sampel tubuh seperti darah, urine, atau cairan lainnya.
    </p>
</a>

 <a href="radiologi.html#lab" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="anatomi.jpg" alt="Laboratorium Patologi Anatomi" class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
    <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
      Laboratorium Patologi Anatomi
    </h3>
    <p class="text-green-700 leading-relaxed">
      Pemeriksaan jaringan tubuh (biopsi, sitologi, atau operasi).
    </p>
  </a>

  <!-- Card 6 -->
    <a href="radiologi.html#treadmill" 
   class="block bg-green-200 rounded-lg shadow-md p-6 text-center 
          hover:shadow-xl transition transform hover:-translate-y-2 
          hover:scale-105 duration-300">

  <img src="treadmill.jpg" alt="Treadmill" class="mx-auto mb-4 w-28 h-28 object-cover shadow-md border border-green-500"/>
    <h3 class="text-xl font-bold text-green-900 mb-2" style="font-family: 'Raleway', sans-serif;">
      Treadmill
    </h3>
    <p class="text-green-700 leading-relaxed">
      Pemeriksaan jantung dengan aktivitas fisik menggunakan alat treadmill.
    </p>
  </a>

</div>
</section>

<!-- Promo -->
<section class="bg-white py-16 shadow-xl relative mb-24">
  <div class="max-w-7xl mx-auto px-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-16 relative px-6">
      <!-- Bagian Teks -->
      <div class="relative max-w-xl">
        <!-- Ornamen lingkaran transparan -->
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-green-200 rounded-full opacity-40 blur-xl"></div>
        <div class="absolute top-20 -left-16 w-20 h-20 bg-green-300 rounded-full opacity-30 blur-lg"></div>

        <!-- Promo Spesial -->
        <h2 class="promo-text mb-2 relative z-10 text-green-700 italic text-4xl">
          Promo Spesial
        </h2>


    <!-- Judul -->
    <h1 class="title-text text-6xl md:text-7xl font-bold mb-4 ml-6 text-green-700 relative z-10">
      "Medical <br> Check Up"
    </h1>

    <!-- Sub-deskripsi -->
    <p class="text-gray-600 text-lg mb-6 max-w-md relative z-10">
  Cek kesehatan rutin lebih mudah, cepat, dan terjangkau.  
  Pastikan kondisi tubuh tetap prima bersama layanan kami.
</p>

<!-- Harga -->
<p class="text-2xl font-bold text-green-700 relative z-10 mb-6">
  Mulai dari <span class="text-3xl">Rp 100.000</span>
</p>

    <!-- Ornamen tanda plus -->
    <div class="absolute -bottom-6 left-0 text-green-500 text-5xl font-bold opacity-70">+</div>
    <div class="absolute -bottom-12 left-28 text-green-400 text-3xl font-bold opacity-50">+</div>
  </div>

  <!-- Bagian Foto -->
  <div class="mt-10 md:mt-0 relative">
    <img src="lab.patalogi 2.png" 
         alt="Medical Check Up" 
         class="w-[420px] md:w-[600px] rounded-lg shadow-xl
                [mask-image:linear-gradient(to_right,transparent,black_20%,black_100%)]
                [-webkit-mask-image:linear-gradient(to_right,transparent,black_20%,black_100%)]
                [mask-repeat:no-repeat] [mask-size:cover]"/>

    <!-- Ornamen di sekitar foto -->
    <div class="absolute -top-6 -right-6 w-16 h-16 bg-green-300 rounded-full opacity-40 blur-md"></div>
    <div class="absolute bottom-0 -left-8 text-green-500 text-4xl font-bold opacity-60">+</div>

    <!-- Caption Foto -->
    <p class="absolute -bottom-8 right-0 text-sm text-gray-500">
  Gambar Laboratorium Patologi Klinik Utama Diagnosa
</p>


  </div>
</div>



    <!-- Paket Cards -->
     <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
  <!-- Paket Hemat -->
  <div class="bg-white rounded-xl shadow-2xl flex flex-col">
      <div class="bg-green-500 text-white text-lg font-bold py-3 text-center shadow-md rounded-t-xl">
        Paket Hemat
      </div>
      <ul class="p-6 text-gray-700 text-sm space-y-3 flex-1">
        <li class="flex items-center"><span class="check-circle bg-green-500"></span>Hematologi Rutin</li>
        <li class="flex items-center"><span class="check-circle bg-green-500"></span>Gula Darah Sewaktu</li>
        <li class="flex items-center"><span class="check-circle bg-green-500"></span>Cholesterol Total</li>
        <li class="flex items-center"><span class="check-circle bg-green-500"></span>Trigliserida</li>
        <li class="flex items-center"><span class="check-circle bg-green-500"></span>Asam Urat</li>
      </ul>
      <div class="mt-auto flex justify-center items-center gap-3 pb-6">
        <div class="bg-blue-800 text-white px-6 py-2 rounded-full shadow-lg text-center">
          <p class="line-through text-gray-300 text-xs">Rp 283.000,-</p>
          <p class="flex items-baseline justify-center gap-1">
            <span class="text-base">Rp</span>
            <span class="text-2xl font-extrabold">241.000,-</span>
          </p>
        </div>
        <a href="promo.html?paket=Hemat&harga=241000#form-daftar"
   class="bg-blue-800 text-white px-5 py-3 rounded-full shadow-lg 
          transition-colors duration-300 transform hover:scale-110 text-xl font-bold
          hover:bg-yellow-400 hover:text-blue-900">
  +
</a>
      </div>
    </div>

    <!-- Paket Mini -->
    <div class="bg-white rounded-xl shadow-2xl flex flex-col">
      <div class="bg-yellow-500 text-white text-lg font-bold py-3 text-center shadow-md rounded-t-xl">
        Paket Mini
      </div>
      <ul class="p-6 text-gray-700 text-sm space-y-3 flex-1">
        <li class="flex items-center"><span class="check-circle bg-yellow-500"></span>Hematologi Lengkap</li>
        <li class="flex items-center"><span class="check-circle bg-yellow-500"></span>Urine Lengkap</li>
        <li class="flex items-center"><span class="check-circle bg-yellow-500"></span>Rontgen Thorax</li>
      </ul>
      <div class="mt-auto flex justify-center items-center gap-3 pb-6">
        <div class="bg-blue-800 text-white px-6 py-2 rounded-full shadow-lg text-center">
          <p class="line-through text-gray-300 text-xs">Rp 285.000,-</p>
          <p class="flex items-baseline justify-center gap-1">
            <span class="text-base">Rp</span>
            <span class="text-2xl font-extrabold">230.000,-</span>
          </p>
        </div>
        <a href="promo.html?paket=Mini&harga=230000#form-daftar"
   class="bg-blue-800 text-white px-5 py-3 rounded-full shadow-lg 
          transition-colors duration-300 transform hover:scale-110 text-xl font-bold
          hover:bg-yellow-400 hover:text-blue-900">
  +
</a>
      </div>
    </div>

    <!-- Paket Paru Sehat -->
    <div class="bg-white rounded-xl shadow-2xl flex flex-col">
      <div class="bg-red-500 text-white text-lg font-bold py-3 text-center shadow-md rounded-t-xl">
        Paket Paru Sehat
      </div>
      <ul class="p-6 text-gray-700 text-sm space-y-3 flex-1">
        <li class="flex items-center"><span class="check-circle bg-red-500"></span>Hematologi Lengkap</li>
        <li class="flex items-center"><span class="check-circle bg-red-500"></span>Rontgen Thorax</li>
      </ul>
      <div class="mt-auto flex justify-center items-center gap-3 pb-6">
        <div class="bg-blue-800 text-white px-6 py-2 rounded-full shadow-lg text-center">
          <p class="line-through text-gray-300 text-xs">Rp 250.000,-</p>
          <p class="flex items-baseline justify-center gap-1">
            <span class="text-base">Rp</span>
            <span class="text-2xl font-extrabold">178.000,-</span>
          </p>
        </div>
<a href="promo.html?paket=Paru%20Sehat&harga=178000#form-daftar"
   class="bg-blue-800 text-white px-5 py-3 rounded-full shadow-lg 
          transition-colors duration-300 transform hover:scale-110 text-xl font-bold
          hover:bg-yellow-400 hover:text-blue-900">
  +
</a>

      </div>
    </div>
  </div>
</div>


    
    <!-- Tombol Lihat Selengkapnya -->
    <div class="text-right mt-10">
      <a href="promo.html" 
         class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition">
        Lihat Promo Lainnya →
      </a>
    </div>
  </div>
</section>

<!-- SECTION KEUNGGULAN -->
<section class="max-w-7xl mx-auto px-4 py-20 bg-gradient-to-r from-green-50 via-green-100 to-blue-50 relative">
  <!-- Judul Utama -->
  <h2 class="text-4xl md:text-5xl font-extrabold text-center text-green-900 mb-16 font-didot tracking-wide drop-shadow-lg" data-aos="fade-up">
    Kenapa pilih Diagnosa?
  </h2>

  <!-- Bagian 1 -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center mb-16">

    <!-- Dedication -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/time.png" alt="Dedication Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">Dedication</h3>
      <p class="text-gray-600">
        Kami selalu siap memberi waktu & tenaga penuh buat pelayanan terbaik untuk kamu.
      </p>
    </div>

    <!-- Integrity -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/handshake.png" alt="Integrity Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">Integrity</h3>
      <p class="text-gray-600">
        Jujur, tepat, dan bisa dipercaya. Itu prinsip yang selalu kami pegang.
      </p>
    </div>

    <!-- Accountable -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/checklist.png" alt="Accountable Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">Accountable</h3>
      <p class="text-gray-600">
        Kami bertanggung jawab penuh atas hasil pemeriksaan yang kamu dapat.
      </p>
    </div>

  </div>

  <!-- Bagian 2 -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">

    <!-- Grow -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/combo-chart.png" alt="Grow Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">Grow</h3>
      <p class="text-gray-600">
        Kami terus berkembang biar layanan makin nyaman dan berkualitas.
      </p>
    </div>

    <!-- New Technology -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/laptop.png" alt="New Technology Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">New Technology</h3>
      <p class="text-gray-600">
        Pemeriksaan didukung teknologi terbaru, hasil lebih cepat & akurat.
      </p>
    </div>

    <!-- Health & Safety -->
    <div class="flex flex-col items-center p-6 bg-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition-all">
      <img src="https://img.icons8.com/ios-filled/100/16a34a/worker-female.png" alt="Health & Safety Icon" class="w-16 h-16 mb-4 drop-shadow-md">
      <h3 class="text-lg font-bold text-green-900 mb-2">Health & Safety</h3>
      <p class="text-gray-600">
        Lingkungan kerja sehat & aman biar semua nyaman.
      </p>
    </div>

  </div>

  <!-- Wave Separator -->
  <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none rotate-180">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-20 fill-white">
      <path d="M321.39,56.44c58-10.79,114.16-30.13,
      172-41.86,82.39-16.72,168.19-17.73,250.45-.39,
      57.84,11.73,113.87,31.07,172,41.86,
      82.75,15.73,168.46,15.73,251.21,0V120H0V97.6
      A600.21,600.21,0,0,0,321.39,56.44Z"></path>
    </svg>
  </div>
</section>


<!-- SECTION FORM -->
<section id="form-daftar" class="mt-10 bg-white py-12 px-6">
  <div class="max-w-3xl mx-auto bg-gradient-to-r from-green-600 to-green-500 rounded-2xl shadow-2xl p-8">
    
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-center text-white mb-8 relative">
      Pendaftaran Online
      <span class="block w-24 h-1 bg-yellow-400 mx-auto mt-3 rounded"></span>
    </h2>

    <form action="#" method="POST" class="space-y-5">
      
      <!-- Row 1 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label for="nama" class="text-white text-sm font-semibold">Nama</label>
          <input id="nama" type="text" placeholder="Masukkan nama Anda"
            class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
        </div>
        <div>
          <label for="alamat" class="text-white text-sm font-semibold">Alamat</label>
          <input id="alamat" type="text" placeholder="Masukkan alamat Anda"
            class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
        </div>
      </div>

      <!-- Row 2 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label for="telepon" class="text-white text-sm font-semibold">Nomor Telepon</label>
          <input id="telepon" type="tel" placeholder="08xxxxxxxxxx"
            class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
        </div>
        <div>
          <label for="pelayanan" class="text-white text-sm font-semibold">Pilih Pelayanan</label>
          <select id="pelayanan"
            class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
            <option value="">-- Pilih Pelayanan --</option>
            <option>Radiologi</option>
            <option>Electrocardiography (EKG)</option>
            <option>Ultrasonography (USG)</option>
            <option>Audiometri</option>
            <option>Spirometri</option>
            <option>Medical Check Up (MCU)</option>
            <option>Laboratorium Patologi Klinik</option>
            <option>Laboratorium Patologi Anatomi</option>
            <option>Treadmill Test</option>
          </select>
        </div>
      </div>

      <!-- Date -->
      <div>
        <label for="date" class="text-white text-sm font-semibold">Tanggal</label>
        <input id="date" type="date"
          class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
      </div>

      <!-- Message -->
      <div>
        <label for="message" class="text-white text-sm font-semibold">Pesan</label>
        <textarea id="message" rows="4" placeholder="Tuliskan pesan tambahan..."
          class="w-full mt-1 p-3 rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-yellow-400 focus:outline-none"></textarea>
      </div>

      <!-- Submit -->
      <button type="button" onclick="sendToWhatsApp()"
              class="w-full bg-yellow-400 hover:bg-yellow-500 text-green-900 font-semibold py-3 rounded-md transition transform hover:scale-105 shadow-lg flex items-center justify-center gap-2"> Kirim</button>

    </form>
  </div>
</section>

<script>
  function sendToWhatsApp() {
    let nama = document.getElementById("nama").value;
    let alamat = document.getElementById("alamat").value;
    let telepon = document.getElementById("telepon").value;
    let pelayanan = document.getElementById("pelayanan").value;
    let date = document.getElementById("date").value;
    let message = document.getElementById("message").value;

    // Validasi hanya field wajib (pesan tidak wajib)
    if (!nama || !alamat || !telepon || !pelayanan || !date) {
      alert("Mohon isi semua field yang wajib sebelum mengirim.");
      return;
    }

    // Buat isi pesan WA
    let text = 
  "Halo, saya ingin mendaftar.\n" +
  "Nama: " + nama + "\n" +
  "Alamat: " + alamat + "\n" +
  "Telepon: " + telepon + "\n" +
  "Pelayanan: " + pelayanan + "\n" +
  "Tanggal: " + date;


    // Tambahkan pesan hanya jika ada
    if (message) {
      text += `Pesan: ${message}`;
    }

    let phone = "6282130471300"; 
    let url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
    window.open(url, "_blank");
  }
</script>


    </form>
  </div>
</section>



<section class="partner-section">
  <div class="section-heading">
  <h4 class="subtitle">KLINIK UTAMA DIAGNOSA</h4>
  <h2 class="title-main">
    <span class="line1">Rekanan Perusahaan</span>
    <span class="line2"> Check Up</span>
  </h2>
</div>
  <div class="partner-grid">
    <img src="pertamina ep.png" alt="Pertamina EP">
    <img src="pertamina ru vi.png" alt="Pertamina RU VI">
    <img src="logo jkb.png" alt="JKB">
    <img src="logo kbj.png" alt="KBJ">
    <img src="logo ksi.png" alt="KSI">
    <img src="logo mis.png" alt="MIS">
    <img src="logo rs hasna medika.png" alt="RS Hasna Medika">
    <img src="logo rs patrol.png" alt="RS Patrol">
    <img src="logo rsud imyu.png" alt="RSUD IMYU">
    <img src="logo yayasan darul maarif .png" alt="Yayasan Darul Maarif">
    <img src="MeindoElangIndah.png" alt="Meindo Elang Indah">
    <img src="logo_tri.png" alt="Tri">
    <img src="mulia.png" alt="Mulia">
    <img src="medika.png" alt="Medika">
    <img src="PTAgrinas.png" alt="PT Agrinas">
    <img src="logo M.jpg" alt="PT sinar adi putratama">
    <img src="logo m2.png" alt="PT Agrinas">
    <img src="logo m3.png" alt="PT Agrinas">
    <img src="logo_m4.png" alt="PT Agrinas">
    <img src="logo_m5.png" alt="PT Agrinas">

  </div>

  <h2 class="title-footer">Dan Beberapa Perusahaan Lainnya-</h2>
</section>

<style>
.partner-section {
  background: #ffffff;  /* kasih abu tipis biar section beda */
  width: 100%;
  padding: 60px 20px;   /* padding lebih lega */
  box-sizing: border-box;
  text-align: center;
}

/* Subtitle */
.subtitle {
  font-family: 'Poppins', sans-serif;
  font-size: 0.95rem;
  font-weight: 500;
  color: #0077b6;
  letter-spacing: 6px;   /* jarak antar huruf */
  margin-bottom: 18px;   /* jarak ke judul */
  text-transform: uppercase;
}

/* Judul Utama (2 baris biru + hijau) */
.title-main {
  font-family: 'Poppins', sans-serif;
  font-weight: 1000;
  line-height: 1.2;
  margin-bottom: 50px;
  position: relative;
  display: inline-block;
}

/* Garis dekoratif */
.title-main::after {
  content: "";
  display: block;
  width: 120px;  /* panjang garis */
  height: 4px;   /* tebal garis */
  background: linear-gradient(90deg, #0077b6, #00a86b); /* gradient biru-hijau */
  border-radius: 2px;
  margin: 14px auto 0;
}

.title-main .line1 {
  display: block;
  font-size: 2.8rem;
  color: #0077b6; /* Biru */
}

.title-main .line2 {
  display: block;
  font-size: 2.4rem;
  color: #00a86b; /* Hijau */
}

/* Subjudul (opsional) */
.title-sub {
  font-family: 'Poppins', sans-serif;
  font-size: 1.6rem;
  font-weight: 500;
  color: #333;
  margin-bottom: 30px;
}

/* Judul Penutup */
.title-footer {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 600;
  color: #444;
  margin-top: 50px;
}

/* Grid Logo */
.partner-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr); /* Desktop: 5 kolom */
  gap: 0; /* rapet banget */
  align-items: center;
  justify-items: center;
  margin-top: 10px;
}

.partner-grid img {
  max-height: 100px;  /* gedein logo */
  width: auto;
  object-fit: contain;
  transition: transform 0.3s ease, filter 0.3s ease;
}

.partner-grid img:hover {
  transform: scale(1.15);
  filter: brightness(1.1);
  box-shadow: 0 6px 16px rgba(0,0,0,0.12);
  border-radius: 10px;
}

/* Tablet */
@media (max-width: 1024px) {
  .partner-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }
}

/* HP */
@media (max-width: 768px) {
  .title-main .line1 {
    font-size: 2.2rem;
  }
  .title-main .line2 {
    font-size: 1.9rem;
  }
  .partner-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
}

/* HP kecil banget */
@media (max-width: 480px) {
  .title-main .line1 {
    font-size: 1.8rem;
  }
  .title-main .line2 {
    font-size: 1.5rem;
  }
  .partner-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
}
</style>

<!-- Tambahkan FontAwesome untuk ikon bintang -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>




  <!-- Contact Section -->
  <section class="bg-white py-20">
   <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12">
    <div class="animate-fadeInLeft">
     <h2 class="text-3xl font-bold text-green-900 mb-6">
      Hubungi Kami
     </h2>
     <p class="text-green-900 mb-6">
      Punya pertanyaan atau butuh bantuan? Hubungi kami dan kami akan dengan senang hati membantu Anda.
     </p>
     <ul class="space-y-4 text-green-900">
      <li class="flex items-center space-x-4">
       <i class="fas fa-map-marker-alt text-green-800 text-xl"></i>
       <span>Jl. Raya Bar. Karangampel, Karangampel Kidul, Kec. Karangampel, Kabupaten Indramayu, Jawa Barat 45283</span>
      </li>
      <li class="flex items-center space-x-4">
  <i class="fab fa-whatsapp text-green-800 text-xl"></i>
  <a href="https://wa.me/6282130471300" target="_blank" class="hover:underline">
    +62 821-3047-1300
  </a>
</li>
      <li class="flex items-center space-x-4">
  <i class="fab fa-instagram text-green-800 text-xl"></i>
  <a href="https://instagram.com/klinikutamadiagnosa/" target="_blank" class="hover:underline">
    Instagram
  </a>
</li>

</li>

      <div class="bg-green-100 p-4 rounded-lg text-green-900">
  <p><strong>Jam Operasional:</strong></p>
  Senin  : 07.00 – 20.00<br>
  Selasa : 07.00 – 20.00<br>
  Rabu   : 07.00 – 20.00<br>
  Kamis  : 07.00 – 20.00<br>
  Jumat  : 07.00 – 20.00<br>
  Sabtu  : 07.00 – 20.00<br>
  Minggu & Tanggal Merah : Libur
</div>

        </span> 
      </li>
     </ul>
    </div>
    <div class="animate-fadeInRight">
      <!-- Ganti img jadi Google Maps -->
      <iframe 
src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.4389023527674!2d108.44622500000001!3d-6.465950599999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6eea6b4f1176cb%3A0xc765ee3c71e5b67e!2sDiagnosa%20Laboratorium%20Klinik%20Karangampel!5e0!3m2!1sid!2sid!4v1757510084647!5m2!1sid!2sid"       
 width="600" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        class="rounded-lg shadow-lg w-full h-[400px]">
      </iframe>
      <a href="https://maps.app.goo.gl/bziTSQyAwem8QfLg8?g_st=ipc" target="_blank" 
   class="mt-4 inline-block bg-white text-green-900 px-4 py-2 rounded-lg shadow">
   Buka di Google Maps
</a>

    </div>
   </div>
  </section>

  <!-- Footer -->
<footer class="bg-green-800 text-white py-10">
  <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 px-6">

    <!-- Logo + Deskripsi -->
    <div class="flex flex-col items-start space-y-4">
      <img src="icon tanpa bag.png" 
           alt="Logo Klinik" 
           class="w-32 md:w-40 lg:w-44 h-auto object-contain">
      <p class="text-sm text-gray-200 leading-relaxed">
        Klinik Utama Diagnosa Pilihan Tepat Kesehatan Anda.
      </p>
    </div>

    <!-- Quick Links -->
    <div>
      <h2 class="text-xl font-bold mb-4">Quick Links</h2>
      <ul class="space-y-2">
        <li><a href="index.php" class="hover:text-yellow-400 transition">Home</a></li>
        <li><a href="Layanankami.php" class="hover:text-yellow-400 transition">Tentang Kami</a></li>
        <li><a href="radiologi.php" class="hover:text-yellow-400 transition">Layanan Kami</a></li>
        <li><a href="promo.html" class="hover:text-yellow-400 transition">Promo</a></li>
        <li><a href="review.php" class="hover:text-yellow-400 transition">Review</a></li>
      </ul>
    </div>

    <!-- Kontak -->
    <div>
      <h2 class="text-xl font-bold mb-4">Kontak</h2>
      <ul class="space-y-2 text-sm">
        <li><i class="fas fa-map-marker-alt mr-2"></i>Jl. Raya Bar. Karangampel, Karangampel Kidul, Kec. Karangampel, Kabupaten Indramayu, Jawa Barat 45283</li>
        <li><i class="fas fa-phone mr-2"></i>+62 821-3047-1300</li>
        <li><i class="fas fa-envelope mr-2"></i>diagnosa_care@yahoo.com</li>
      </ul>
    </div>

    <!-- Sosial Media -->
    <div>
      <h2 class="text-xl font-bold mb-4">Follow Us</h2>
      <div class="flex space-x-4">
        <a href="https://instagram.com/klinikutamadiagnosa/" target="_blank" class="hover:text-yellow-400 transition">
          <i class="fab fa-instagram text-2xl"></i>
        </a>
        <a href="https://wa.me/6282130471300" target="_blank" class="hover:text-yellow-400 transition">
          <i class="fab fa-whatsapp text-2xl"></i>
        </a>
      </div>
    </div>


  </div>

  <!-- Copyright -->
  <div class="text-center text-sm mt-10 border-t border-green-700 pt-4">
    © 2025 Klinik Utama Diagnosa | All Rights Reserved
  </div>
</footer>

   </div>
  </footer>
  <script>
    // Mobile menu toggle
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    // Mobile services dropdown toggle
    const mobileServicesBtn = document.getElementById('mobile-services-btn');
    const mobileServicesMenu = document.getElementById('mobile-services-menu');
    mobileServicesBtn.addEventListener('click', () => {
      const expanded = mobileServicesBtn.getAttribute('aria-expanded') === 'true';
      mobileServicesBtn.setAttribute('aria-expanded', !expanded);
      mobileServicesMenu.classList.toggle('hidden');
    });

    // Desktop services dropdown toggle with animation
    const servicesBtn = document.getElementById('services-btn');
    const servicesMenu = servicesBtn.nextElementSibling;

    function openDropdown() {
      servicesMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
      servicesMenu.classList.add('opacity-100', 'visible', 'scale-100');
      servicesBtn.setAttribute('aria-expanded', 'true');
    }
    function closeDropdown() {
      servicesMenu.classList.add('opacity-0', 'invisible', 'scale-95');
      servicesMenu.classList.remove('opacity-100', 'visible', 'scale-100');
      servicesBtn.setAttribute('aria-expanded', 'false');
    }

    servicesBtn.addEventListener('click', (e) => {
      e.preventDefault();
      if (servicesBtn.getAttribute('aria-expanded') === 'true') {
        closeDropdown();
      } else {
        openDropdown();
      }
    });

    // Close desktop dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!servicesBtn.contains(e.target) && !servicesMenu.contains(e.target)) {
        closeDropdown();
      }
    });

    // Close mobile menu and dropdown on window resize if desktop
    window.addEventListener('resize', () => {
      if(window.innerWidth >= 768){
        mobileMenu.classList.add('hidden');
        mobileServicesMenu.classList.add('hidden');
        mobileServicesBtn.setAttribute('aria-expanded', 'false');
        closeDropdown();
      }
    });

    // Hero image slideshow
    const heroImages = [
      {
        src: "bagian depan 2.jpg",
        alt: "A friendly doctor consulting with a patient in a modern clinic room with medical equipment"
      },
      {
        src: "bagian depan.jpg",
        alt: "Doctor using modern technology and digital tablet in a futuristic medical environment"
      },
      {
        src: "bagian depan 3.jpg",
        alt: "A friendly doctor consulting with a patient in a modern clinic room with medical equipment"
      }
    ];

    let currentHeroIndex = 0;
    const heroImageElement = document.getElementById('hero-image');

    function changeHeroImage() {
      currentHeroIndex = (currentHeroIndex + 1) % heroImages.length;
      // Fade out
      heroImageElement.style.opacity = 0;
      setTimeout(() => {
        heroImageElement.src = heroImages[currentHeroIndex].src;
        heroImageElement.alt = heroImages[currentHeroIndex].alt;
        // Fade in
        heroImageElement.style.opacity = 1;
      }, 500);
    }

    setInterval(changeHeroImage, 5000);
  </script>
 </body>
</html>