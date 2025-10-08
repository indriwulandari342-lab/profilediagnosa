<?php
// koneksi database
$koneksi = new mysqli("localhost", "root", "", "diagnosa");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// proses simpan review jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $koneksi->real_escape_string($_POST['nama']);
    $pesan  = $koneksi->real_escape_string($_POST['pesan']);
    $rating = (int) $_POST['rating'];

    $sql = "INSERT INTO reviews (nama, pesan, rating, created_at) 
            VALUES ('$nama', '$pesan', '$rating', NOW())";
    $koneksi->query($sql);
}

// ambil semua review dari DB
$result = $koneksi->query("SELECT * FROM reviews ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Klinik Utama Diagnosa - Review</title>
  <link rel="icon" type="image/png" href="logo atas.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body class="bg-white-100 text-gray-900 font-[Nunito]">
  <!-- Tombol WhatsApp -->
  <a href="https://wa.me/6282130471300?text=Halo saya ingin mendaftar" 
     target="_blank"
     class="fixed bottom-4 right-4 bg-green-600 text-white p-4 rounded-full shadow-lg hover:bg-green-700 transition transform hover:scale-110 z-50">
    <i class="fab fa-whatsapp text-3xl"></i>
  </a>

  <!-- Navbar -->
  <header class="shadow-md sticky top-0 bg-green-200 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-3">
      <a class="flex items-center space-x-3 flex-shrink-0" href="index.php">
        <img alt="Medicare logo" class="w-80 h-auto" src="navbar-removebg.png"/>
      </a>
      <nav>
        <ul class="hidden md:flex space-x-8 text-green-900 relative font-bold">
          <li><a class="hover:text-green-700 transition" href="index.php">Home</a></li>
          <li><a class="hover:text-green-700 transition" href="Layanankami.php">Tentang Kami</a></li>
          <li><a class="hover:text-green-700 transition" href="promo.html">Promo</a></li>
          <li class="relative">
            <button id="services-btn" 
              class="flex items-center space-x-1 hover:text-green-700 transition focus:outline-none font-bold">
              <span>Pelayanan</span>
              <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <ul id="services-menu" aria-label="submenu"
              class="absolute left-0 top-full mt-1 w-40 bg-green-200 border border-green-400 rounded-md shadow-lg 
                     opacity-0 invisible scale-95 transition-all duration-300 z-50 origin-top">
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html">Radiologi</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#ekg">Electrocardiography [EKG]</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#usg">Ultrasonography [USG]</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#audio">Audiometri</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#spiro">Spirometri</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#mcu">Medical Check Up [MCU]</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#lab">Laboratorium Patalogi Klinik</a></li>
              <li><a class="block px-3 py-2 hover:bg-green-300 text-green-900 font-bold text-sm" href="radiologi.html#treadmill">Treadmill</a></li>
            </ul>
          </li>
          <li><a href="review.php" class="text-green-700">Review</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <script>
    const btn = document.getElementById("services-btn");
    const menu = document.getElementById("services-menu");

    btn.addEventListener("click", () => {
      menu.classList.toggle("opacity-0");
      menu.classList.toggle("invisible");
      menu.classList.toggle("scale-95");
      menu.classList.toggle("opacity-100");
      menu.classList.toggle("visible");
      menu.classList.toggle("scale-100");
    });
  </script>

<!-- Section Hero -->
<section class="relative w-full overflow-hidden bg-gradient-to-b from-green-50 via-white to-green-50">

  <!-- Gambar atas dengan efek parallax -->
  <div class="relative w-full overflow-hidden">
    <div class="relative h-48 md:h-56 lg:h-64">
      <!-- Foto utama -->
      <img src="bagian depan_.jpg" alt="Klinik Utama Diagnosa" 
           class="parallax-main w-full h-full object-cover brightness-95 scale-105">

      <!-- Overlay lembut -->
      <div class="absolute inset-0 bg-gradient-to-b from-green-200/60 via-transparent to-green-200/60"></div>

      <!-- Foto Lab -->
      <div class="absolute top-0 right-0 h-full w-1/3 md:w-1/4 overflow-hidden rounded-l-2xl shadow-xl border-l-4 border-green-300">
        <img src="lab pk.jpg" alt="Icon Klinik"
             class="parallax-lab h-full w-full object-cover brightness-100">
        <div class="absolute inset-0 bg-gradient-to-b from-green-200/50 via-transparent to-green-200/50"></div>
      </div>
    </div>
  </div>

  <!-- Script Parallax -->
  <script>
    window.addEventListener("scroll", function() {
      const scrollY = window.scrollY;
      const main = document.querySelector(".parallax-main");
      const lab  = document.querySelector(".parallax-lab");
      main.style.transform = `translateY(${scrollY * 0.05}px) scale(${1 + scrollY * 0.0003})`;
      lab.style.transform  = `translateY(${scrollY * 0.08}px) scale(${1 + scrollY * 0.0004})`;
    });
  </script>

  <!-- Konten Judul -->
  <div class="max-w-7xl mx-auto px-6 md:px-10 py-14 text-center">
    <span class="uppercase text-lg md:text-xl font-semibold text-green-600 tracking-wider">
      Tentang Kami
    </span>
    <h1 class="text-3xl md:text-5xl font-extrabold text-green-800 mt-4 mb-6 leading-snug" 
        style="font-family: 'Poppins', sans-serif; text-shadow: 1px 1px 2px rgba(0,0,0,0.1);">
      Testimoni <span class="text-green-600">Dan Ulasan</span> Pasien
    </h1>
    <!-- Tombol -->
<!-- Wrapper tombol dengan area klik lebih luas -->
<div class="relative inline-block">
  <!-- Area klik transparan tambahan -->
  <div class="absolute inset-x-0 bottom-[-10px] h-6"></div>

  <!-- Tombol utama -->
 <style>
/* Animasi lembut agar tombol terlihat hidup */
@keyframes floatPulse {
  0%, 100% {
    transform: translateY(0) scale(1);
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.4);
  }
  50% {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.6);
  }
}
.animate-float-pulse {
  animation: floatPulse 2.5s ease-in-out infinite;
}
</style>

