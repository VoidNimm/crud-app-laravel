<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Items</title>
    <style>
        :root {
            --background-color: #f9fafb; /* gray-50 */
            --card-background: #ffffff; /* white */
            --header-background: #f3f4f6; /* gray-100 */
            --text-color: #1f2937; /* gray-800 */
            --subtle-text-color: #6b7280; /* gray-500 */
            --border-color: #e5e7eb; /* gray-200 */
            --hover-color: #f9fafb; /* gray-50 */
            --font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
        }

        /* Dark mode otomatis berdasarkan pengaturan OS */
        @media (prefers-color-scheme: dark) {
            :root {
                --background-color: #111827; /* gray-900 */
                --card-background: #1f2937; /* gray-800 */
                --header-background: #374151; /* gray-700 */
                --text-color: #f9fafb; /* gray-50 */
                --subtle-text-color: #9ca3af; /* gray-400 */
                --border-color: #374151; /* gray-700 */
                --hover-color: #374151;
            }
        }

        body {
            font-family: var(--font-family);
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        h1 {
            font-size: 1.875rem; /* 30px */
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .table-wrapper {
            background-color: var(--card-background);
            border-radius: 0.5rem; /* 8px */
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--header-background);
        }

        th {
            padding: 0.75rem 1.5rem; /* 12px 24px */
            text-align: left;
            font-size: 0.75rem; /* 12px */
            font-weight: 600;
            color: var(--subtle-text-color);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tbody tr {
            border-bottom: 1px solid var(--border-color);
        }
        
        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: var(--hover-color);
        }

        td {
            padding: 1rem 1.5rem; /* 16px 24px */
            font-size: 0.875rem; /* 14px */
        }

        td.empty-cell {
            text-align: center;
            color: var(--subtle-text-color);
            padding: 2rem;
        }
        .td-number {
            font-size: 0.875rem; /* 14px */
            font-weight: 600;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Produk</h1>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Stok</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->stock }}</td>
                            <td class="td-number">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">
                                Tidak ada data item.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

