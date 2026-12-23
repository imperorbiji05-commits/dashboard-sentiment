<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selangor Sentiment Analysis Mockup</title>
    <style>
        :root {
            --red: #b90e1b;
            --gold: #e5a500;
            --ink: #111111;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--ink);
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .homepage {
            position: relative;
            min-height: 100vh;
            background: #ffffff;
            overflow: hidden;
        }

        .top-band,
        .bottom-band {
            position: absolute;
            left: 0;
            width: 100%;
            height: 7.5%;
            z-index: 1;
            background:
                radial-gradient(ellipse at 12% 95%, transparent 0 58px, var(--gold) 60px 66px, transparent 68px),
                linear-gradient(135deg, transparent 0 70%, var(--gold) 70%, var(--red) 100%);
        }

        .top-band {
            top: 0;
            transform: rotate(180deg);
        }

        .bottom-band {
            bottom: 0;
            transform: none;
        }

        .top-band::before,
        .bottom-band::before {
            content: "";
            position: absolute;
            top: 0;
            right: -70px;
            width: 210px;
            height: 100%;
            background: var(--red);
            clip-path: polygon(55% 0, 100% 0, 100% 100%, 0 100%, 28% 55%);
        }

        .hero {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: clamp(75px, 13vh, 130px) 24px clamp(80px, 12vh, 120px) 210px;
        }

        .homepage-menu {
            position: fixed;
            z-index: 10;
            top: 0;
            bottom: 0;
            left: 0;
            width: 210px;
            display: flex;
            flex-direction: column;
            padding: 28px 16px;
            background: #31291f;
            color: #ffffff;
        }

        .homepage-menu h2 {
            margin: 0 0 28px;
            text-align: center;
            font-size: 17px;
            line-height: 1.25;
        }

        .homepage-menu a {
            display: block;
            margin-bottom: 8px;
            padding: 12px 10px;
            border-radius: 6px;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
        }

        .homepage-menu a.active {
            background: #e5a500;
            color: #111111;
        }

        .homepage-menu form {
            margin: 0;
        }

        .homepage-menu-button {
            width: 100%;
            border: 1px solid #ffffff;
            border-radius: 6px;
            padding: 11px 10px;
            background: transparent;
            color: #ffffff;
            font-weight: 700;
        }

        .title-banner {
            position: relative;
            min-width: min(720px, 76vw);
            margin-bottom: clamp(45px, 8vh, 75px);
            padding: 11px 70px 12px;
            border-radius: 999px;
            background: var(--red);
            color: #ffffff;
            font-size: clamp(23px, 3vw, 39px);
            line-height: 1;
            font-weight: 800;
            box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.12);
        }

        .title-banner::before,
        .title-banner::after {
            content: "";
            position: absolute;
            top: 50%;
            width: clamp(35px, 8vw, 105px);
            height: 4px;
            background: var(--gold);
        }

        .title-banner::before {
            left: 1.8%;
        }

        .title-banner::after {
            right: 1.8%;
        }

        .hero h1 {
            max-width: 1050px;
            margin: 0;
            font-size: clamp(54px, 8.2vw, 106px);
            line-height: 1.08;
            letter-spacing: -5px;
            font-weight: 900;
        }

        .proposal {
            margin: clamp(30px, 5vh, 55px) 0 0;
            font-size: clamp(28px, 4.1vw, 54px);
            line-height: 1.1;
            font-weight: 800;
        }

        .footer-line {
            position: absolute;
            z-index: 3;
            left: 0;
            bottom: 1.25%;
            width: 100%;
            min-height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #252525;
            color: #ffffff;
            font-size: clamp(15px, 2vw, 25px);
            font-weight: 800;
            text-align: center;
            padding: 12px 20px;
        }

        .footer-line::before,
        .footer-line::after {
            content: "";
            position: absolute;
            bottom: 100%;
            width: 28%;
            height: 55px;
            background: var(--gold);
            clip-path: polygon(0 0, 100% 0, 100% 25%, 75% 100%, 0 100%);
        }

        .footer-line::before {
            left: 0;
        }

        .footer-line::after {
            right: 0;
            transform: scaleX(-1);
        }

        @media (max-width: 700px) {
            .homepage-menu {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 12px 16px;
                flex-direction: row;
                align-items: center;
                gap: 8px;
            }

            .homepage-menu h2 {
                flex: 1;
                margin: 0;
                text-align: left;
            }

            .homepage-menu a {
                margin: 0;
            }

            .hero {
                min-height: calc(100vh - 64px);
                padding: 80px 16px 100px;
            }

            .title-banner {
                min-width: 88vw;
                padding-inline: 20px;
            }

            .hero h1 {
                letter-spacing: -2px;
            }

            .footer-line {
                min-height: 72px;
            }
        }
    </style>
</head>
<body>
<div class="homepage">
    <aside class="homepage-menu">
        <h2>Selangor Public Feedback</h2>
        <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="homepage-menu-button">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Admin login</a>
        @endauth
    </aside>

    <div class="top-band" aria-hidden="true"></div>

    <main class="hero">
        <div class="title-banner">Selangor Public Feedback</div>

        <h1>Selangor Sentiment<br>Analysis Mockup</h1>

        <p class="proposal">Proposal by BT05</p>
    </main>

    <div class="footer-line">
        These mockups show selected screens, may vary with the final product
    </div>

    <div class="bottom-band" aria-hidden="true"></div>
</div>
</body>
</html>