<button id="openReviewBtn" 
  class="relative z-10 mt-4 inline-flex items-center justify-center w-auto px-8 py-3 border-2 border-green-600 text-green-700 font-semibold rounded-xl shadow-md transition-all duration-300 ease-out transform hover:bg-green-600 hover:text-white hover:scale-110 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-green-300 active:scale-95 cursor-pointer select-none animate-float-pulse"
  style="font-family: 'Poppins', sans-serif; user-select: none;">
  Beri Ulasan Untuk Kami &gt;
</button>

</div>

</div>

<!-- Modal Review -->
<div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 pointer-events-none transition-opacity duration-500 ease-in-out">
  <div id="reviewContent" 
       class="bg-gradient-to-br from-green-800 to-green-500 p-6 rounded-2xl shadow-2xl w-11/12 md:w-1/2 transform scale-90 opacity-0 transition-all duration-500 ease-out relative">
       
    <button id="closeReviewBtn" class="absolute top-3 right-3 text-yellow hover:text-gray-200 font-bold text-lg">&times;</button>

   <h2 class="text-xl sm:text-2xl font-bold text-center text-white mb-2">Tulis Review Anda</h2>
  <div class="w-12 sm:w-16 h-1 bg-yellow-400 mx-auto mb-4 sm:mb-6 rounded"></div>
    <form method="POST" action="review.php" class="space-y-4">
      <div>
        <label class="block mb-1 font-medium text-white">Nama</label>
        <input type="text" name="nama" required 
          class="w-full border border-green-200 bg-white p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400 text-green-900">
      </div>
      <div>
        <label class="block mb-1 font-medium text-white">Pesan</label>
        <textarea name="pesan" rows="3" required 
          class="w-full border border-green-200 bg-white p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400 text-black-900"></textarea>
      </div>
      <div>
        <label class="block mb-1 font-medium text-white">Rating</label>
        <select name="rating" required 
          class="w-full border border-green-200 bg-white p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400 text-black-900">
          <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
          <option value="4">⭐⭐⭐⭐ - Puas</option>
          <option value="3">⭐⭐⭐ - Cukup</option>
          <option value="2">⭐⭐ - Kurang</option>
          <option value="1">⭐ - Buruk</option>
        </select>
      </div>
      <button type="submit" 
        class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-700 transition-all duration-300">
        Kirim Review
      </button>
    </form>
  </div>
</div>

