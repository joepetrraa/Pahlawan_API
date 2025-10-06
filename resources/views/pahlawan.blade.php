<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pahlawan Nasional Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Daftar Pahlawan Nasional Indonesia</h1>

        <!-- Form Pencarian -->
        <div class="row mb-4">
            <div class="col-md-6 offset-md-3">
                <form action="{{ route('pahlawan.cari') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="nama" class="form-control"
                               placeholder="Cari nama pahlawan..." required>
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tampilkan Error jika ada -->
        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        <!-- Tampilkan Data Pahlawan -->
        @if(isset($heroes) && count($heroes) > 0)
            <div class="row">
                @foreach($heroes as $hero)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $hero['name'] }}</h5>
                                <p class="card-text">
                                    <strong>Lahir:</strong> {{ $hero['birth_year'] ?? 'Tidak diketahui' }}<br>
                                    <strong>Wafat:</strong> {{ $hero['death_year'] ?? 'Tidak diketahui' }}<br>
                                    <strong>Diangkat:</strong> {{ $hero['ascension_year'] ?? 'Tidak diketahui' }}
                                </p>
                                @if(isset($hero['description']))
                                    <p class="card-text">{{ Str::limit($hero['description'], 150) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center">Data pahlawan tidak ditemukan</div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('pahlawan.index') }}" class="btn btn-secondary">Tampilkan Semua</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
