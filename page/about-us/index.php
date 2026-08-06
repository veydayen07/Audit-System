<!DOCTYPE html>
<html class="light" lang="id">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Meet the Team - About Us</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface": "#f7f9fb",
            "on-surface": "#191c1e",
            "primary": "#00288e",
            "primary-container": "#1e40af",
            "secondary": "#505f76",
            "surface-container-low": "#ffffff",
            "surface-container-high": "#e6e8ea",
            "outline-variant": "#c4c5d5"
          }
        }
      }
    }
  </script>
</head>

<body class="bg-surface text-on-surface font-sans min-h-screen antialiased">

  <main class="max-w-6xl mx-auto px-4 py-12 md:py-20">
    <!-- Header -->
    <header class="text-center mb-12">
      <h1 class="text-3xl md:text-4xl font-bold text-on-surface mb-2">Meet Our Team</h1>
      <p class="text-secondary text-sm md:text-base">Mengenal lebih dekat para anggota tim dan biodata lengkapnya.
      </p>
    </header>

    <!-- Grid Kartu 8 Anggota Tim -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <!-- ANGGOTA 1 -->

      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/dayen.jpg"
            alt="Veydayen Fatzla Al Fiansyach" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Veydayen Fatzla Al Fiansyach</h3>
        <p class="text-sm font-semibold text-primary">Ketua Tim (Full Stack Developer)</p>
        <p class="text-secondary text-sm">202343501481</p>

        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://www.instagram.com/dayen_alf/" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="?page=about&nama=dayen"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
        </div>
      </div>
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/chandra.jpeg"
            alt="Chandra Wijaya purba" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Chandra Wijaya purba</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501330</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <!-- Instagram -->
          <a href="https://www.instagram.com/rayapurba_/" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <!-- Link ke File PHP Biodata -->
          <a href="?page=about&nama=chandra"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
          </a>
        </div>
      </div>




      <!-- ANGGOTA 3 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/akbar.jpeg"
            alt="Mochammad Akbar Ramadhani" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Mochammad Akbar Ramadhani</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501401</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/lauren_pybus" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="?page=about&nama=akbar"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
        </div>
      </div>

      <!-- ANGGOTA 4 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/wisdom.jpeg"
            alt="Jehosaphat Wisdom" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Jehosaphat Wisdom</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501516</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/raelene_thomas" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="?page=about&nama=wisdom"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
        </div>
      </div>

      <!-- ANGGOTA 5 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/theresa.jpeg"
            alt="Theresa Maria" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Theresa Maria</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501330</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/mitchell_f" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="?page=about&nama=theresa"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
        </div>
      </div>

      <!-- ANGGOTA 6 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="https://via.placeholder.com/150"
            alt="Arif Suheryanto" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Arif Suheryanto</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501330</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/jieun_segal" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="biodata6.php"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">
            Lihat Biodata
          </a>
        </div>
      </div>

      <!-- ANGGOTA 7 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="./assets/img/foto-kelompok/dewa.jpeg"
            alt="Muhammad Dewanto" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Muhammad Dewanto</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501370</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/darren_maher" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="?page=about&nama=dewa"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">Lihat
            Biodata</a>
        </div>
      </div>

      <!-- ANGGOTA 8 -->
      <div
        class="flex flex-col items-center text-center p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-sm hover:shadow-md transition-all">
        <div class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden bg-surface-container-high mb-4">
          <img class="w-full h-full object-cover" src="https://via.placeholder.com/150" alt="Danish Rafi" />
        </div>
        <h3 class="text-base font-bold text-on-surface ">Danish Rafi</h3>
        <p class="text-sm font-semibold text-primary">Anggota</p>
        <p class="text-secondary text-sm">202343501486</p>


        <div class="flex items-center gap-2 mt-auto w-full justify-center">
          <a href="https://instagram.com/sarah_jenkins" target="_blank"
            class="p-2 rounded-lg bg-surface-container-high text-on-surface hover:bg-primary hover:text-white transition-colors"
            title="Instagram">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path
                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </a>
          <a href="biodata8.php"
            class="px-3 py-2 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-container transition-colors">
            Lihat Biodata
          </a>
        </div>
      </div>

    </div>
  </main>

</body>

</html>