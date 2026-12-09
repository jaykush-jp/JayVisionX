<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Something Went Wrong (500) - JayVisionX</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
            min-height:100vh;display:flex;align-items:center;justify-content:center;
            padding:32px;color:#1b2a3a;
            background:radial-gradient(1200px 600px at 50% -10%,#eaf5ff 0%,#f7fbff 45%,#ffffff 100%);
        }
        .box{max-width:560px;width:100%;text-align:center}
        .logo{height:44px;width:auto;margin-bottom:34px}
        .code{
            font-weight:800;font-size:clamp(5rem,18vw,9rem);line-height:1;letter-spacing:-2px;
            background:linear-gradient(135deg,#0a7ce0,#15c6ff);
            -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
        }
        h1{font-size:clamp(1.3rem,3vw,1.9rem);margin:6px 0 14px}
        p{color:#5b6b7d;font-size:1.05rem;line-height:1.6;margin-bottom:30px}
        .actions{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
        .btn{
            display:inline-flex;align-items:center;gap:8px;text-decoration:none;
            font-weight:600;font-size:1rem;padding:13px 26px;border-radius:10px;
            transition:transform .15s ease,box-shadow .15s ease;
        }
        .btn-primary{
            color:#fff;background:linear-gradient(135deg,#0a7ce0,#0a5baa);
            box-shadow:0 8px 20px rgba(10,124,224,.28);
        }
        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(10,124,224,.36)}
        .btn-ghost{color:#0a7ce0;border:1.5px solid #cfe4fa;background:#fff}
        .btn-ghost:hover{border-color:#0a7ce0;transform:translateY(-2px)}
        @media(max-width:480px){.btn{width:100%;justify-content:center}}
    </style>
</head>
<body>
    <div class="box">
        <img src="{{ asset('images/logo.png') }}" alt="JayVisionX" class="logo"
             onerror="this.style.display='none'">
        <div class="code">500</div>
        <h1>Something Went Wrong</h1>
        <p>
            We hit an unexpected error on our side. Our team has been notified and is
            on it. Please try again in a few moments.
        </p>
        <div class="actions">
            <a href="/" class="btn btn-primary">&#8592; Back to Home</a>
            <a href="/contact" class="btn btn-ghost">Contact Support</a>
        </div>
    </div>
</body>
</html>
