<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            --primary: #0a2540;
            --secondary: #0fb9b1;
            --accent: #2ecc71;
            --dark: #071826;
            --light: #f4f8fb;
            --glass: rgba(255, 255, 255, .9);

            --shadow-soft: 0 20px 45px rgba(10, 37, 64, .12);
            --shadow-hover: 0 35px 80px rgba(10, 37, 64, .28);

            --radius-lg: 22px;
            --radius-md: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1.2rem 7%;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, .9);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-btn {
            padding: .85rem 2.4rem;
            border: none;
            border-radius: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .stats {
            background: #000c18;
            color: #fff;
            padding: 4rem 7%;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            text-align: center;
        }

        .stats h3 {
            font-size: 3.3rem;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* FOOTER */
        footer {
            background: #000;
            color: #aaa;
            padding: 1.5rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">🏥 MedCare Connect</div>
        <a href="#roles"> <button class="nav-btn">Login / Register</button></a>
    </header>

    <main>
        @yield('home');
    </main>

    <section class="stats">
        <div>
            <h3>1000+</h3>
            <p>Hospitals</p>
        </div>
        <div>
            <h3>50K+</h3>
            <p>Patients</p>
        </div>
        <div>
            <h3>99.9%</h3>
            <p>Uptime</p>
        </div>
        <div>
            <h3>24/7</h3>
            <p>Support</p>
        </div>
    </section>

    <footer>
        © 2025 MedCare Connect — Premium Hospital Solution
    </footer>
</body>

</html>
