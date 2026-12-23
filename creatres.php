<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier un trajet — CovoitGo F1 Edition</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,500;0,700;1,700&family=Outfit:wght@400;600;800&display=swap');

        :root {
            --rb-navy: #0B1020;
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
                radial-gradient(circle at 85% 15%, rgba(225, 6, 0, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 15% 85%, rgba(255, 215, 0, 0.08) 0%, transparent 35%);
            color: var(--text-white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: rgba(11, 16, 32, 0.94);
            border-bottom: 3px solid var(--f1-red);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .nav-link:hover { color: var(--rb-yellow); }

        .form-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 5%;
        }

        .auth-card {
            width: 100%;
            max-width: 540px;
            background: var(--rb-card);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--rb-yellow);
            padding: 2.5rem 2.2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65);
        }

        .auth-tag {
            display: inline-block;
            background: rgba(255, 215, 0, 0.12);
            border: 1px solid var(--rb-yellow);
            color: var(--rb-yellow);
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.2rem 0.75rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 0.9rem;
        }

        .auth-card h2 {
            font-family: 'Chakra Petch', sans-serif;
            font-style: italic;
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }

        .auth-card p.subtitle {
            color: var(--text-muted);
            font-size: 0.92rem;
            margin-bottom: 1.8rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.45rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .form-group input {
            width: 100%;
            padding: 0.85rem 1rem;
            background: var(--rb-navy);
            border: 1px solid var(--border-color);
            border-left: 3px solid transparent;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--rb-yellow);
            border-left-color: var(--f1-red);
        }

        .btn-red {
            width: 100%;
            padding: 0.9rem;
            border: none;
            cursor: pointer;
            background: var(--f1-red);
            color: #fff;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 700;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1rem;
            clip-path: polygon(10px 0, 100% 0, calc(100% - 10px) 100%, 0 100%);
            transition: transform 0.2s, background 0.2s;
            margin-top: 0.5rem;
        }

        .btn-red:hover {
            background: var(--f1-red-hover);
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="page.php" class="logo">Covoit<span>Go</span><span class="f1-num">#1</span></a>
        <a href="page.php" class="nav-link">← Retour aux trajets</a>
    </nav>

    <main class="form-container">
        <div class="auth-card">
            <div class="auth-tag">Pit Stop — Driver</div>
            <h2>Publier un trajet</h2>
            <p class="subtitle">Ajoutez un nouveau trajet pour partager vos frais de route.</p>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="departure_city">Ville de départ</label>
                        <input type="text" id="departure_city" name="departure_city" placeholder="Ex: Safi" required>
                    </div>
                    <div class="form-group">
                        <label for="arrival_city">Ville d'arrivée</label>
                        <input type="text" id="arrival_city" name="arrival_city" placeholder="Ex: Casablanca" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="trip_date">Date du trajet</label>
                        <input type="date" id="trip_date" name="trip_date" required>
                    </div>
                    <div class="form-group">
                        <label for="trip_time">Heure de départ</label>
                        <input type="time" id="trip_time" name="trip_time" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix par place (DH)</label>
                        <input type="number" id="price" name="price" min="1" placeholder="Ex: 80" required>
                    </div>
                    <div class="form-group">
                        <label for="available_seats">Places disponibles</label>
                        <input type="number" id="available_seats" name="available_seats" min="1" max="8" placeholder="Ex: 3" required>
                    </div>
                </div>

                <button type="submit" class="btn-red">Publier le trajet</button>
            </form>
        </div>
    </main>

</body>
</html>