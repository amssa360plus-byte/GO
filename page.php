<?php
session_start();
require_once 'pdo.php';
$user_id = $_SESSION['user_id'];

if (isset($_POST['delete'])) {
    $trip_id = $_POST['delete'];
    $pdo->query("DELETE FROM trips WHERE id = '$trip_id' AND driver_id = '$user_id'");
    header('Location: page.php');
    exit;
}

if (!empty($_POST['resvat'])) {
    $trip_id = $_POST['resvat'];
    $pdo->query("INSERT INTO reservations (trip_id, passenger_id, seats_reserved, statuss, created_at)
                 VALUES ('$trip_id', '$user_id', 1, 'en_attente', NOW())");
    $pdo->query("UPDATE trips SET available_seats = available_seats - 1 WHERE id = '$trip_id'");
    header('Location: page.php');
    exit;
}

if (!empty($_POST['allune'])) {
    $trip_id = $_POST['allune'];
    $pdo->query("DELETE FROM reservations WHERE trip_id = '$trip_id' AND passenger_id = '$user_id'");
    $pdo->query("UPDATE trips SET available_seats = available_seats + 1 WHERE id = '$trip_id'");
    header('Location: page.php');
    exit;
}

if (!empty($_POST['confirme'])) {
    $trip_id = $_POST['confirme'];
    $pdo->query("UPDATE reservations SET statuss = 'confirme' WHERE trip_id = '$trip_id' AND passenger_id = '$user_id'");
    header('Location: page.php');
    exit;
}
if(!empty($_POST['review'])){
    $id = $_SESSION['user_id'];
    header('Location: review.php');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo — F1 Edition</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,500;0,700;1,700&family=Outfit:wght@400;600;800&display=swap');

        :root {
            --rb-navy: #0B1020;
            --rb-navy-light: #131B36;
            --rb-card: #162040;
            --f1-red: #E10600;
            --f1-red-hover: #FF1E14;
            --rb-yellow: #FFD700;
            --text-white: #F8FAFC;
            --text-muted: #94A3B8;
            --border-color: rgba(255, 255, 255, 0.09);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--rb-navy);
            background-image:
                radial-gradient(circle at 85% 10%, rgba(225, 6, 0, 0.16) 0%, transparent 40%),
                radial-gradient(circle at 10% 80%, rgba(255, 215, 0, 0.08) 0%, transparent 35%);
            color: var(--text-white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background: rgba(11, 16, 32, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 3px solid var(--f1-red);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 1.9rem;
            font-weight: 700;
            font-style: italic;
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .logo span { color: var(--rb-yellow); }
        .logo .f1-num {
            background: var(--f1-red);
            color: #fff;
            font-size: 0.72rem;
            padding: 2px 7px;
            border-radius: 4px;
            margin-left: 6px;
            vertical-align: super;
            font-style: normal;
        }

        .nav-links { display: flex; gap: 1.2rem; align-items: center; }
        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: #fff; }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.65rem 1.35rem;
            border: none;
            cursor: pointer;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 0.9rem;
            text-decoration: none;
            clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);
            transition: transform 0.2s, background 0.2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-red { background: var(--f1-red); color: #fff !important; }
        .btn-red:hover { background: var(--f1-red-hover); }
        .btn-yellow { background: var(--rb-yellow); color: #0B1020 !important; }

        /* Hero */
        .hero { padding: 4rem 5% 5rem; text-align: center; }
        .hero-tag {
            display: inline-block;
            background: rgba(255, 215, 0, 0.12);
            border: 1px solid var(--rb-yellow);
            color: var(--rb-yellow);
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 0.3rem 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        .hero h1 {
            font-family: 'Chakra Petch', sans-serif;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-style: italic;
            font-weight: 700;
            text-transform: uppercase;
            line-height: 1.05;
            margin-bottom: 0.8rem;
        }
        .hero h1 span { color: var(--f1-red); }
        .hero p { color: var(--text-muted); font-size: 1.05rem; max-width: 600px; margin: 0 auto; }

        /* Search Bar */
        .search-box {
            max-width: 980px;
            margin: -2rem auto 3rem;
            background: var(--rb-navy-light);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--rb-yellow);
            padding: 1rem;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 0.8rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }
        .search-box input {
            background: var(--rb-navy);
            border: 1px solid var(--border-color);
            color: #fff;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            outline: none;
        }
        .search-box input:focus { border-color: var(--rb-yellow); }

        /* Container & Cards */
        .container { max-width: 1180px; margin: 0 auto 4rem; padding: 0 5%; flex: 1; width: 100%; }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.8rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.8rem;
        }
        .section-header h2 {
            font-family: 'Chakra Petch', sans-serif;
            font-style: italic;
            font-size: 1.6rem;
            text-transform: uppercase;
        }
        .badge-count {
            background: var(--f1-red);
            color: #fff;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            padding: 0.25rem 0.85rem;
            font-size: 0.85rem;
            clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%);
        }

        .trips-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 1.5rem; }
        .trip-card {
            background: var(--rb-card);
            border: 1px solid var(--border-color);
            border-top: 3px solid var(--rb-yellow);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.25s, border-color 0.25s;
        }
        .trip-card:hover {
            transform: translateY(-5px);
            border-top-color: var(--f1-red);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.45);
        }
        .trip-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.2rem; }
        .route { font-family: 'Chakra Petch', sans-serif; font-size: 1.2rem; font-weight: 700; font-style: italic; text-transform: uppercase; }
        .route .arrow { color: var(--f1-red); margin: 0 6px; }
        .price { font-family: 'Chakra Petch', sans-serif; font-size: 1.45rem; font-weight: 700; color: var(--rb-yellow); }
        .price span { font-size: 0.8rem; color: var(--text-muted); }

        .trip-meta { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.4rem; }
        .meta-pill {
            background: var(--rb-navy);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.3rem 0.7rem;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .trip-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }
        .driver { display: flex; align-items: center; gap: 0.7rem; }
        .avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--f1-red), #990400);
            color: #fff;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%);
        }
        .driver-name { font-weight: 700; font-size: 0.92rem; }
        .driver-role { font-size: 0.74rem; color: var(--rb-yellow); text-transform: uppercase; }

        footer {
            text-align: center;
            padding: 1.8rem 5%;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .search-box { grid-template-columns: 1fr; margin: -1.5rem 5% 2.5rem; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="page.php" class="logo">Covoit<span>Go</span><span class="f1-num">#1</span></a>
        <div class="nav-links">
            <a href="reservation.php">add Trajets</a>
            <a href="index.php" class="btn btn-red">déconnecter</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-tag">Fast • Reliable • Morocco</div>
        <h1>Partez en pole position avec <span>F1-CovoitGo</span></h1>
        <p>Trouvez un trajet rapide et économique entre Safi, Casablanca, Marrakech, Rabat et Agadir.</p>
    </section>

    <!-- Search Bar -->
    <form class="search-box" method="GET" action="page.php">
        <input type="text" name="departure" placeholder="Départ (ex: Safi)">
        <input type="text" name="arrival" placeholder="Arrivée (ex: Casablanca)">
        <input type="date" name="date">
        <button type="submit" class="btn btn-red">Rechercher</button>
    </form>

    <!-- Trips Grid -->
    <main class="container">
        <div class="section-header">
            <h2>Grille des trajets</h2>
            <?php
            $cheack = $pdo->query("SELECT * FROM trips WHERE driver_id = '$user_id'")->fetch();
            $cheack2 = $pdo->query("SELECT * FROM reservations
                INNER JOIN trips ON reservations.trip_id = trips.id
                WHERE passenger_id = '$user_id'")->fetch();

            if (!$cheack AND !$cheack2) {
                $countj = $pdo->query("SELECT COUNT(*) FROM trips")->fetchColumn();
                echo "<span class='badge-count'>trajet: $countj</span>";
            }
            ?>
        </div>

        <div class="trips-grid">
            <?php
            if ($cheack) {
                echo "<article class='trip-card'>
                    <div>
                        <div class='trip-top'>
                            <div class='route'>
                                {$cheack['departure_city']} <span class='arrow'>▸</span> {$cheack['arrival_city']}
                            </div>
                            <div class='price'>{$cheack['price']} <span>DH</span></div>
                        </div>
                        <div class='trip-meta'>
                            <span class='meta-pill'>📅 {$cheack['trip_date']}</span>
                            <span class='meta-pill'>🕒 {$cheack['trip_time']}</span>
                            <span class='meta-pill'>💺 {$cheack['available_seats']} places</span>
                        </div>
                    </div>
                    <form class='trip-footer' method='POST'>
                        <span class='btn btn-yellow'>Mon trajet</span>
                        <button type='submit' name='delete' value='{$cheack['id']}' class='btn btn-red'>DELETE</button>
                        <a href='modification.php?id={$cheack['id']}' class='btn btn-red'>modification</a>
                    </form>
                </article>";
            }
            else if ($cheack2) {
                echo "<article class='trip-card'>
                    <div>
                        <div class='trip-top'>
                            <div class='route'>
                                {$cheack2['departure_city']} <span class='arrow'>▸</span> {$cheack2['arrival_city']}
                            </div>
                            <div class='price'>{$cheack2['price']} <span>DH</span></div>
                        </div>
                        <div class='trip-meta'>
                            <span class='meta-pill'>📅 {$cheack2['trip_date']}</span>
                            <span class='meta-pill'>🕒 {$cheack2['trip_time']}</span>
                            <span class='meta-pill'>💺 {$cheack2['available_seats']} places</span>
                        </div>
                    </div>
                    <form class='trip-footer' method='POST'>
                        <span class='btn btn-yellow'>{$cheack2['statuss']}</span>
                        <button type='submit' name='allune' value='{$cheack2['trip_id']}' class='btn btn-red'>ALLUNE</button>
                        <button type='submit' name='confirme' value='{$cheack2['trip_id']}' class='btn btn-red'>CONFIRME</button>
                        <button type='submit' name='review' value='{$cheack2['trip_id']}' class='btn btn-red'>reviews</button>
                    </form>
                </article>";
            }
            else {
                $dep = $_GET['departure'] ?? '';
                 $arr = $_GET['arrival'] ?? '';
                $date = $_GET['date'] ?? '';
$trajet = $pdo->query("SELECT * FROM trips WHERE departure_city LIKE '%$dep%' AND arrival_city LIKE '%$arr%' AND trip_date LIKE '%$date%'")->fetchAll();;
                foreach ($trajet as $tu) {
                    echo "<article class='trip-card'>
                        <div>
                            <div class='trip-top'>
                                <div class='route'>
                                    {$tu['departure_city']} <span class='arrow'>▸</span> {$tu['arrival_city']}
                                </div>
                                <div class='price'>{$tu['price']} <span>DH</span></div>
                            </div>
                            <div class='trip-meta'>
                                <span class='meta-pill'>📅 {$tu['trip_date']}</span>
                                <span class='meta-pill'>🕒 {$tu['trip_time']}</span>
                                <span class='meta-pill'>💺 {$tu['available_seats']} places</span>
                            </div>
                        </div>  
                        <div class='trip-footer'>
                            <div class='driver'>
                                <div class='avatar'>P</div>
                                <div>
                                    <div class='driver-name'>Conducteur #{$tu['driver_id']}</div>
                                    <div class='driver-role'>Pilote / Conducteur</div>
                                </div>
                            </div>
                            <form method='POST'>
                                <button type='submit' name='resvat' value='{$tu['id']}' class='btn btn-yellow'>Réserver</button>
                            </form>
                        </div>
                    </article>";
                }
            }
            ?>
        </div>
    </main>

    <footer>
        © 2026 CovoitGo — YouCode Safi | F1 Edition #1
    </footer>

</body>
</html>