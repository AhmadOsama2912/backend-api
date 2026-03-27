<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings?->app_name ?? $tenant?->name ?? 'Restaurant Website' }}</title>
    <style>
        :root {
            --primary: {{ $settings?->primary_color ?? '#7c3aed' }};
            --secondary: {{ $settings?->secondary_color ?? '#f59e0b' }};
            --bg: #fffaf2;
            --text: #1f2937;
            --muted: #6b7280;
            --card: #ffffff;
            --border: #f1e5d1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(245, 158, 11, 0.18), transparent 30%),
                radial-gradient(circle at top right, rgba(124, 58, 237, 0.16), transparent 28%),
                var(--bg);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }

        .hero {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.95), rgba(245, 158, 11, 0.92));
            color: #fff;
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(31, 41, 55, 0.15);
        }

        .hero h1 {
            margin: 0 0 12px;
            font-size: clamp(2.2rem, 5vw, 4.2rem);
            line-height: 1;
        }

        .hero p {
            margin: 0;
            max-width: 700px;
            font-size: 1.05rem;
        }

        .section {
            margin-top: 32px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px;
        }

        .section h2 {
            margin-top: 0;
            font-size: 1.5rem;
        }

        .grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px;
            background: #fff;
        }

        .muted {
            color: var(--muted);
        }

        .price {
            font-weight: 700;
            color: var(--primary);
        }

        ul {
            padding-left: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <section class="hero">
            <h1>{{ $settings?->app_name ?? $tenant?->name }}</h1>
            <p>
                {{ $tenant?->name }} storefront is powered by your SaaS backend. If this tenant is suspended or the subscription ends,
                this page and the tenant API stop responding automatically.
            </p>
        </section>

        <section class="section">
            <h2>Pages</h2>
            @if ($pages->isEmpty())
                <p class="muted">No published pages yet.</p>
            @else
                <div class="grid">
                    @foreach ($pages as $page)
                        <article class="card">
                            <strong>{{ $page->title }}</strong>
                            <p class="muted">Slug: {{ $page->slug }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="section">
            <h2>Branches</h2>
            @if ($branches->isEmpty())
                <p class="muted">No active branches.</p>
            @else
                <div class="grid">
                    @foreach ($branches as $branch)
                        <article class="card">
                            <strong>{{ $branch->name }}</strong>
                            <p class="muted">{{ $branch->address }}</p>
                            <p>{{ $branch->phone }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="section">
            <h2>Menu</h2>
            @if ($categories->isEmpty())
                <p class="muted">No active categories or products.</p>
            @else
                @foreach ($categories as $category)
                    <article class="card" style="margin-bottom: 16px;">
                        <h3>{{ $category->name }}</h3>
                        @if ($category->products->isEmpty())
                            <p class="muted">No products in this category.</p>
                        @else
                            <div class="grid">
                                @foreach ($category->products as $product)
                                    <div class="card">
                                        <strong>{{ $product->name }}</strong>
                                        <p class="muted">{{ $product->description }}</p>
                                        <div class="price">{{ number_format((float) $product->price, 2) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @endforeach
            @endif
        </section>
    </div>
</body>
</html>
