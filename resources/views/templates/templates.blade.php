<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite('resources/css/app.css')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @yield('css-external')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-glow': 'pulse-glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slide-up 0.5s ease-out forwards',
                        'slide-in': 'slide-in 0.3s ease-out forwards',
                        'fade-in': 'fade-in 0.3s ease-out forwards'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            }
                        },
                        'pulse-glow': {
                            '0%': {
                                boxShadow: '0 0 20px rgba(99, 102, 241, 0.3)'
                            },
                            '100%': {
                                boxShadow: '0 0 40px rgba(99, 102, 241, 0.6)'
                            }
                        },
                        'slide-up': {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(30px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0px)'
                            }
                        },
                        'slide-in': {
                            '0%': {
                                transform: 'translateX(-100%)'
                            },
                            '100%': {
                                transform: 'translateX(0)'
                            }
                        },
                        'fade-in': {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            }
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white min-h-screen overflow-x-hidden">

    <!-- Sidebar Toggle Button (Mobile) -->
    <button id="sidebarToggle" class="lg:hidden fixed top-4 left-4 z-50 p-3 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="lg:hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 opacity-0 pointer-events-none transition-all duration-300"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-black/20 backdrop-blur-xl border-r border-white/10 z-40 transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out overflow-y-auto">
        <div class="flex flex-col h-full">
            <!-- Logo Section -->
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                            BookLend
                        </h1>
                        <p class="text-xs text-gray-400">Digital Library</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-3 space-y-1">
                <div class="mb-4">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2 px-3">Menu Utama</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="/" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-house text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="/library" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-book text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Koleksi Buku</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-grid text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Kategori</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-person text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Penulis</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mb-4">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2 px-3">Layanan</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-bookmark text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Peminjaman</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-clock-history text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Riwayat</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-star text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Favorit</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2 px-3">Bantuan</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-info-circle text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Tentang</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="no-underline flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                                <i class="bi bi-telephone text-sm group-hover:scale-110 transition-transform duration-200"></i>
                                <span class="text-sm">Kontak</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- User Section / Auth Buttons -->
            <div class="p-3 border-t border-white/10">
                <div id="authButtons" class="space-y-2">
                    <a href="/page/login" id="loginUrl" class="no-underline block w-full px-3 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 text-white text-center text-sm font-medium">
                        <i class="bi bi-box-arrow-in-right mr-1"></i>
                        Login
                    </a>
                    <a href="/page/register" id="registerUrl" class="no-underline block w-full px-3 py-2 border border-white/20 rounded-lg hover:bg-white/10 transition-all duration-200 text-gray-300 hover:text-white text-center text-sm font-medium">
                        <i class="bi bi-person-plus mr-1"></i>
                        Register
                    </a>
                </div>
                <div id="userSection" class="hidden">
                    <div class="flex items-center space-x-2 mb-3 p-2 bg-white/5 rounded-lg">
                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                            <i class="bi bi-person-fill text-white text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">User Name</p>
                            <p class="text-xs text-gray-400">Member</p>
                        </div>
                    </div>
                    <button id="logoutBtn" class="w-full px-3 py-2 bg-red-600/20 border border-red-500/30 rounded-lg hover:bg-red-600/30 transition-all duration-200 text-red-400 hover:text-red-300 text-sm font-medium">
                        <i class="bi bi-box-arrow-right mr-1"></i>
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="lg:ml-64 min-h-screen">
        @yield('dynamic-content')
        
        <!-- Sample Content (replace with your actual content) -->
    </main>

    <!-- Footer -->
    <footer class="lg:ml-64 py-16 px-6 border-t border-white/10">
        <div class="container mx-auto">
            <div class="text-center mb-8">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center animate-pulse-glow">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                        BookLend
                    </h2>
                </div>
                <p class="text-gray-300 max-w-md mx-auto">
                    Platform digital terdepan untuk peminjaman buku dengan pengalaman yang tak terlupakan
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-white">Platform</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Beranda</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Koleksi Buku</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Kategori</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Penulis</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 text-white">Layanan</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Peminjaman</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Perpanjangan</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Reservasi</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Rekomendasi</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 text-white">Dukungan</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">FAQ</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Panduan</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Kontak</a></li>
                        <li><a href="#" class="no-underline hover:text-purple-400 transition-colors duration-300">Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 text-white">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-purple-600 transition-all duration-300 transform hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-purple-600 transition-all duration-300 transform hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-purple-600 transition-all duration-300 transform hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.097.118.112.223.083.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.748-1.378 0 0-.599 2.282-.744 2.840-.282 1.084-1.064 2.456-1.549 3.235C9.584 23.815 10.77 24.001 12.017 24.001c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 text-center">
                <p class="text-gray-400">
                    © 2025 BookLend. Semua hak cipta dilindungi. Dibuat dengan ❤️ untuk para pencinta buku.
                </p>
            </div>
        </div>
    </footer>

    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-pink-600/5 rounded-full blur-3xl animate-float" style="animation-delay: 4s"></div>
    </div>

    <script>
        // Sidebar functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('opacity-0', 'pointer-events-none');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('opacity-0', 'pointer-events-none');
        }

        sidebarToggle.addEventListener('click', () => {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });

        sidebarOverlay.addEventListener('click', closeSidebar);

        // Close sidebar when clicking a link on mobile
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0px)';
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.group').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(card);
        });

        // Auth functionality
        $(document).ready(function() {
            let token = localStorage.getItem('access_token');

            if(token){
                $('#authButtons').hide();
                $('#userSection').removeClass('hidden');
            } else {
                $('#authButtons').show();
                $('#userSection').addClass('hidden');
            }
        });

        $('#logoutBtn').on('click', function(){
            $.ajax({
                url : "/api/auth/logout",
                type : "POST",
                headers : {
                    "Authorization" : "Bearer " + localStorage.getItem("access_token")
                },
                success : function(response) {
                    console.log(response.message);
                    console.log("log out berhasil")
                    localStorage.removeItem("access_token");
                    window.location.href = "/"
                    
                },
                error : function(xhr){
                    console.log("log out gagal " + xhr.responseJSON);
                }
            })
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    </script>
</body>
</html>