{{--
    Mise en page des pages d'erreur : volontairement autonome (pas de session,
    pas de base de données, pas d'assets Vite) pour s'afficher même si le site est en panne.
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ config('shop.name', 'Les Délices De Chella') }}</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;
             background:#fdf8f3;color:#3b2a24;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;text-align:center}
        main{max-width:28rem}
        .brand{font-family:Georgia,"Times New Roman",serif;font-size:1.4rem;color:#a3214f;margin:0}
        .tag{font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;opacity:.6;margin:.15rem 0 2.5rem}
        .code{font-family:Georgia,serif;font-size:4.5rem;line-height:1;color:#e8a0bd;margin:0}
        h1{font-size:1.35rem;margin:.75rem 0}
        p{line-height:1.6;opacity:.85}
        .actions{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center;margin-top:2rem}
        a.btn{display:inline-block;padding:.8rem 1.4rem;border-radius:999px;text-decoration:none;font-weight:600}
        .primary{background:#c02a65;color:#fff}
        .secondary{background:#fff;color:#3b2a24;border:1px solid #f3d3e0}
    </style>
</head>
<body>
<main>
    <p class="brand">Les Délices</p>
    <p class="tag">de Chella</p>
    <p class="code">@yield('code')</p>
    <h1>@yield('heading')</h1>
    <p>@yield('message')</p>
    <div class="actions">
        <a class="btn primary" href="{{ url('/') }}">Retour à l’accueil</a>
        <a class="btn secondary" href="https://wa.me/{{ config('shop.contact.whatsapp') }}" rel="noopener">Nous écrire sur WhatsApp</a>
    </div>
</main>
</body>
</html>
