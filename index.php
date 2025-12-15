<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$db_host = '203.0.113.10';  // MySQL server IP
$db_user = 'client_read';   // MySQL username
$db_pass = 'read123';       // MySQL password
$db_name = 'entreprise';    // Database name
$db_port = 3306;            // MySQL port

// Initialize variables
$conn = null;
$result = null;
$connection_error = null;

// Create connection
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    
    // Check connection
    if ($conn->connect_error) {
        $connection_error = $conn->connect_error;
    } else {
        // Set charset to UTF-8
        $conn->set_charset("utf8mb4");
        
        // Query to fetch data from employees table
        $sql = "SELECT id, NOM, poste, salaire FROM eployes ORDER BY id DESC";
        $result = $conn->query($sql);
    }
} catch (Exception $e) {
    $connection_error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSolutions SARL - Gestion des Employés</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
            animation: float 15s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-20px, 20px); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3), 0 0 1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            animation: slideUp 0.6s ease-out;
            backdrop-filter: blur(10px);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            letter-spacing: -1px;
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .content {
            padding: 40px;
            animation: fadeIn 0.8s ease-out 0.2s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .search-box {
            margin-bottom: 30px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 18px 50px 18px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: 'Inter', sans-serif;
        }

        .search-box input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 1.2rem;
        }

        .db-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e5e7eb 100%);
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 30px;
            border-left: 5px solid #6366f1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .db-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
        }

        .db-info h2 {
            color: #6366f1;
            margin-bottom: 15px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .db-info p {
            margin: 8px 0;
            color: #4b5563;
            font-size: 0.95rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .badge {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        th i {
            margin-right: 8px;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            font-size: 0.95rem;
        }

        tbody tr:hover {
            background: linear-gradient(90deg, #f9fafb 0%, #f3f4f6 100%);
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .employee-name {
            font-weight: 600;
            color: #1f2937;
        }

        .employee-id {
            font-weight: 600;
            color: #6366f1;
            background: rgba(99, 102, 241, 0.1);
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            font-size: 0.9rem;
        }

        .employee-poste {
            color: #059669;
            font-weight: 500;
            background: rgba(5, 150, 105, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
            font-size: 0.9rem;
        }

        .employee-salaire {
            font-weight: 700;
            color: #8b5cf6;
            font-size: 1.05rem;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-size: 1.1rem;
        }

        .error {
            background: linear-gradient(135deg, #fee 0%, #fdd 100%);
            color: #dc2626;
            padding: 20px 25px;
            border-radius: 12px;
            border-left: 5px solid #dc2626;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
        }

        .error i {
            font-size: 1.5rem;
        }

        .success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
            padding: 20px 25px;
            border-radius: 12px;
            border-left: 5px solid #10b981;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
            animation: slideInRight 0.5s ease-out;
        }

        .success i {
            font-size: 1.5rem;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            color: #1f2937;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 2px solid #f3f4f6;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
            border-color: #6366f1;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-card h3 {
            font-size: 2.8rem;
            margin-bottom: 8px;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-card p {
            font-size: 0.95rem;
            opacity: 0.7;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        footer {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            color: white;
            text-align: center;
            padding: 30px 20px;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer p {
            margin: 5px 0;
            opacity: 0.9;
        }

        footer i {
            color: #ec4899;
            margin: 0 5px;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px;
            }

            nav {
                padding: 1rem 2rem;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 12px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-rocket"></i> TechSolutions SARL</h1>
            <p class="subtitle"><i class="fas fa-users"></i> Système de Gestion des Employés</p>
        </header>

        <div class="content">
            <?php if ($connection_error): ?>
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Erreur de connexion:</strong> <?php echo htmlspecialchars($connection_error); ?>
                        <br><br>
                        <strong>Configuration actuelle:</strong><br>
                        Serveur: <?php echo htmlspecialchars($db_host); ?><br>
                        Base de données: <?php echo htmlspecialchars($db_name); ?><br>
                        <br>
                        <em>Veuillez vérifier vos identifiants de connexion dans le fichier index.php (lignes 7-11)</em>
                    </div>
                </div>
            <?php elseif ($conn): ?>
                <div class="success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Connexion réussie</strong> à la base de données: <strong><?php echo $db_name; ?></strong>
                    </div>
                </div>

                <div class="db-info">
                    <h2><i class="fas fa-database"></i> Informations de la Base de Données</h2>
                    <p><i class="fas fa-server"></i> <strong>Serveur:</strong> <?php echo $db_host; ?></p>
                    <p><i class="fas fa-database"></i> <strong>Base de données:</strong> <?php echo $db_name; ?></p>
                    <p><i class="fas fa-circle" style="color: #10b981;"></i> <strong>Statut:</strong> <span style="color: #10b981;">Actif</span></p>
                </div>

                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="stats">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                            <h3><?php echo $result->num_rows; ?></h3>
                            <p>Employés</p>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-table"></i></div>
                            <h3><?php echo $result->field_count; ?></h3>
                            <p>Colonnes</p>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-clock"></i></div>
                            <h3><?php echo date('H:i'); ?></h3>
                            <p><?php echo date('d/m/Y'); ?></p>
                        </div>
                    </div>

                    <!-- Search Box -->
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="🔍 Rechercher un employé..." onkeyup="searchTable()">
                        <i class="fas fa-search"></i>
                    </div>

                    <!-- Table Header -->
                    <div class="table-header">
                        <h2 class="table-title"><i class="fas fa-table"></i> Liste des Employés</h2>
                        <span class="badge"><i class="fas fa-users"></i> <?php echo $result->num_rows; ?> employés</span>
                    </div>

                    <div class="table-wrapper">
                        <table id="employeeTable">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Nom</th>
                                    <th><i class="fas fa-briefcase"></i> Poste</th>
                                    <th><i class="fas fa-money-bill-wave"></i> Salaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Display data rows with custom styling
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td><span class='employee-id'>#" . htmlspecialchars($row['id']) . "</span></td>";
                                    echo "<td><span class='employee-name'>" . htmlspecialchars($row['NOM']) . "</span></td>";
                                    echo "<td><span class='employee-poste'>" . htmlspecialchars($row['poste']) . "</span></td>";
                                    echo "<td><span class='employee-salaire'>" . number_format($row['salaire'], 2, ',', ' ') . " €</span></td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox" style="font-size: 3rem; color: #6366f1; margin-bottom: 15px;"></i>
                        <br>
                        <strong>Aucune donnée trouvée</strong>
                        <br>
                        Aucun employé n'est enregistré dans la base de données.
                        <br><br>
                        <?php if ($conn->error): ?>
                            <div class="error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div>
                                    <strong>Erreur de requête:</strong> <?php echo $conn->error; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <footer>
            <p><i class="fas fa-copyright"></i> <?php echo date('Y'); ?> TechSolutions SARL - Tous droits réservés</p>
            <p>Propulsé par <i class="fab fa-php"></i> PHP <?php echo phpversion(); ?> & <i class="fas fa-database"></i> MySQL</p>
        </footer>
    </div>

    <script>
        // Search functionality
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('employeeTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let txtValue = tr[i].textContent || tr[i].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = '';
                } else {
                    tr[i].style.display = 'none';
                }
            }
        }

        // Add animation on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        document.querySelectorAll('.stat-card').forEach((el) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>

<?php
// Close connection
if ($conn) {
    $conn->close();
}
?>
