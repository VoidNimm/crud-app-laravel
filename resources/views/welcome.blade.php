<!DOCTYPE html>
<html lang="en">

<head>
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <style>
        :root {
            --background-color: #f9fafb;
            --card-background: #ffffff;
            --text-color: #1f2937;
            --subtle-text-color: #6b7280;
            --border-color: #e5e7eb;
            --hover-color: #f9fafb;
            --font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --background-color: #111827;
                --card-background: #1f2937;
                --text-color: #f9fafb;
                --subtle-text-color: #9ca3af;
                --border-color: #374151;
                --hover-color: #374151;
            }
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        img,
        video {
            max-width: 100%;
            height: auto;
            display: block;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        .container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .header-section {
            position: relative;
            width: 100%;
            min-height: 35vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("img/setup.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(4px);
            transform: none;
            z-index: 0;
        }

        .header-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.4) 50%, rgba(0, 0, 0, 0.5) 100%);
            z-index: 1;
        }

        .header-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding-inline: 1rem;
            /* sedikit padding agar pas di tepi pada mobile */
        }

        .header-section h1 {
            text-align: center;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-top: 5rem;
            font-size: 2.5rem;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .search-form {
            display: flex;
            gap: 0.5rem;
            /* FIX: biar tidak overflow, izinkan wrap jika sempit */
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1 1 auto;
            min-width: 0;
            /* FIX: penting agar input boleh mengecil di dalam flex */
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            background-color: var(--card-background);
            color: var(--text-color);
            transition: border-color 0.2s;
            max-width: 100%;
        }

        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .search-button {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            background-color: #3b82f6;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background-color 0.2s;
            flex: 0 0 auto;
        }

        .search-button:hover {
            background-color: #2563eb;
        }

        .search-button:active {
            transform: scale(0.98);
        }

        .clear-button {
            padding: 0.75rem 1rem;
            font-size: 1rem;
            color: var(--text-color);
            background-color: var(--card-background);
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            flex: 0 0 auto;
        }

        .clear-button:hover {
            background-color: var(--hover-color);
            text-decoration: none;
        }

        .search-info {
            text-align: center;
            margin-top: 1rem;
            color: var(--subtle-text-color);
            font-size: 0.875rem;
            overflow-wrap: anywhere;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .product-card {
            background-color: var(--card-background);
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            will-change: transform;
        }

        .product-card:hover {
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            transform: translateY(-8px);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: var(--border-color);
        }

        .product-image-placeholder {
            width: 100%;
            height: 200px;
            background-color: var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--subtle-text-color);
        }

        .product-content {
            padding: 1.25rem;
        }

        .product-name {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            overflow-wrap: anywhere;
            /* jaga judul panjang */
        }

        .product-description {
            font-size: 0.875rem;
            color: var(--subtle-text-color);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            gap: 0.75rem;
            /* jaga agar angka tidak nempel */
        }

        .product-stock {
            font-size: 0.875rem;
            color: var(--subtle-text-color);
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #10b981;
            white-space: nowrap;
            /* jaga format harga */
        }

        .empty-state {
            text-align: center;
            color: var(--subtle-text-color);
        }

        /* Responsive: perbaiki padding container & layout search di mobile */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                /* FIX: simetris, aman di layar kecil */
            }

            .header-content {
                padding: 0 0.5rem;
            }

            .header-section {
                min-height: 30vh;
                padding: 0 1rem;
            }

            .header-section h1 {
                margin-bottom: 1.5rem;
            }

            .search-form {
                flex-direction: row;
                /* tetap row */
            }

            .search-button {
                width: 80px;
            }

            .clear-button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header-section">
        <div class="header-content">
            <h1>Daftar Produk</h1>
            <div class="search-container">
                <form method="GET" action="{{ route('home') }}" class="search-form">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari produk berdasarkan nama atau deskripsi..." class="search-input">
                    <button type="submit" class="search-button">Cari</button>
                    @if(isset($search) && $search != '')
                        <a href="{{ route('home') }}" class="clear-button">Hapus</a>
                    @endif
                </form>

                @if(isset($search) && $search != '')
                    <div class="search-info">
                        Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong>
                        ({{ $items->count() }} hasil ditemukan)
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="container">

        @if($items->count() > 0)
            <div class="products-grid">
                @foreach($items as $item)
                    <div class="product-card">
                        <div class="product-image-container">
                            @if($item->image)
                                @php
                                    $imagePath = $item->image;
                                    if (str_starts_with($imagePath, 'storage/') || str_starts_with($imagePath, '/storage/')) {
                                        $imageUrl = asset($imagePath);
                                    } else {
                                        $imageUrl = \Illuminate\Support\Facades\Storage::url($imagePath);
                                    }
                                @endphp
                                <img src="{{ $imageUrl }}" alt="{{ $item->name }}" class="product-image"
                                    onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'product-image-placeholder\'>No Image</div>';">
                            @else
                                <div class="product-image-placeholder">
                                    <span>No Image</span>
                                </div>
                            @endif
                        </div>

                        <!-- Konten Card -->
                        <div class="product-content">
                            <h3 class="product-name">{{ $item->name }}</h3>

                            <p class="product-description">
                                {{ $item->description ?? 'Tidak ada deskripsi' }}
                            </p>

                            <div class="product-info">
                                <span class="product-stock">Stok: {{ $item->stock }}</span>
                                <span class="product-price">Rp. {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                @if(isset($search) && $search != '')
                    <p>Tidak ada produk yang ditemukan untuk pencarian "{{ $search }}".</p>
                    <a href="{{ route('home') }}" style="color: #3b82f6; text-decoration: underline;">Kembali ke semua
                        produk</a>
                @else
                    <p>Tidak ada data produk.</p>
                @endif
            </div>
        @endif
    </div>
</body>

</html>