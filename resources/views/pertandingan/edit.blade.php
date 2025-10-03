<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Pertandingan - {{ $pertandingan->kode_pertandingan }}</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

  <style>
    :root{
      --primary-red:#8E1616;
      --secondary-red:#D84040;
      --dark-bg:#1D1616;
      --light-gray:#EEEEEE;
      --text-dark:#1D1616;
    }

    body{
      background:linear-gradient(135deg, var(--primary-red) 0%, var(--secondary-red) 100%);
      min-height:100vh;
      font-family:'Montserrat', sans-serif;
    }

    .card{
      border:none;
      box-shadow:0 10px 30px rgba(0,0,0,.1);
      border-radius:15px;
      background:rgba(255,255,255,.95);
      backdrop-filter:blur(10px);
    }

    .card-header{
      background:var(--primary-red) !important;
      border-radius:15px 15px 0 0 !important;
    }

    .btn-primary{
      background:var(--primary-red);
      border-color:var(--primary-red);
    }

    .btn-primary:hover{
      background:var(--secondary-red);
      border-color:var(--secondary-red);
    }

    .form-control:focus{
      border-color:var(--primary-red);
      box-shadow:0 0 0 0.2rem rgba(142, 22, 22, 0.25);
    }

    .form-select:focus{
      border-color:var(--primary-red);
      box-shadow:0 0 0 0.2rem rgba(142, 22, 22, 0.25);
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
      <div class="col-12 text-center">
        <h1 class="display-5 fw-bold text-white mb-3">
          <i class="fas fa-edit me-3"></i>
          Edit Pertandingan
        </h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center">
            <li class="breadcrumb-item">
              <a href="{{ route('pertandingan.index') }}" class="text-white text-decoration-none">
                <i class="fas fa-home me-1"></i>Pertandingan
              </a>
            </li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Edit</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- Form Edit Pertandingan -->
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header text-white">
            <h5 class="mb-0">
              <i class="fas fa-futbol me-2"></i>Form Edit Pertandingan - {{ $pertandingan->kode_pertandingan }}
            </h5>
          </div>
          <div class="card-body p-4">
            
            <!-- Display Validation Errors -->
            @if ($errors->any())
              <div class="alert alert-danger">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan:</h6>
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('pertandingan.update', $pertandingan->id) }}" method="POST">
              @csrf
              @method('PUT')
              
              <div class="row g-3">
                <!-- Kode Pertandingan -->
                <div class="col-md-6">
                  <label for="kode_pertandingan" class="form-label fw-semibold">
                    <i class="fas fa-barcode me-1" style="color:var(--primary-red);"></i>
                    Kode Pertandingan <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control @error('kode_pertandingan') is-invalid @enderror" 
                    id="kode_pertandingan" 
                    name="kode_pertandingan" 
                    value="{{ old('kode_pertandingan', $pertandingan->kode_pertandingan) }}"
                    placeholder="Contoh: EPL001"
                    required>
                  @error('kode_pertandingan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Tanggal dan Waktu -->
                <div class="col-md-6">
                  <label for="tanggal" class="form-label fw-semibold">
                    <i class="fas fa-calendar me-1" style="color:var(--primary-red);"></i>
                    Tanggal & Waktu <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="datetime-local" 
                    class="form-control @error('tanggal') is-invalid @enderror" 
                    id="tanggal" 
                    name="tanggal" 
                    value="{{ old('tanggal', date('Y-m-d\TH:i', strtotime($pertandingan->tanggal))) }}"
                    required>
                  @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Tim Kandang -->
                <div class="col-md-6">
                  <label for="home_team" class="form-label fw-semibold">
                    <i class="fas fa-home me-1" style="color:var(--primary-red);"></i>
                    Tim Kandang <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control @error('home_team') is-invalid @enderror" 
                    id="home_team" 
                    name="home_team" 
                    value="{{ old('home_team', $pertandingan->home_team) }}"
                    placeholder="Contoh: Manchester United"
                    required>
                  @error('home_team')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Tim Tandang -->
                <div class="col-md-6">
                  <label for="away_team" class="form-label fw-semibold">
                    <i class="fas fa-plane me-1" style="color:var(--secondary-red);"></i>
                    Tim Tandang <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control @error('away_team') is-invalid @enderror" 
                    id="away_team" 
                    name="away_team" 
                    value="{{ old('away_team', $pertandingan->away_team) }}"
                    placeholder="Contoh: Liverpool"
                    required>
                  @error('away_team')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Stadion -->
                <div class="col-md-6">
                  <label for="stadion" class="form-label fw-semibold">
                    <i class="fas fa-map-marker-alt me-1" style="color:var(--secondary-red);"></i>
                    Stadion <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control @error('stadion') is-invalid @enderror" 
                    id="stadion" 
                    name="stadion" 
                    value="{{ old('stadion', $pertandingan->stadion) }}"
                    placeholder="Contoh: Old Trafford"
                    required>
                  @error('stadion')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Liga -->
                <div class="col-md-6">
                  <label for="liga" class="form-label fw-semibold">
                    <i class="fas fa-trophy me-1" style="color:#d4af37;"></i>
                    Liga <span class="text-danger">*</span>
                  </label>
                  <select 
                    class="form-select @error('liga') is-invalid @enderror" 
                    id="liga" 
                    name="liga" 
                    required>
                    <option value="">Pilih Liga</option>
                    <option value="English Premier League" {{ old('liga', $pertandingan->liga) == 'English Premier League' ? 'selected' : '' }}>English Premier League</option>
                    <option value="La Liga" {{ old('liga', $pertandingan->liga) == 'La Liga' ? 'selected' : '' }}>La Liga</option>
                    <option value="Serie A" {{ old('liga', $pertandingan->liga) == 'Serie A' ? 'selected' : '' }}>Serie A</option>
                    <option value="Bundesliga" {{ old('liga', $pertandingan->liga) == 'Bundesliga' ? 'selected' : '' }}>Bundesliga</option>
                    <option value="Ligue 1" {{ old('liga', $pertandingan->liga) == 'Ligue 1' ? 'selected' : '' }}>Ligue 1</option>
                    <option value="Liga Indonesia" {{ old('liga', $pertandingan->liga) == 'Liga Indonesia' ? 'selected' : '' }}>Liga Indonesia</option>
                  </select>
                  @error('liga')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Musim -->
                <div class="col-md-6">
                  <label for="musim" class="form-label fw-semibold">
                    <i class="fas fa-calendar-alt me-1" style="color:var(--primary-red);"></i>
                    Musim <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="text" 
                    class="form-control @error('musim') is-invalid @enderror" 
                    id="musim" 
                    name="musim" 
                    value="{{ old('musim', $pertandingan->musim) }}"
                    placeholder="Contoh: 2023/2024"
                    required>
                  @error('musim')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Harga Tiket -->
                <div class="col-md-6">
                  <label for="harga_tiket" class="form-label fw-semibold">
                    <i class="fas fa-money-bill-wave me-1" style="color:var(--secondary-red);"></i>
                    Harga Tiket (Rp) <span class="text-danger">*</span>
                  </label>
                  <input 
                    type="number" 
                    class="form-control @error('harga_tiket') is-invalid @enderror" 
                    id="harga_tiket" 
                    name="harga_tiket" 
                    value="{{ old('harga_tiket', $pertandingan->harga_tiket) }}"
                    placeholder="Contoh: 150000"
                    min="0"
                    required>
                  @error('harga_tiket')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Submit Buttons -->
              <div class="row mt-4">
                <div class="col-12">
                  <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-save me-1"></i> Update Pertandingan
                    </button>
                    <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">
                      <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>