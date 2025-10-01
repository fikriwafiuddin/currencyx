<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CurrencyX - Konversi Mata Uang Instan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }
        
        .converter-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            padding: 40px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        .currency-input {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .currency-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .currency-select {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .currency-select:focus {
            border-color: var(--primary-color);
            background: white;
        }
        
        .swap-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .swap-btn:hover {
            background: var(--secondary-color);
            transform: rotate(180deg);
        }
        
        .feature-card {
            border: none;
            border-radius: 16px;
            padding: 30px;
            height: 100%;
            transition: all 0.3s;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            margin-bottom: 20px;
        }
        
        .rate-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
            border-left: 4px solid var(--primary-color);
        }
        
        .rate-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .trend-up {
            color: #10b981;
        }
        
        .trend-down {
            color: #ef4444;
        }
        
        .cta-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 80px 0;
            position: relative;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i class="bi bi-currency-exchange text-primary"></i> CurrencyX
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#converter">Konverter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#rates">Kurs Hari Ini</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-3">Konversi Mata Uang dengan Mudah & Akurat</h1>
                    <p class="lead mb-4">Dapatkan nilai tukar real-time untuk 150+ mata uang dari seluruh dunia. Cepat, akurat, dan gratis!</p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="#converter" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-calculator"></i> Mulai Konversi
                        </a>
                        <a href="#rates" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-graph-up"></i> Lihat Kurs
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="bi bi-currency-dollar" style="font-size: 200px; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Converter Section -->
    <section id="converter" class="py-5">
        <div class="container">
            <div class="converter-card">
                <h2 class="text-center mb-4 fw-bold">Kalkulator Konversi Mata Uang</h2>
                
                <form action="{{ route('store') }}" method="POST" id="converterForm">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" 
                                   class="form-control currency-input" 
                                   name="amount" 
                                   id="amountFrom" 
                                   value="{{ old('amount', $amount ?? 1000) }}" 
                                   min="0" 
                                   step="0.01"
                                   required>
                            @error('amount')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            
                            <label class="form-label fw-semibold mt-3">Dari</label>
                            <select class="form-select currency-select" name="from_currency" id="currencyFrom" required>
                                <option value="USD" {{ old('from_currency', $from_currency ?? 'USD') == 'USD' ? 'selected' : '' }}>🇺🇸 USD - Dolar Amerika</option>
                                <option value="EUR" {{ old('from_currency', $from_currency ?? '') == 'EUR' ? 'selected' : '' }}>🇪🇺 EUR - Euro</option>
                                <option value="IDR" {{ old('from_currency', $from_currency ?? '') == 'IDR' ? 'selected' : '' }}>🇮🇩 IDR - Rupiah Indonesia</option>
                                <option value="GBP" {{ old('from_currency', $from_currency ?? '') == 'GBP' ? 'selected' : '' }}>🇬🇧 GBP - Pound Sterling</option>
                                <option value="JPY" {{ old('from_currency', $from_currency ?? '') == 'JPY' ? 'selected' : '' }}>🇯🇵 JPY - Yen Jepang</option>
                                <option value="AUD" {{ old('from_currency', $from_currency ?? '') == 'AUD' ? 'selected' : '' }}>🇦🇺 AUD - Dolar Australia</option>
                                <option value="SGD" {{ old('from_currency', $from_currency ?? '') == 'SGD' ? 'selected' : '' }}>🇸🇬 SGD - Dolar Singapura</option>
                                <option value="MYR" {{ old('from_currency', $from_currency ?? '') == 'MYR' ? 'selected' : '' }}>🇲🇾 MYR - Ringgit Malaysia</option>
                                <option value="CNY" {{ old('from_currency', $from_currency ?? '') == 'CNY' ? 'selected' : '' }}>🇨🇳 CNY - Yuan China</option>
                                <option value="THB" {{ old('from_currency', $from_currency ?? '') == 'THB' ? 'selected' : '' }}>🇹🇭 THB - Baht Thailand</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-center justify-content-center">
                            <button type="button" class="swap-btn" onclick="swapCurrencies()">
                                <i class="bi bi-arrow-left-right fs-5"></i>
                            </button>
                        </div>
                        
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Hasil</label>
                            <input type="text" 
                                   class="form-control currency-input" 
                                   id="amountTo" 
                                   {{-- value="{{ isset($result) ? number_format($result, 2, ',', '.') : '' }}"  --}}
                                   value="{{ isset($result) ? $result : '' }}" 
                                   readonly>
                            
                            <label class="form-label fw-semibold mt-3">Ke</label>
                            <select class="form-select currency-select" name="to_currency" id="currencyTo" required>
                                <option value="USD" {{ old('to_currency', $to_currency ?? '') == 'USD' ? 'selected' : '' }}>🇺🇸 USD - Dolar Amerika</option>
                                <option value="EUR" {{ old('to_currency', $to_currency ?? '') == 'EUR' ? 'selected' : '' }}>🇪🇺 EUR - Euro</option>
                                <option value="IDR" {{ old('to_currency', $to_currency ?? 'IDR') == 'IDR' ? 'selected' : '' }}>🇮🇩 IDR - Rupiah Indonesia</option>
                                <option value="GBP" {{ old('to_currency', $to_currency ?? '') == 'GBP' ? 'selected' : '' }}>🇬🇧 GBP - Pound Sterling</option>
                                <option value="JPY" {{ old('to_currency', $to_currency ?? '') == 'JPY' ? 'selected' : '' }}>🇯🇵 JPY - Yen Jepang</option>
                                <option value="AUD" {{ old('to_currency', $to_currency ?? '') == 'AUD' ? 'selected' : '' }}>🇦🇺 AUD - Dolar Australia</option>
                                <option value="SGD" {{ old('to_currency', $to_currency ?? '') == 'SGD' ? 'selected' : '' }}>🇸🇬 SGD - Dolar Singapura</option>
                                <option value="MYR" {{ old('to_currency', $to_currency ?? '') == 'MYR' ? 'selected' : '' }}>🇲🇾 MYR - Ringgit Malaysia</option>
                                <option value="CNY" {{ old('to_currency', $to_currency ?? '') == 'CNY' ? 'selected' : '' }}>🇨🇳 CNY - Yuan China</option>
                                <option value="THB" {{ old('to_currency', $to_currency ?? '') == 'THB' ? 'selected' : '' }}>🇹🇭 THB - Baht Thailand</option>
                            </select>
                        </div>
                    </div>

                    @if(isset($result))
                    <div class="result-box show">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Hasil Konversi</h5>
                                <p class="mb-1 fs-5">
                                    {{-- <strong>{{ number_format($amount, 2, ',', '.') }} {{ $from_currency }}</strong> =  --}}
                                    <strong>{{ $amount }} {{ $from_currency }}</strong> = 
                                    {{-- <strong class="text-primary">{{ number_format($result, 2, ',', '.') }} {{ $to_currency }}</strong> --}}
                                    <strong class="text-primary">{{ $result }} {{ $to_currency }}</strong>
                                </p>
                                @if(isset($rate))
                                <p class="text-muted small mb-0">Kurs: 1 {{ $from_currency }} = {{ number_format($rate, 4, ',', '.') }} {{ $to_currency }}</p>
                                @endif
                            </div>
                            <div class="col-md-4 text-end">
                                <small class="text-muted">Diperbarui: {{ now()->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-info mt-4" role="alert">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Catatan:</strong> Nilai tukar diperbarui setiap hari. Kurs yang ditampilkan adalah kurs indikatif untuk informasi saja.
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-arrow-repeat"></i> Konversi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">150+</div>
                        <p class="text-muted">Mata Uang</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">1M+</div>
                        <p class="text-muted">Pengguna Aktif</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <p class="text-muted">Akses Real-time</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">100%</div>
                        <p class="text-muted">Gratis</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Exchange Rates Section -->
    <section id="rates" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Kurs Mata Uang Hari Ini</h2>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">USD/IDR</h5>
                                <p class="text-muted mb-0 small">Dolar AS ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">15.650</h4>
                                <span class="trend-up small"><i class="bi bi-arrow-up"></i> 0.5%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">EUR/IDR</h5>
                                <p class="text-muted mb-0 small">Euro ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">17.230</h4>
                                <span class="trend-down small"><i class="bi bi-arrow-down"></i> 0.3%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">GBP/IDR</h5>
                                <p class="text-muted mb-0 small">Pound ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">19.850</h4>
                                <span class="trend-up small"><i class="bi bi-arrow-up"></i> 0.8%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">SGD/IDR</h5>
                                <p class="text-muted mb-0 small">Dolar Singapura ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">11.580</h4>
                                <span class="trend-up small"><i class="bi bi-arrow-up"></i> 0.2%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">MYR/IDR</h5>
                                <p class="text-muted mb-0 small">Ringgit ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">3.520</h4>
                                <span class="trend-down small"><i class="bi bi-arrow-down"></i> 0.1%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="rate-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">JPY/IDR</h5>
                                <p class="text-muted mb-0 small">Yen ke Rupiah</p>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">105</h4>
                                <span class="trend-up small"><i class="bi bi-arrow-up"></i> 0.4%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Mengapa Pilih CurrencyX?</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Kurs Real-time</h4>
                        <p class="text-muted">Data kurs diperbarui setiap detik untuk memastikan akurasi informasi yang Anda terima.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Aman & Terpercaya</h4>
                        <p class="text-muted">Data Anda aman dengan enkripsi tingkat bank dan tidak disimpan di server kami.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h4 class="fw-bold mb-3">150+ Mata Uang</h4>
                        <p class="text-muted">Akses ke lebih dari 150 mata uang dari seluruh dunia dalam satu platform.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Mobile Friendly</h4>
                        <p class="text-muted">Akses dari perangkat apapun - desktop, tablet, atau smartphone dengan mudah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">Tentang CurrencyX</h2>
                    <p class="lead mb-4">Platform konversi mata uang terpercaya yang membantu jutaan orang di seluruh dunia.</p>
                    <p class="mb-3">CurrencyX menyediakan informasi nilai tukar mata uang yang akurat dan real-time untuk membantu Anda membuat keputusan finansial yang lebih baik. Baik untuk keperluan bisnis, traveling, atau investasi.</p>
                    <p class="mb-4">Dengan teknologi terkini dan data dari berbagai sumber terpercaya, kami memastikan Anda mendapatkan informasi yang paling akurat dan up-to-date.</p>
                    <div class="d-flex gap-3">
                        <div>
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <span class="ms-2">Data Akurat</span>
                        </div>
                        <div>
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <span class="ms-2">Gratis Selamanya</span>
                        </div>
                        <div>
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <span class="ms-2">Tanpa Iklan</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=600&h=400&fit=crop" alt="Currency Exchange" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Siap Mulai Konversi Mata Uang?</h2>
            <p class="lead mb-4">Bergabunglah dengan jutaan pengguna yang mempercayai CurrencyX untuk kebutuhan konversi mata uang mereka.</p>
            <a href="#converter" class="btn btn-light btn-lg px-5">
                <i class="bi bi-arrow-up"></i> Mulai Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <h5 class="fw-bold"><i class="bi bi-currency-exchange"></i> CurrencyX</h5>
                    <p class="text-muted small mb-0">© 2025 CurrencyX. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-white text-decoration-none me-3">Syarat & Ketentuan</a>
                    <a href="#" class="text-white text-decoration-none">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    @if(isset($result))
        <script>
            window.onload = function() {
                var converterSection = document.getElementById('converter');
                if (converterSection) {
                    converterSection.scrollIntoView({ behavior: 'smooth' });
                }
            };
        </script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function swapCurrencies() {
            const currencyFrom = document.getElementById('currencyFrom');
            const currencyTo = document.getElementById('currencyTo');
            const amountTo = document.getElementById('amountTo');
            
            const temp = currencyFrom.value;
            currencyFrom.value = currencyTo.value;
            currencyTo.value = temp;

            amountTo.value = ""
            
            convertCurrency();
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
</script>
</body>
</html>