@extends('templates.templates', ['title' => 'Library'])
@section('css-external')
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
@endsection
@section('dynamic-content')
    <!-- Page content-->
    <div class="container mt-4">
        <div class="row">
            <!-- Blog entries-->
            <div class="col-lg-8">
                <!-- Featured blog post-->
                {{-- <div class="card mb-4">
                        <a href="#!"><img class="card-img-top" src="https://dummyimage.com/850x350/dee2e6/6c757d.jpg" alt="..." /></a>
                        <div class="card-body">
                            <div class="small text-muted">January 1, 2023</div>
                            <h2 class="card-title">Featured Post Title</h2>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reiciendis aliquid atque, nulla? Quos cum ex quis soluta, a laboriosam. Dicta expedita corporis animi vero voluptate voluptatibus possimus, veniam magni quis!</p>
                            <a class="btn btn-primary" href="#!">Read more →</a>
                        </div>
                    </div> --}}
                <!-- Nested row for non-featured blog posts-->
                <div class="row">
                    <div id="loading" class="flex justify-center items-center h-screen">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-purple-500 border-solid"></div>
                    </div>
                    <div class="row" id="book-cards">
                        <!-- Blog post-->
                    </div>
                </div>

            </div>
            <!-- Side widgets-->
            <div class="col-lg-4">
                <!-- Search widget-->
                <div class="card mb-4">
                    <div class="card-header">Pinjam Buku</div>
                    <div class="card-body">
                        <div class="input-group">
                            <button type="button" class="btn btn-primary btn-lg shadow-lg mx-2 mb-3" data-bs-toggle="modal"
                                data-bs-target="#loanModal">
                                <i class="bi bi-plus-circle me-2"></i>
                                Pinjam Buku Baru
                            </button>
                        </div>
                    </div>
                </div>
            {{-- <div class="col-mb-4">
                <!-- Search widget-->
                <div class="card mb-4">
                    <div class="card-header">kembalikan buku</div>
                    <div class="card-body">
                        <div class="input-group">
                        </div>
                    </div>
                </div> --}}
                <!-- Categories widget-->
                {{-- <div class="card mb-4">
                        <div class="card-header">Categories</div>
                        <div class="card-body">
                           <button type="button" class="btn btn-success ">Pinjam buku</button>
                            </div>
                        </div>
                    </div> --}}
                <!-- Side widget-->
                <div class="card mb-4" id="loanCard">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-book-open me-2"></i>
                        Peminjaman Aktif Saya
                    </div>
                    <div class="card-body p-2" id="loanList">
                        <div id="no-loan" class="text-center">
                            <p>nothing loan</p>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list me-1"></i>
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- modal --}}
        <div class="modal fade" id="loanModal" tabindex="-1" aria-labelledby="loanModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <!-- Modal Header -->
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title d-flex align-items-center" id="loanModalLabel">
                            <i class="bi bi-book me-3 fs-4"></i>
                            <div>
                                <div class="fw-bold">Peminjaman Buku</div>
                                <small class="opacity-75">Silakan lengkapi form di bawah ini</small>
                            </div>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-4">
                        <form id="loanForm">
                            <!-- Pilih Buku Section -->
                            <div class="mb-4">
                                <label for="book_ids"
                                    class="form-label fw-semibold text-gray-700 d-flex align-items-center">
                                    <i class="bi bi-collection me-2 text-primary"></i>
                                    Pilih Buku yang Akan Dipinjam
                                </label>
                                <select id="book_ids" class="form-select form-select-lg border-2" multiple size="6"
                                    style="border-color: #e2e8f0; border-radius: 12px;">
                                   
                                </select>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <strong>Tips:</strong> Tahan tombol <kbd>Ctrl</kbd> (atau <kbd>Cmd</kbd> di Mac) sambil
                                    klik untuk memilih multiple buku
                                </div>
                            </div>

                            <!-- Tanggal Pinjam Section -->
                            <div class="mb-4">
                                <label for="loan_date"
                                    class="form-label fw-semibold text-gray-700 d-flex align-items-center">
                                    <i class="bi bi-calendar-event me-2 text-primary"></i>
                                    Tanggal Mulai Peminjaman
                                </label>
                                <input type="date" id="loan_date" class="form-control form-control-lg border-2"
                                    style="border-color: #e2e8f0; border-radius: 12px;" required>
                                <div class="form-text">
                                    <i class="bi bi-clock me-1"></i>
                                    Masa peminjaman maksimal 14 hari dari tanggal ini
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0 bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </button>
                        <button type="submit" form="loanForm" class="btn btn-primary btn-lg shadow">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Peminjaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('js/library.js') }}"></script>
    @endsection