<!-- Script Modal Smooth -->
<script>
  const openBtn = document.getElementById('openReviewBtn');
  const closeBtn = document.getElementById('closeReviewBtn');
  const modal = document.getElementById('reviewModal');
  const content = document.getElementById('reviewContent');

  function openModal() {
    modal.classList.remove('pointer-events-none', 'opacity-0');
    setTimeout(() => {
      content.classList.remove('scale-90', 'opacity-0');
      content.classList.add('scale-100', 'opacity-100');
    }, 50);
  }

  function closeModal() {
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-90', 'opacity-0');
    modal.classList.add('opacity-0');
    setTimeout(() => modal.classList.add('pointer-events-none'), 400);
  }

  openBtn.addEventListener('click', openModal);
  closeBtn.addEventListener('click', closeModal);
  window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
</script>

<!-- Gelombang Bawah Tipis & Elegan -->
<div class="relative w-full overflow-hidden leading-none -mt-20 md:-mt-24">
  <svg viewBox="0 0 1440 150" xmlns="http://www.w3.org/2000/svg" class="w-full h-20 md:h-28 block">
    <defs>
      <linearGradient id="softGreenWave" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%" style="stop-color:#16a34a; stop-opacity:1" />
        <stop offset="50%" style="stop-color:#22c55e; stop-opacity:0.9" />
        <stop offset="100%" style="stop-color:#a7f3d0; stop-opacity:0.9" />
      </linearGradient>
    </defs>
    <path fill="url(#softGreenWave)" 
      d="M0,100 C240,130 480,90 720,110 C960,130 1200,80 1440,110 L1440,150 L0,150 Z">
    </path>
  </svg>
</div>
</section>

 <!-- Konten Review -->
<section class="relative max-w-7xl mx-auto px-6 py-16 md:py-20 overflow-hidden">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center relative z-10">

    <!-- Bagian kiri -->
<div class="text-center md:text-left space-y-6 md:pl-8">
  <h2 class="text-2xl md:text-4xl font-black text-green-800 leading-tight tracking-tight" 
      style="font-family: 'Playfair Display', serif;">
    Kepercayaan,<br>
    <span class="font-extrabold text-green-600" style="font-family: 'Poppins', sans-serif;">
      Yang Kami Bangun Bersama
    </span>
  </h2>
     <p class="text-gray-700 text-sm md:text-base leading-relaxed tracking-wide text-justify" 
   style="font-family: 'Inter', sans-serif;">
  Setiap pasien adalah prioritas utama kami. Kami berdedikasi memberikan perawatan terbaik 
  dengan pendekatan yang personal dan profesional. Di sini, Anda dapat membaca kisah dan 
  pengalaman pasien yang telah merasakan komitmen kami dalam memberikan pelayanan yang penuh 
  perhatian dan berkualitas.
</p>

    </div>

    <!-- Bagian kanan -->
    <div class="flex justify-center md:justify-center mt-6 md:mt-0 relative">
      <img src="ilustrasi_review.png" alt="Ilustrasi Review" 
           class="w-72 md:w-96 drop-shadow-2xl transition-transform duration-700 hover:scale-105 hover:rotate-1">
    </div>
</div>

<!-- Font Import -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap');
</style>

<!-- Garis pemisah halus -->
<div class="w-28 h-1 bg-gradient-to-r from-green-400 via-green-500 to-green-700 mx-auto md:mx-0 mt-12 mb-6 rounded-full shadow-md"></div>
<?php
// ambil rata-rata rating dari database
$avgQuery = "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_review FROM reviews";
$avgResult = $koneksi->query($avgQuery);
$avgData = $avgResult->fetch_assoc();
$avgRating = round($avgData['avg_rating'], 1);
$totalReview = $avgData['total_review'];

// tentukan keterangan berdasarkan rating
if ($avgRating >= 4.5) {
  $ratingDesc = "Pelayanan Sangat Memuaskan";
} elseif ($avgRating >= 3.5) {
  $ratingDesc = "Pelayanan Baik";
} elseif ($avgRating >= 2.5) {
  $ratingDesc = "Perlu Peningkatan";
} elseif ($avgRating >= 1.5) {
  $ratingDesc = "Kurang Memuaskan";
} else {
  $ratingDesc = "Tidak Direkomendasikan";
}
?>

<!-- Rata-rata Rating -->
<div class="text-center mb-10 relative z-10">
  <h3 class="text-2xl font-bold text-green-800" style="font-family: 'Poppins', sans-serif;">
    Rating Klinik Kami
  </h3>
  
  <div class="flex justify-center items-center mt-3 space-x-2">
    <div class="flex items-center text-yellow-500 text-3xl">
      <?php 
        $filledStars = floor($avgRating);
        $halfStar = ($avgRating - $filledStars) >= 0.5 ? 1 : 0;
        echo str_repeat("⭐", $filledStars);
        if ($halfStar) echo "⭐";
      ?>
    </div>
    <span class="text-xl text-gray-700 font-semibold">
      <?php echo $avgRating; ?>/5
    </span>
  </div>

  <p class="text-green-700 font-medium mt-2">
    <?php echo $ratingDesc; ?>
  </p>
  
  <p class="text-gray-500 italic mt-1">
    Berdasarkan <?php echo $totalReview; ?> ulasan pasien
  </p>
