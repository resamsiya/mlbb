<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>O N I C</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            background: #131334ff;
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        /* ================== WRAPPER ================== */
        .wrapper {
            max-width: 1100px;
            margin: 50px auto;
            padding: 25px;
            background: rgba(116, 43, 136, 0.04);
            border: 1px solid rgba(123, 79, 255, 0.25);
            border-radius: 25px;
            backdrop-filter: blur(18px);
            position: relative;
            box-shadow: 0 0 25px rgba(128, 56, 255, 0.28);
        }

        /* Glow garis pinggir */
        .wrapper::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 25px;
            padding: 2px;
            background: linear-gradient(135deg, #a56bff, #5e38ff, #2b9eff);
            -webkit-mask:
                linear-gradient(#000 0 0) content-box,
                linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0.48;
        }

        /* ================== PHOTO PANEL ================== */
        .photo-box {
            width: 100%;
            height: 370px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(146, 101, 255, 0.25);
            border-radius: 18px;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c9b6ff;
            margin-bottom: 35px;
            position: relative;
        }

        .photo-box::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 18px;
            pointer-events: none;
            box-shadow: inset 0 0 25px rgba(141, 86, 255, 0.25);
        }

        /* ================== TITLE STYLE (persis seperti gambar) ================== */
        .section-title {
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
            letter-spacing: 1px;
            color: #e3d7ff;
            position: relative;
        }

        .section-title::before,
        .section-title::after {
            content: "";
            position: absolute;
            height: 2px;
            width: 40%;
            top: 50%;
            background: linear-gradient(90deg, transparent, #966dff, transparent);
        }

        .section-title::before {
            left: -5%;
        }

        .section-title::after {
            right: -5%;
        }

        /* ================== SUBTITLE ================== */
        .subtitle {
            text-align: center;
            margin-top: -5px;
            margin-bottom: 25px;
            color: #a88fff;
            font-weight: 400;
            font-size: 14px;
            position: center;
        }

        /* ================== CONTENT BOX ================== */
        .content-box {
            background: rgba(255, 255, 255, 0.03);
            padding: 25px;
            border-radius: 18px;
            border: 1px solid rgba(136, 92, 255, 0.22);
            backdrop-filter: blur(12px);
            box-shadow: inset 0 0 18px rgba(129, 82, 255, 0.18);
        }

        .content-box h3 {
            margin: 0;
            color: #d2c1ff;
            font-size: 22px;
            margin-bottom: 18px;
            text-align: center;
        }

        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 16px;
            color: #c2b4ff;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item strong {
            color: #ffffff;
            font-weight: 600;
        }

        /* foto player */
        .player-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .player-info {
            max-width: 70%;
            color: #c2b4ff;
        }

        .player-photo {
            width: 85px;
            height: 85px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(147, 92, 255, 0.4);
            box-shadow: 0 0 15px rgba(150, 80, 255, 0.3);
            flex-shrink: 0;
        }

        .player-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }


        /* layout kiri kanan */
        .layout {
            display: flex;
            gap: 25px;
            margin-top: 25px;
        }

        /* kiri = foto + roster */
        .left-side {
            width: 65%;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* kanan = history */
        .right-side {
            width: 35%;
        }

        /* history box */
        .history-box {
            background: rgba(45, 6, 67, 0.03);
            padding: 25px;
            border-radius: 18px;
            border: 1px solid rgba(136, 92, 255, 0.22);
            backdrop-filter: blur(12px);
            box-shadow: inset 0 0 18px rgba(103, 61, 218, 0.18);
        }

        .history-box h3 {
            text-align: center;
            margin-bottom: 18px;
            font-size: 22px;
            color: #d2c1ff;
        }

        .history-box ul {
            list-style: none;
            padding: 0;
        }

        .history-box li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #cdbdff;
            font-size: 16px;
        }

        .history-box li:last-child {
            border-bottom: none;
        }
        
    </style>
</head>

<body>

    <div class="wrapper">

        <h2 class="section-title">O N I C</h2>
        <p class="subtitle">MPL INDONESIA • SANG RAJA</p>

        <div class="layout">

            <!-- KIRI -->
            <div class="left-side">
                <div class="photo-box">
                    Tempat Foto Team ONIC / Skylar (HD)
                </div>

                <div class="content-box">
                    <h3>ONIC ESPORTS — MPL ID ROSTER</h3>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>Skylar</strong> — Gold Laner<br>
                            <span style="color:#a88fff;">IGN:</span> Skylar<br>
                            <span style="color:#a88fff;">Hero Andalan:</span> Bruno, Beatrix, Brody
                        </div>
                        <div class="player-photo">
                            <img src="../images/skylar.jpeg" alt="Skylar">
                        </div>
                    </div>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>Kairi</strong> — Jungler<br>
                            <span style="color:#a88fff;">IGN:</span> Kairi<br>
                            <span style="color:#a88fff;">Hero Andalan:</span> Ling, Fanny, Hayabusa
                        </div>
                        <div class="player-photo">
                            <img src="../images/kairi.jpeg" alt="Kairi">
                        </div>
                    </div>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>SANZ</strong> — Midlaner<br>
                            <span style="color:#a88fff;">IGN:</span> SANZ<br>
                            <span style="color:#a88fff;">Hero Andalan:</span> Yve, Pharsa, Valentina
                        </div>
                        <div class="player-photo">
                            <img src="../images/sanz.jpeg" alt="Sanz">
                        </div>
                    </div>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>Butsss</strong> — EXP Laner<br>
                            <span style="color:#a88fff;">IGN:</span> Butsss<br>
                            <span style="color:#a88fff;">Hero Andalan:</span> Yu Zhong, Lapu-lapu, Thamuz
                        </div>
                        <div class="player-photo">
                            <img src="../images/buts.jpeg" alt="Butsss">
                        </div>
                    </div>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>Kiboy</strong> — Roamer<br>
                            <span style="color:#a88fff;">IGN:</span> Kiboy<br>
                            <span style="color:#a88fff;">Hero Andalan:</span> Lolita, Grock, Atlas
                        </div>
                        <div class="player-photo">
                            <img src="../images/kiboy.jpeg" alt="Kiboy">
                        </div>
                    </div>

                    <div class="player-card">
                        <div class="player-info">
                            <strong>Coach:</strong> Yeb<br>
                            <span style="color:#a88fff;">IGN:</span> Coach Yeb
                        </div>
                        <div class="player-photo">
                            <img src="../images/coach.jpeg" alt="Coach Yeb">
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN -->
            <div class="right-side">
                <div class="history-box">
                    <h3>History Kemenangan ONIC</h3>
                    <ul>
                        <li>MPL ID S8 — Champion</li>
                        <li>MPL ID S10 — Champion</li>
                        <li>MPL ID S11 — Champion</li>
                        <li>MPL ID S12 — Champion</li>
                        <li>MPLI 2023 — Champion</li>
                    </ul>
                </div>
            </div>

        </div>


    </div>

</body>

</html>