<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMA HABATA – Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .poppins-semibold {
            font-family: "Poppins", sans-serif;
            font-weight: 600;
            font-style: normal;
        }

        /* konten*/
        .content {
            z-index: 1;
            position: relative;
            flex: 1;
            padding: 28px;
        }

        /* header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        /* calendar */
        .calendar-table th {
            font-family: "Poppins", sans-serif;
            background-color: #fff;
            font-size: 13px;
            border-bottom: 2px solid #000;
        }

        .calendar-table td {
            height: 80px;
            width: 14.28%;
            vertical-align: top;
            font-weight: bold;
            position: relative;
            padding: 5px;
        }

        .event-tag {
            font-size: 12px;
            padding: 3px;
            margin-top: 3px;
            border-radius: 5px;
            color: white;
            background-color: #225c92ff;
            text-align: center;

        }

        .event-tag:hover {
            transition: all 0.4s ease;
            transform: scale(1.1);
            filter: drop-shadow(0 12px 25px rgba(255, 255, 255, 0.35));
        }

        /*UNTUK ANIMASI TAG*/
        @keyframes slideFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .spinner-grow {
            margin-left: 100px;
            position: absolute;
            opacity: 0.85;
            animation:
                spinner-grow 0.75s linear infinite,
                pulseGlow 1.8s ease-in-out infinite;
        }

        /*ANIMASI SPINNERS*/
        @keyframes pulseGlow {
            0% {
                transform: scale(0.9);
                filter: drop-shadow(0 0 0 rgba(0, 0, 0, 0));
                opacity: 0.6;
            }

            50% {
                transform: scale(1.15);
                filter: drop-shadow(0 0 10px currentColor);
                opacity: 1;
            }

            100% {
                transform: scale(0.9);
                filter: drop-shadow(0 0 0 rgba(0, 0, 0, 0));
                opacity: 0.6;
            }
        }

        .tag-yellow {
            color: #f6c23e;
        }

        .tag-success {
            color: #27c507ff;
        }

        /* event badge */
        .event {
            margin-top: 6px;
            padding: 4px 8px;
            background: var(--accent);
            color: #fff;
            border-radius: 8px;
            font-size: 11px;
            display: inline-block;
        }


        .kartu {
            padding-left: 300px;
            width: 90%;
            display: flex;
            gap: 80px;
        }

        .card1:hover{
            transform: translateY(-8px); /* efek melayang saat hover */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .card2:hover{
            transform: translateY(-8px); /* efek melayang saat hover */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        @keyframes cardReveal {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /*CARD1*/
        .card1 {
            box-shadow: 4px 4px 6px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card1 input {
            border: none;
            background: transparent;
            cursor: default;
            padding-top: 10px;
        }

        .card1 input:focus {
            outline: none;
        }

        .btn-detail a {
            background-color: #16d33fff;
            padding: 5px 25px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: small;
            margin: 50px;

        }

        .btn-qr a {
            background: #000000b4;
            padding: 5px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: small;
            margin-top: 10px;
        }

        .tombol button {
            border: none;
            background: transparent;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tombol a:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .tombol button:focus {
            outline: none;
        }

        /*CARD2*/
        .card2 {
            box-shadow: 4px 4px 6px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card2 input {
            border: none;
            background: transparent;
            cursor: default;
            padding-top: 10px;
        }

        .card2 input:focus {
            outline: none;
        }

        /*------------- */
        /* responsiv layar*/
        @media(max-width:900px) {
            .sidebar {
                width: 220px
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <?php
        include('sidebar.php');
        ?>
        <!--KALENDER-->
        <main class="content">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">JANUARI 2026</h4>
                <i class="bi bi-gear fs-4 text-muted" style="cursor: pointer;"></i>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="table-responsive">
                    <table class="table table-bordered calendar-table mb-0">
                        <thead>
                            <tr class="text-center">
                                <th>SUN</th>
                                <th>MON</th>
                                <th>TUE</th>
                                <th>WED</th>
                                <th>THU</th>
                                <th>FRI</th>
                                <th>SAT</th>
                            </tr>
                        </thead>
                        <tbody id="calendar-body">
                        </tbody>
                    </table>
                </div>
        </main>
        </main>

    </div>
    
    <div class="kartu">
        <div class="card1">
            <div class="card">
                <div class="card-body">
                    <h4 class="fw-bold">Rapat Mendatang</h4>
                    <form action="">
                        <label for="">Judul:
                            <input type="text" readonly>
                        </label>
                        <label for="">Waktu:
                            <input type="text" readonly>
                        </label>
                        <label for="">Ruangan:
                            <input type="text" readonly>
                        </label>
                    </form>
                    <div class="tombol">
                        <button class="btn btn-detail"><a href="#">Lihat Detail</a></button>
                        <button class="btn btn-qr"><a href="#">Qr-Absen</a></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card2">
            <div class="card">
                <div class="card-body">
                    <h4 class="fw-bold">Undangan Terbaru</h4>
                    <form action="">
                        <label for="">Judul:
                            <input type="text" readonly>
                        </label>
                        <label for="">Waktu:
                            <input type="text" readonly>
                        </label>
                        <label for="">Ruangan:
                            <input type="text" readonly>
                        </label>
                    </form>
                    <div class="progress mt-3" role="progressbar" aria-label="" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 50%">Menunggu Konfirmasi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        /* KALENDER */
        function generateCalendar2026(month) {
            const calendarBody = document.getElementById('calendar-body');
            const firstDay = new Date(2026, month, 1).getDay();
            const daysInMonth = new Date(2026, month + 1, 0).getDate();

            let date = 1;
            let html = "";

            for (let i = 0; i < 6; i++) {
                html += "<tr>";
                for (let j = 0; j < 7; j++) {
                    if (i === 0 && j < firstDay) {
                        html += "<td></td>";
                    } else if (date > daysInMonth) {
                        html += "<td></td>";
                    } else {
                        let event = "";

                        if (date === 28 && month === 0) { // 28 Januari
                            event = `<div class="spinner-grow spinner-grow-sm tag-yellow" role="status">
                                    <span class="visually-hidden"></span>
                                    </div>
                                    <div class="event-tag">Rapat Evaluasi</div>`;
                        }
                        if (date === 12 && month === 0) { // 12 Januari
                            event = `<div class="spinner-grow spinner-grow-sm tag-success" role="status">
                                    <span class="visually-hidden"></span>
                                    </div>
                                    <div class="event-tag">Rapat Sensus</div>`;
                        }

                        html += `<td>${date}${event}</td>`;
                        date++;
                    }
                }
                html += "</tr>";
                if (date > daysInMonth) break;
            }
            calendarBody.innerHTML = html;
        }

        // Jalankan untuk Januari (0)
        generateCalendar2026(0);
    </script>
    <?php
    include('footer.php');
    ?>
</body>
</html>