</div>

<!-- Hasil Review -->
<div class="relative z-10">
  <div id="reviewGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php if ($result->num_rows > 0): ?>
      <?php $count = 0; ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <?php $count++; ?>
        <div class="review-card bg-white/80 backdrop-blur-sm border border-green-100 p-6 rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-2 hover:bg-green-50/60 transition-all duration-500 ease-out flex flex-col h-full justify-between relative overflow-hidden <?php echo ($count > 6) ? 'hidden' : ''; ?>">

          <!-- Aksen dekoratif -->
          <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-green-400 to-green-700 rounded-tl-2xl rounded-bl-2xl opacity-70"></div>

          <!-- Isi review -->
          <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
              <span class="font-semibold text-green-800 text-lg tracking-wide" style="font-family: 'Poppins', sans-serif;">
                <?php echo htmlspecialchars($row['nama']); ?>
              </span>
              <span class="text-yellow-500 text-sm drop-shadow-sm">
                <?php echo str_repeat("⭐", $row['rating']); ?>
              </span>
            </div>
            <p class="text-gray-700 leading-relaxed italic mb-3">
              “<?php echo htmlspecialchars($row['pesan']); ?>”
            </p>
          </div>

          <!-- Bagian bawah kartu -->
          <div class="flex items-center justify-between mt-3 relative z-10">
            <small class="text-gray-500 text-sm">
              <?php echo date("d M Y", strtotime($row['created_at'])); ?>
            </small>
            <span class="text-green-600 font-semibold text-xs uppercase tracking-wider animate-pulse-slow">Review</span>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-600 text-center col-span-full italic">
        Belum ada review. Jadilah yang pertama memberi ulasan!
      </p>
    <?php endif; ?>
  </div>

  <!-- Tombol Baca Selengkapnya -->
<?php if ($result->num_rows > 6): ?>
  <div class="flex justify-end mt-8 pr-4 md:pr-6 lg:pr-8">
    <button id="loadMoreBtn" 
      class="relative px-6 py-3 bg-gradient-to-r from-green-500 to-green-700 text-white font-semibold rounded-full shadow-md hover:shadow-lg hover:scale-105 transition-all duration-500 overflow-hidden group"
      style="font-family: 'Poppins', sans-serif;">
      <span class="relative z-10">Baca Selengkapnya</span>
      <div class="absolute inset-0 bg-green-800 translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out rounded-full"></div>
    </button>
  </div>
<?php endif; ?>
</div>
</section>


<!-- Animasi tambahan -->
<style>
  @keyframes pulse-slow {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.08); opacity: 0.85; }
  }
  .animate-pulse-slow {
    animation: pulse-slow 3.5s ease-in-out infinite;
  }

  @keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in {
    animation: fade-in 0.6s ease forwards;
  }
</style>

<!-- Script tampilkan lebih banyak -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".review-card");
    const btn = document.getElementById("loadMoreBtn");
    let visibleCount = 6;

    if (btn) {
      btn.addEventListener("click", function () {
        let nextCount = visibleCount + 3;
        for (let i = visibleCount; i < nextCount && i < cards.length; i++) {
          cards[i].classList.remove("hidden");
          cards[i].classList.add("animate-fade-in");
        }
        visibleCount = nextCount;

        if (visibleCount >= cards.length) {
          btn.style.opacity = "0";
          btn.style.transform = "translateY(10px)";
          setTimeout(() => btn.style.display = "none", 400);
        }
      });
    }
  });
</script>

<!-- Animasi tambahan -->
<style>
  @keyframes pulse-slow {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.08); opacity: 0.85; }
  }
  .animate-pulse-slow {
    animation: pulse-slow 3.5s ease-in-out infinite;
  }

  @keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in {
    animation: fade-in 0.6s ease forwards;
  }
</style>

