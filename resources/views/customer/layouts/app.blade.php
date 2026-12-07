
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Paragraf Coffee & Eatery')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cream: #F7F7F5;
            --light: #E8E7E2;
            --stone: #C5C2B9;
            --gray: #77766E;
            --dark: #353631;
        }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: Arial, sans-serif;
        }

        .customer-navbar {
            background: #fff;
            border-bottom: 1px solid var(--light);
        }

        .customer-brand {
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 21px;
        }

        .customer-brand small {
            display: block;
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 0;
            color: var(--gray);
        }

        .customer-container {
            max-width: 1100px;
            margin: auto;
            padding: 24px 16px 100px;
        }

        .customer-card {
            background: #fff;
            border: 1px solid var(--light);
            border-radius: 14px;
        }

        .menu-image {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            background: var(--light);
            border-radius: 10px;
        }

        .category-link {
            border: 1px solid var(--stone);
            color: var(--dark);
            background: white;
            border-radius: 30px;
            padding: 8px 16px;
            white-space: nowrap;
        }

        .category-link.active {
            background: var(--dark);
            color: white;
            border-color: var(--dark);
        }

        .text-muted-custom {
            color: var(--gray);
        }

        @media(max-width: 576px) {
            .customer-container {
                padding: 18px 14px 90px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="customer-navbar py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="customer-brand">
                PARAGRAF
                <small>COFFEE & EATERY</small>
            </div>

            <div class="small text-muted">
                <i class="bi bi-geo-alt me-1"></i>
                Meja {{ $table->table_number ?? '-' }}
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center py-4 small text-muted border-top">
        © {{ date('Y') }} Paragraf Coffee & Eatery
    </footer>

    @stack('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
