<!-- header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DALIPUGA CLEANUP WASTE MANAGEMENT TRACKING SYSTEM</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, #2e7d32 0%, #43a047 50%, #66bb6a 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff !important;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-logo {
            width: 40px;
            height: 40px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.95) !important;
            font-weight: 500;
            padding: 8px 20px !important;
            margin: 0 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #fff !important;
            transform: translateY(-2px);
        }
        
        .navbar-nav .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: #fff !important;
        }
        
        .navbar-toggler {
            border: 2px solid rgba(255,255,255,0.5);
            padding: 8px 12px;
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.3);
        }
        
        .navbar-toggler-icon {
            filter: invert(1);
        }
        
        body {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            position: relative;
        }
        
        #recycle-bg {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 400px;
            height: 400px;
            z-index: -1;
            transform: translate(-50%, -50%);
            opacity: 0.08;
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1rem;
            }
            
            .navbar-logo {
                width: 32px;
                height: 32px;
            }
            
            .navbar-nav {
                padding-top: 15px;
            }
            
            .navbar-nav .nav-link {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/index.php">
            <img src="https://cdn-icons-png.flaticon.com/512/616/616494.png" alt="Logo" class="navbar-logo">
            <span>DALIPUGA CLEANUP SYSTEM</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php">🏠 Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/uploads/resident.php">👥 Residents</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/uploads/waste_tracking.php">🗑️ Waste Tracking</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/uploads/reports.php">📊 Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/uploads/admin.php">👨‍💼 Admins</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<img id="recycle-bg" src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7b/Recycling_symbol.svg/2116px-Recycling_symbol.svg.png" alt="Recycle Logo">

<script>
let angle = 0;
const logo = document.getElementById('recycle-bg');
setInterval(() => {
    angle += 0.5;
    logo.style.transform = `translate(-50%, -50%) rotate(${angle}deg)`;
}, 30);
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
