<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Edit Hero Section - MotoGP™ Admin</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('222.admin.partials.sidebar')

            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached bg-navbar-light" data-bs-theme="light">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle bg-label-danger">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><h6 class="dropdown-header">{{ session('user_name') }}</h6></li>
                                    <li><hr class="dropdown-divider" /></li>
                                    <li>
                                        <form method="POST" action="{{ route('auth.logout') }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="dropdown-item" style="background: none; border: none; padding: 0.5rem 1rem; width: 100%; text-align: left; cursor: pointer;">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Logout</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold mb-4">Edit Hero Section</h4>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <form action="{{ route('admin.heros.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="mb-3">
                                                <label class="form-label">Judul</label>
                                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                                    placeholder="Contoh: The wait is over!" value="{{ old('title', $hero->title) }}">
                                                @error('title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Subtitle</label>
                                                <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" 
                                                    placeholder="Contoh: Nikmati pengalaman berbelanja tiket yang tak terlupakan" value="{{ old('subtitle', $hero->subtitle) }}">
                                                @error('subtitle')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Gambar (Hero Image)</label>
                                                <div class="input-group mb-2">
                                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                                        accept="image/jpeg,image/png,image/jpg,image/gif" id="imageInput">
                                                </div>
                                                <small class="text-muted">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal: 5MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                                                @error('image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror

                                                @if($hero->image)
                                                    <div class="mt-3">
                                                        <label class="form-label">Gambar Saat Ini:</label>
                                                        <img src="{{ asset('storage/' . $hero->image) }}" alt="Current Hero" style="max-width: 100%; max-height: 300px; border-radius: 4px; border: 1px solid #ddd; padding: 4px;">
                                                    </div>
                                                @endif

                                                <div id="imagePreview" class="mt-3" style="display: none;">
                                                    <label class="form-label">Preview Gambar Baru:</label>
                                                    <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 4px; border: 1px solid #ddd; padding: 4px;">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Urutan (Order)</label>
                                                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" 
                                                    min="0" value="{{ old('order', $hero->order) }}">
                                                @error('order')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="hidden" name="is_active" value="0">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $hero->is_active) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="isActive">
                                                        Aktifkan Hero Section ini
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12">
                                                    <a href="{{ route('admin.heros.index') }}" class="btn btn-outline-secondary">
                                                        Batal
                                                    </a>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bx bx-save me-1"></i> Perbarui
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('dist-dashboard/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/main.js') }}"></script>

    <script>
        // Image preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('previewImg').src = event.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

    @include('components.sweet-alert')
</body>
</html>
