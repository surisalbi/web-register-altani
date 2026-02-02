<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <meta name="theme-color" content="#2E7D32" />
    <link rel="icon" href="{{ asset('img/logo.webp') }}">
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
    <title>Register - Al-Tani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ["Inter", "ui-sans-serif", "system-ui"],
            },
          },
        },
      };
    </script>
  </head>
  <body
    class="font-sans antialiased min-h-screen bg-gray-100 flex items-center justify-center p-4"
  >
    <div
      class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2"
    >
      <!-- LEFT : TITLE & OVERLAY -->
      <div class="relative md:flex items-center justify-center">
        <!-- Background Image -->
        <div
          class="absolute inset-0 bg-[url('{{ asset('img/bg.jpg') }}')] bg-cover bg-center"
        ></div>

        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-green-800/90 to-green-600/70"></div>

        <!-- Content -->
        <div class="relative text-center text-white px-10 py-10">
          <h1 class="text-3xl font-bold mb-2 leading-snug">
            Selamat Datang di Pendaftaran
          </h1>
          <p class="text-lg font-medium">
            Aplikasi Absen & LCS Pertanian (Al-Tani)
          </p>

          <div class="mt-8 text-sm opacity-90 leading-relaxed">
            Kelola absensi, laporan, dan aktivitas pertanian secara digital,
            terintegrasi, dan mudah digunakan.
          </div>
        </div>
      </div>
      <!-- RIGHT : FORM -->
      <div class="p-8 md:p-12">
        @if (session('alert'))
        <div class="w-full mb-6">
            <div class="flex items-start gap-4 p-4 border border-green-200 bg-green-50 rounded-lg">
                <!-- Icon -->
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z" />
                    </svg>
                </div>

                <!-- Content -->
                <div>
                    <h3 class="text-sm font-semibold text-green-800">
                        Pendaftaran berhasil!
                    </h3>
                    <p class="mt-1 text-sm text-green-700">
                        Terima kasih telah melakukan pendaftaran. Silakan periksa email Anda
                        untuk melihat detail informasi pembayaran dan langkah selanjutnya.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <h2 class="text-lg font-semibold text-gray-800 mb-2">
          Silakan isi dan lengkapi form
        </h2>
        <p class="text-gray-500 text-sm mb-8">
          Pastikan data yang Anda masukkan sudah benar.
        </p>

        <form action="{{ route('register.submit') }}" method="post" class="space-y-5">
            @csrf
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            @error('name')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="name"
              value="{{ old('name') }}"
              class="w-full rounded-lg border border-gray-300 @error('name') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
            @error('nip')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="nip"
              value="{{ old('nip') }}"
              class="w-full rounded-lg border border-gray-300 @error('name') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            @error('email')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="email"
              value="{{ old('email') }}"
              class="w-full rounded-lg border border-gray-300 @error('email') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No WhatsApp</label>
            @error('no_whatsapp')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="no_whatsapp"
              value="{{ old('no_whatsapp') }}"
              class="w-full rounded-lg border border-gray-300 @error('no_whatsapp') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Wilayah Binaan</label>
            @error('wilayah_binaan')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="wilayah_binaan"
              value="{{ old('wilayah_binaan') }}"
              class="w-full rounded-lg border border-gray-300 @error('wilayah_binaan') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
              @error('kecamatan')
                <span class="text-red-500 text-xs">{{ $message }}</span>
              @enderror
              <input
                type="text"
                name="kecamatan"
                value="{{ old('kecamatan') }}"
                class="w-full rounded-lg border border-gray-300 @error('kecamatan') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten</label>
              @error('kabupaten')
              <span class="text-red-500 text-xs">{{ $message }}</span>
              @enderror
              <input
                type="text"
                name="kabupaten"
                value="{{ old('kabupaten') }}"
                class="w-full rounded-lg border border-gray-300 @error('kabupaten') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
              />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
            @error('provinsi')
            <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
            <input
              type="text"
              name="provinsi"
              value="{{ old('provinsi') }}"
              class="w-full rounded-lg border border-gray-300 @error('provinsi') border-2 border-red-300 @enderror px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            />
          </div>

          <div class="mb-6">
            <!-- CAPTCHA IMAGE + RELOAD -->
            <div class="flex items-center gap-2 mb-3">
                <div class="rounded-lg overflow-hidden border border-gray-300 captcha">
                    <span>{!! captcha_img() !!}</span>
                </div>

                <button type="button" id="reload" class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition" title="Muat ulang captcha">
                    <i class="fas fa-sync-alt text-lg"></i>
                </button>
            </div>

            <!-- INPUT -->
            <input type="text" name="captcha" placeholder="Masukkan kode Captcha" class="w-full rounded-lg border px-4 py-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 transition @error('captcha') border-red-500 focus:ring-red-500 @else border-gray-300 @enderror">

            <!-- ERROR MESSAGE -->
            @error('captcha')
                <p class="mt-2 text-xs text-red-600">
                    Kode captcha tidak sesuai
                </p>
            @enderror
        </div>


          <div class="flex gap-4 pt-4">
            <button
              type="submit"
              id="btn-login"
              class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium transition"
            >
              Kirim
            </button>
          </div>
        </form>

        <p class="text-sm text-gray-500 mt-6 text-center">
          Mau upload bukti pembayaran?
          <a href="#" class="text-green-600 hover:underline font-medium"
            >Upload</a
          >
        </p>
        <img src="{{ asset('img/logo.webp') }}" class="w-20 mt-6 mx-auto" alt="">
      </div>
    </div>

    <script>
        document.getElementById('reload').addEventListener('click', function () {
            fetch('/reload-captcha')
                .then(res => res.json())
                .then(data => {
                    document.querySelector('.captcha span').innerHTML = data.captcha;
                });
        });

        document.getElementById('btn-login').addEventListener('click', function() {
            this.disabled = true;
            this.innerHTML = 'Sedang menyimpan data...';
            this.closest('form').submit();
        });
    </script>
  </body>
</html>
