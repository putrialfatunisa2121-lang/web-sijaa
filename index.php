<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pink Café | Sweet Moments</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff5fa;
            color: #713b56;
        }

        html {
            scroll-behavior: smooth;
        }

        header {
            background: #ffffff;
            padding: 18px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 15px rgba(232, 145, 183, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #e65b9a;
        }

        .logo span {
            color: #ff9ecb;
        }

        nav a {
            text-decoration: none;
            color: #79445f;
            margin-left: 25px;
            font-weight: 600;
        }

        nav a:hover {
            color: #e65b9a;
        }

        .hero {
            min-height: 500px;
            padding: 70px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            background: linear-gradient(135deg, #ffe1ef, #fff5fa, #ffd5e8);
        }

        .hero-text {
            max-width: 550px;
        }

        .hero-text .label {
            background: #ffffff;
            color: #e65b9a;
            padding: 10px 18px;
            border-radius: 30px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 55px;
            line-height: 1.15;
            margin-bottom: 20px;
            color: #bd477c;
        }

        .hero h1 span {
            color: #f17eaf;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background: #e965a1;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #c74782;
            transform: translateY(-3px);
        }

        .hero-image {
            width: 350px;
            height: 350px;
            background: #ffc8e1;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 150px;
            box-shadow: 0 15px 40px rgba(221, 95, 153, 0.2);
        }

        .section {
            padding: 70px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 35px;
            color: #d65391;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #a87691;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .menu-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(220, 133, 172, 0.12);
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(220, 133, 172, 0.22);
        }

        .menu-image {
            height: 220px;
            background: #ffe3f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 100px;
        }

        .menu-info {
            padding: 22px;
        }

        .menu-info h3 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .menu-info p {
            color: #a17b90;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .menu-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price {
            color: #e65b9a;
            font-weight: bold;
            font-size: 19px;
        }

        .order-btn {
            background: #ffe0ef;
            color: #d65391;
            border: none;
            padding: 10px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .order-btn:hover {
            background: #e965a1;
            color: white;
        }

        .about {
            background: #ffe5f1;
            text-align: center;
        }

        .about-box {
            max-width: 700px;
            margin: auto;
        }

        .about-box h2 {
            font-size: 35px;
            color: #d65391;
            margin-bottom: 20px;
        }

        .about-box p {
            line-height: 1.9;
            font-size: 17px;
        }

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .feature {
            background: white;
            border-radius: 18px;
            padding: 20px;
            min-width: 160px;
        }

        .feature h3 {
            color: #e65b9a;
            margin-bottom: 8px;
        }

        footer {
            background: #d65391;
            color: white;
            text-align: center;
            padding: 25px;
        }

        footer p {
            margin: 5px;
        }

        #toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #d65391;
            color: white;
            padding: 15px 22px;
            border-radius: 15px;
            opacity: 0;
            transform: translateY(20px);
            transition: 0.3s;
            z-index: 999;
        }

        #toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 850px) {
            .hero {
                flex-direction: column-reverse;
                text-align: center;
            }

            .hero h1 {
                font-size: 40px;
            }

            .hero-image {
                width: 250px;
                height: 250px;
                font-size: 110px;
            }

            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            nav a {
                margin-left: 10px;
            }
        }

        @media (max-width: 550px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 8px;
                font-size: 14px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 35px;
            }

            .section {
                padding: 50px 6%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Pink<span>♡</span>Café</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#menu">Menu</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <section class="hero" id="home">
        <div class="hero-text">
            <span class="label">♡ Sweet moments everyday ♡</span>

            <h1>Life is better with <span>pink!</span></h1>

            <p>
                Temukan rasa manis di setiap momen.
                Nikmati minuman dan dessert favoritmu
                dengan suasana yang penuh cinta.
            </p>

            <a href="#menu" class="btn">Explore Our Menu ♡</a>
        </div>

        <div class="hero-image">
            🍓
        </div>
    </section>

    <section class="section" id="menu">
        <div class="section-title">
            <h2>Our Sweet Menu ♡</h2>
            <p>Made with love, served with happiness.</p>
        </div>

        <div class="menu-grid">

            <div class="menu-card">
                <div class="menu-image">🍓</div>
                <div class="menu-info">
                    <h3>Strawberry Milk</h3>
                    <p>Susu creamy dengan rasa strawberry yang manis dan segar.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp18.000</span>
                        <button class="order-btn" onclick="order('Strawberry Milk')">Order ♡</button>
                    </div>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-image">🧋</div>
                <div class="menu-info">
                    <h3>Pink Boba</h3>
                    <p>Boba kenyal dengan minuman creamy rasa pink favorit.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp20.000</span>
                        <button class="order-btn" onclick="order('Pink Boba')">Order ♡</button>
                    </div>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-image">🍰</div>
                <div class="menu-info">
                    <h3>Strawberry Cake</h3>
                    <p>Soft cake dengan cream lembut dan strawberry segar.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp25.000</span>
                        <button class="order-btn" onclick="order('Strawberry Cake')">Order ♡</button>
                    </div>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-image">🍩</div>
                <div class="menu-info">
                    <h3>Pink Donut</h3>
                    <p>Donat fluffy dengan topping glaze pink yang cantik.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp12.000</span>
                        <button class="order-btn" onclick="order('Pink Donut')">Order ♡</button>
                    </div>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-image">🍪</div>
                <div class="menu-info">
                    <h3>Sweet Cookies</h3>
                    <p>Cookies renyah dengan chocolate chips melimpah.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp10.000</span>
                        <button class="order-btn" onclick="order('Sweet Cookies')">Order ♡</button>
                    </div>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-image">🍧</div>
                <div class="menu-info">
                    <h3>Pink Sundae</h3>
                    <p>Ice cream lembut dengan topping strawberry manis.</p>
                    <div class="menu-bottom">
                        <span class="price">Rp16.000</span>
                        <button class="order-btn" onclick="order('Pink Sundae')">Order ♡</button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="section about" id="about">
        <div class="about-box">
            <h2>About Pink Café</h2>

            <p>
                Pink Café adalah tempat untuk menikmati berbagai
                minuman dan dessert dengan rasa yang menyenangkan.
                Kami percaya bahwa hal sederhana seperti makanan
                enak dapat membuat hari menjadi lebih bahagia.
                Let's make every moment sweeter!
            </p>

            <div class="features">
                <div class="feature">
                    <h3>♡ Fresh</h3>
                    <p>Fresh ingredients</p>
                </div>

                <div class="feature">
                    <h3>♡ Sweet</h3>
                    <p>Sweet moments</p>
                </div>

                <div class="feature">
                    <h3>♡ Happy</h3>
                    <p>Happy customers</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p><strong>Pink Café ♡</strong></p>
        <p>Made with love and a little bit of pink.</p>
        <p>© 2026 Pink Café. All rights reserved.</p>
    </footer>

    <div id="toast"></div>

    <script>
        function order(menuName) {
            const toast = document.getElementById("toast");

            toast.innerHTML = "♡ " + menuName + " dipilih!";

            toast.classList.add("show");

            setTimeout(function() {
                toast.classList.remove("show");
            }, 2500);
        }
    </script>

</body>
</html>
