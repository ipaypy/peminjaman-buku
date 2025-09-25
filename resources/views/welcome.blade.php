@extends('templates.templates', ['title' => 'landing page'])
@section('dynamic-content')
    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-6">
        <div class="container mx-auto text-center">
            <div class="max-w-4xl mx-auto">
                <h2
                    class="text-5xl md:text-7xl font-bold mb-8 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent animate-slide-up">
                    Pinjam Buku Jadi Lebih Mudah
                </h2>
                <p class="text-xl md:text-2xl text-gray-300 mb-12 leading-relaxed animate-slide-up">
                    Platform digital untuk meminjam ribuan buku favorit dengan mudah, cepat, dan modern.
                    Temukan dunia pengetahuan tanpa batas.
                </p>
                <div class="flex flex-col md:flex-row gap-6 justify-center items-center animate-slide-up">
                    <button
                        class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl text-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-pulse-glow">
                        Jelajahi Koleksi
                    </button>
                    <button
                        class="px-8 py-4 border-2 border-purple-500 rounded-xl text-lg font-semibold hover:bg-purple-500/20 transition-all duration-300 transform hover:scale-105">
                        Pelajari Lebih Lanjut
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Books Collection -->
    <section id="books" class="py-20 px-6">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <h3
                    class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                    Koleksi Buku Terbaru
                </h3>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    Ribuan buku dari berbagai kategori menanti untuk dipinjam. Temukan buku favoritmu sekarang!
                </p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-md mx-auto mb-12">
                <div class="relative">
                    <input type="text" placeholder="Cari buku, penulis, atau kategori..."
                        class="w-full px-6 py-4 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/50 transition-all duration-300">
                    <button
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-gray-400 hover:text-white transition-colors duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Category Filter -->
            <div class="flex flex-wrap justify-center gap-4 mb-16">
                <button
                    class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg font-medium transform hover:scale-105 transition-all duration-300">Semua</button>
                <button
                    class="px-6 py-3 bg-white/10 backdrop-blur-sm rounded-lg font-medium hover:bg-white/20 transform hover:scale-105 transition-all duration-300">Fiksi</button>
                <button
                    class="px-6 py-3 bg-white/10 backdrop-blur-sm rounded-lg font-medium hover:bg-white/20 transform hover:scale-105 transition-all duration-300">Non-Fiksi</button>
                <button
                    class="px-6 py-3 bg-white/10 backdrop-blur-sm rounded-lg font-medium hover:bg-white/20 transform hover:scale-105 transition-all duration-300">Teknologi</button>
                <button
                    class="px-6 py-3 bg-white/10 backdrop-blur-sm rounded-lg font-medium hover:bg-white/20 transform hover:scale-105 transition-all duration-300">Bisnis</button>
            </div>

            {{-- loading  --}}

            <div id="loading" class="flex justify-center items-center py-10">
                <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-purple-500 border-solid"></div>
            </div>

            <!-- Book Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="book-list">

            </div>

            <!-- Load More Button -->
            <div class="text-center mt-16">
                <button
                    class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl text-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-pulse-glow">
                    Muat Lebih Banyak
                </button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-6">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <h3
                    class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                    Kenapa Memilih BookLend?
                </h3>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    Platform yang dirancang khusus untuk memberikan pengalaman peminjaman buku terbaik
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="group bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 p-8 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-500 transform hover:scale-105">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-pulse-glow">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-white">Mudah Digunakan</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Interface yang intuitif dan user-friendly memudahkan siapa saja untuk mencari dan meminjam buku
                        favorit
                    </p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="group bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 p-8 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-500 transform hover:scale-105">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-pulse-glow">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-white">Koleksi Lengkap</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Ribuan buku dari berbagai kategori dan genre tersedia untuk memenuhi kebutuhan bacaan Anda
                    </p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="group bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 p-8 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-500 transform hover:scale-105">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-teal-600 to-cyan-600 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-pulse-glow">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-white">Proses Cepat</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Sistem peminjaman yang efisien dan otomatis memungkinkan Anda mendapatkan buku dalam hitungan detik
                    </p>
                </div>
            </div>
        </div>
    </section>
     <div class="p-8">
            <div class="max-w-6xl mx-auto">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent mb-4">
                        Selamat Datang di BookLend
                    </h1>
                    <p class="text-gray-300 text-lg">
                        Platform digital terdepan untuk peminjaman buku dengan pengalaman yang tak terlupakan
                    </p>
                </div>

                <!-- Sample Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="group bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105">
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="bi bi-book text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Koleksi Lengkap</h3>
                        <p class="text-gray-300">Ribuan buku dari berbagai genre dan kategori tersedia untuk Anda.</p>
                    </div>
                    
                    <div class="group bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="bi bi-clock text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Akses 24/7</h3>
                        <p class="text-gray-300">Pinjam dan baca buku kapan saja, di mana saja tanpa batasan waktu.</p>
                    </div>
                    
                    <div class="group bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105">
                        <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-red-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="bi bi-star text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Rekomendasi Personal</h3>
                        <p class="text-gray-300">Dapatkan rekomendasi buku yang sesuai dengan minat dan preferensi Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    <script>
        $(document).ready(function() {
            $('#loading').show();
            $('#book-list').hide();

            $.ajax({
                url: "/api/books",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    console.log(response)
                    // code
                    let html = "";
                    response.data.forEach(function(book) {
                        html += ` <div class="group bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 overflow-hidden hover:bg-white/10 hover:border-purple-500/50 transition-all duration-500 transform hover:scale-105 hover:shadow-2xl animate-float" style="animation-delay: 3s">
                    <div class="relative">
                        <div class="w-full h-64 bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center">
                            <img src="${book.cover}" alt="${book.judul}" class="w-full h-full object-cover">    
                        </div>
                        <div class="absolute top-4 right-4 px-3 py-1 bg-purple-600/80 backdrop-blur-sm rounded-full text-sm font-medium">
                            ${book.status}
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold mb-2 text-white group-hover:text-purple-300 transition-colors duration-300">
                            ${book.judul}
                        </h4>
                        <p class="text-gray-400 mb-2 font-medium">${book.penulis}</p>
                        <p class="text-gray-500 text-sm mb-2">${book.penerbit}</p>
                        <p class="text-purple-400 text-sm mb-3 font-medium">${book.category}</p>
                        <p class="text-gray-500 text-xs mb-4">Dipinjam: 1 Januari 2025</p>
                        <button class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform group-hover:scale-105">
                            Pinjam Sekarang
                        </button>
                    </div>
                </div>`
                    });
                    $('#loading').hide()
                    $('#book-list').html(html).fadeIn();
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    $('#loading').hide();
                    $('#book-list').html("<p class='text-red-500'> gagal memuat data.</p>")
                }
            });
        })
    </script>
@endsection