<!-- Script tampilkan lebih banyak -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".review-card");
    const btn = document.getElementById("loadMoreBtn");
    let visibleCount = 6;

    if (btn) {
      btn.addEventListener("click", function () {
        let nextCount = visibleCount + 3;
        for (let i = visibleCount; i < nextCount && i < cards.length; i++) {
          cards[i].classList.remove("hidden");
          cards[i].classList.add("animate-fade-in");
        }
        visibleCount = nextCount;

        if (visibleCount >= cards.length) {
          btn.style.opacity = "0";
          btn.style.transform = "translateY(10px)";
          setTimeout(() => btn.style.display = "none", 400);
        }
      });
    }
  });
</script>


<!-- Animasi muncul halus -->
<style>
  @keyframes fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in {
    animation: fade-in 0.6s ease forwards;
  }
</style>
</div>

<section class="relative py-16 bg-gradient-to-br from-green-50 via-white to-green-100 overflow-hidden">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    .font-poppins { font-family: 'Poppins', sans-serif; }

    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeSlideUp { animation: fadeSlideUp 1s ease forwards; }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    .float-smooth { animation: float 4s ease-in-out infinite; }
  </style>

  <div class="container mx-auto px-6 md:px-12 lg:px-20 font-poppins relative z-10">
    <div class="bg-white/80 backdrop-blur-md rounded-[2.5rem] shadow-2xl px-8 md:px-16 py-14 flex flex-col md:flex-row items-center gap-10 transition-all duration-700 hover:shadow-green-200 hover:scale-[1.01]">
      
      <!-- Icon -->
      <div class="md:w-1/3 flex justify-center animate-fadeSlideUp float-smooth">
        <div class="relative bg-gradient-to-tr from-green-200 to-emerald-100 p-10 rounded-full shadow-inner">
          <div class="absolute inset-0 bg-white opacity-20 blur-2xl rounded-full"></div>
          <img src="icon2.png" alt="Pemeriksaan" class="relative w-40 h-40 md:w-52 md:h-52 object-contain drop-shadow-lg">
        </div>
      </div>

      <!-- Teks -->
      <div class="md:w-2/3 text-center md:text-left space-y-6 animate-fadeSlideUp">
        <h2 class="text-3xl md:text-4xl font-extrabold text-green-900 leading-tight">
          Yuk, Cek Kesehatanmu di <span class="text-green-700">Klinik Utama Diagnosa</span> 🌿
        </h2>
       <p class="text-gray-700 text-base md:text-lg leading-relaxed">
  Tubuh yang sehat bikin langkahmu lebih ringan.  
  Kini saatnya memastikan kondisi terbaikmu bersama kami.  
  Tim medis profesional kami siap membantu dengan pemeriksaan yang nyaman, akurat, dan terpercaya.
</p>

        <div class="pt-4">
          <a href="index.php#form-daftar" 
             class="inline-flex items-center gap-2 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800 hover:to-emerald-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition-all duration-300 hover:shadow-green-300 hover:scale-105">
            Daftar Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Latar belakang lembut -->
  <div class="absolute top-0 left-0 w-72 h-72 bg-green-200 rounded-full blur-3xl opacity-30 -z-10"></div>
  <div class="absolute bottom-0 right-0 w-96 h-96 bg-emerald-300 rounded-full blur-3xl opacity-25 -z-10"></div>
</section>


<!-- Animasi sederhana -->
<style>
html {
  scroll-behavior: smooth;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn { animation: fadeIn 0.8s ease forwards; }
.animate-fadeIn.delay-100 { animation-delay: 0.1s; }
.animate-fadeIn.delay-200 { animation-delay: 0.2s; }
.animate-fadeIn.delay-300 { animation-delay: 0.3s; }
</style>


   <!-- Contact Section -->
 <body class="flex flex-col min-h-screen">

  <main class="flex-1">
    <!-- Contact Section -->
    <section class="bg-white py-16 mt-16">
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
            <div class="bg-green-100 p-4 rounded-lg text-green-900 mt-4">
              <p><strong>Jam Operasional:</strong></p>
              Senin  : 07.00 – 20.00<br>
              Selasa : 07.00 – 20.00<br>
              Rabu   : 07.00 – 20.00<br>
              Kamis  : 07.00 – 20.00<br>
              Jumat  : 07.00 – 20.00<br>
              Sabtu  : 07.00 – 20.00<br>
              Minggu & Tanggal Merah : Libur
            </div>
          </ul>
        </div>
        <div class="animate-fadeInRight">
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
  </main>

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
        <li><a href="radiologi.html" class="hover:text-yellow-400 transition">Layanan Kami</a></li>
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

