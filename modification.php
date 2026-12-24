<?php 
session_start();
require_once 'pdo.php';
if(!empty($_POST['departure_city'])){
    $departure_city = $_POST['departure_city'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE  trips SET departure_city = '$departure_city' WHERE driver_id = '$id'");
    header('Location:page.php');
    exit;
}
 if(!empty($_POST['arrival_city'])){
    $arrival_city = $_POST['arrival_city'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE  trips SET arrival_city = '$arrival_city' WHERE driver_id = '$id'");
    header('Location:page.php');
    exit;   
}
if(!empty($_POST['trip_date'])){
    $trip_date = $_POST['trip_date'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE trips SET trip_date = '$trip_date' WHERE driver_id='$id'");
    header('Location:page.php');
    exit;
}
if(!empty($_POST['trip_time'])){
    $trip_time = $_POST['trip_time'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE trips SET trip_time = '$trip_time' WHERE drive_id='$id'");
}
if(!empty($_POST['price'])){
    $price = $_POST['price'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE trips SET price = '$price' WHERE drive_id='$id'");
    header("Location:page.php");
    exit;
}
if(!empty($_POST['available_seats'])){
    $available_seats = $_POST['available_seats'];
    $id = $_SESSION['user_id'];
    $pdo->query("UPDATE trips SET available_seats = '$available_seats' WHERE driver_id='$id'");
    header('Location:page.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo — Modifier un trajet</title>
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
            padding: 0.85rem 1.5rem;
            border: none;
            cursor: pointer;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 0.92rem;
            text-decoration: none;
            text-align: center;
            clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);
            transition: transform 0.2s, background 0.2s, color 0.2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-red { background: var(--f1-red); color: #fff !important; }
        .btn-red:hover { background: var(--f1-red-hover); }
        .btn-secondary { background: #1E293B; color: var(--text-muted) !important; }
        .btn-secondary:hover { background: #2A3A55; color: #fff !important; }
        .btn-nav { padding: 0.65rem 1.35rem; font-size: 0.88rem; }

        /* Centered Form */
        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 5%;
            width: 100%;
        }

        .form-card {
            width: 100%;
            max-width: 580px;
            background: var(--rb-card);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--rb-yellow);
            padding: 2.4rem 2.2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65);
        }

        .form-tag {
            display: inline-block;
            background: rgba(255, 215, 0, 0.12);
            border: 1px solid var(--rb-yellow);
            color: var(--rb-yellow);
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 0.25rem 0.8rem;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 0.9rem;
        }

        .form-card h1 {
            font-family: 'Chakra Petch', sans-serif;
            font-style: italic;
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }
        .form-card h1 span { color: var(--f1-red); }

        .subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 1.8rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group { margin-bottom: 1.3rem; }

        .form-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 0.45rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.85rem 1rem;
            background: var(--rb-navy);
            border: 1px solid var(--border-color);
            border-left: 3px solid transparent;
            color: var(--text-white);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--rb-yellow);
            border-left-color: var(--f1-red);
        }

        .form-group input::placeholder {
            color: #64748B;
        }

        /* Highlight Price & Seats */
        .input-highlight {
            position: relative;
        }
        .input-highlight input {
            border-color: rgba(255, 215, 0, 0.3);
            font-weight: 600;
            padding-right: 3.4rem;
        }
        .input-suffix {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Chakra Petch', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--rb-yellow);
            pointer-events: none;
            text-transform: uppercase;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 0.9rem;
            margin-top: 1.8rem;
        }

        .form-actions .btn { width: 100%; }

        footer {
            text-align: center;
            padding: 1.8rem 5%;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: auto;
        }

        @media (max-width: 540px) {
            .form-card { padding: 1.8rem 1.3rem; }
            .form-row,
            .form-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="page.php" class="logo">Covoit<span>Go</span><span class="f1-num">#1</span></a>
        <div class="nav-links">
            <a href="page.php">Trajets</a>
            <a href="index.php" class="btn btn-red btn-nav">Déconnexion</a>
        </div>
    </nav>

    <!-- Driver Form -->
    <main class="container">
        <section class="form-card">
            <div class="form-tag">Pole Position — Conducteur</div>
            <h1>MODIFIER un <span>trajet</span></h1>
            <p class="subtitle">modifier votre départ, le prix par place et le nombre de places disponibles.</p>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="departure_city">Ville de départ</label>
                        <input type="text" id="departure_city" name="departure_city" placeholder="ex: Safi">
                    </div>

                    <div class="form-group">
                        <label for="arrival_city">Ville d'arrivée</label>
                        <input type="text" id="arrival_city" name="arrival_city" placeholder="ex: Casablanca">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="trip_date">Date du trajet</label>
                        <input type="date" id="trip_date" name="trip_date">
                    </div>

                    <div class="form-group">
                        <label for="trip_time">Heure de départ</label>
                        <input type="time" id="trip_time" name="trip_time">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix par place</label>
                        <div class="input-highlight">
                            <input type="number" id="price" name="price" min="1" step="0.01" placeholder="ex: 120">
                            <span class="input-suffix">DH</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="available_seats">Nombre de places</label>
                        <div class="input-highlight">
                            <input type="number" id="available_seats" name="available_seats" min="1" max="8" placeholder="ex: 3">
                            <span class="input-suffix">Places</span>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="page.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-red">MODIFIER le trajet</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        © 2026 CovoitGo — YouCode Safi | F1 Edition #1
    </footer>

</body>
</html>
