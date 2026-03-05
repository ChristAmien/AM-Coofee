<?php

// configuration for call base de données
$host = 'localhost';
$dbname = 'amcoffee';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    // Connexion à la base de données
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $username,
        $password,
        $options
    );
    
    // Vérifier si le formulaire a été soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Récupérer et nettoyer les données du formulaire
        $nom = trim($_POST['Name'] ?? '');
        $prenom = trim($_POST['surname'] ?? '');
        $email = trim($_POST['Email'] ?? '');
        $telephone = trim($_POST['number'] ?? '');
        $mot_de_passe = $_POST['password'] ?? '';
        
        // Validation des données
        $erreurs = [];
        
        if (empty($nom)) {
            $erreurs[] = "Le nom est requis";
        }
        
        if (empty($prenom)) {
            $erreurs[] = "Le prénom est requis";
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Un email valide est requis";
        }
        
        if (empty($telephone)) {
            $erreurs[] = "Le numéro de téléphone est requis";
        }
        
        if (empty($mot_de_passe) || strlen($mot_de_passe) < 6) {
            $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères";
        }
        
        // Si pas d'erreurs, insérer dans la base de données
        if (empty($erreurs)) {
            
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id_compte FROM compte WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $erreurs[] = "Cet email est déjà utilisé";
            } else {
                // Hacher le mot de passe
                $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                
                // Préparer la requête d'insertion
                $stmt = $pdo->prepare("INSERT INTO compte (nom, prenom, email, mot_de_passe, telephone) VALUES (?, ?, ?, ?, ?)");
                
                // Exécuter l'insertion
                if ($stmt->execute([$nom, $prenom, $email, $mot_de_passe_hash, $telephone])) {
                    // Succès - Redirection vers la page principale
                    echo "<!DOCTYPE html>
                    <html lang='fr'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Compte créé !</title>
                        <style>
                            body {
                                font-family: 'Poppins', sans-serif;
                                background-color: #faf4f5;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                min-height: 100vh;
                                margin: 0;
                            }
                            .success-container {
                                background: white;
                                padding: 40px;
                                border-radius: 8px;
                                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                max-width: 500px;
                                text-align: center;
                            }
                            h2 {
                                color: #3b141c;
                                margin-bottom: 20px;
                            }
                            .success-icon {
                                font-size: 60px;
                                color: #4caf50;
                                margin-bottom: 20px;
                            }
                            .message {
                                color: #666;
                                margin-bottom: 30px;
                                font-size: 16px;
                            }
                            .home-button {
                                display: inline-block;
                                padding: 12px 30px;
                                background: #3b141c;
                                color: white;
                                text-decoration: none;
                                border-radius: 30px;
                                transition: 0.3s ease;
                                font-weight: 500;
                            }
                            .home-button:hover {
                                background: #f3961c;
                                color: #3b141c;
                            }
                        </style>
                    </head>
                    <body>
                        <div class='success-container'>
                            <div class='success-icon'>✓</div>
                            <h2>Compte créé avec succès !</h2>
                            <p class='message'>Bienvenue chez Am'Coffee, <strong>$prenom $nom</strong> !<br>Votre compte a été créé avec succès.</p>
                            <a href='acceuil.html' class='home-button'>Retour à l'accueil</a>
                        </div>
                    </body>
                    </html>";
                    exit();
                } else {
                    $erreurs[] = "Erreur lors de la création du compte";
                }
            }
        }
        
        // Afficher les erreurs
        if (!empty($erreurs)) {
            echo "<!DOCTYPE html>
            <html lang='fr'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Erreur</title>
                <style>
                    body {
                        font-family: 'Poppins', sans-serif;
                        background-color: #faf4f5;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        margin: 0;
                    }
                    .error-container {
                        background: white;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        max-width: 500px;
                    }
                    h2 {
                        color: #3b141c;
                        margin-bottom: 20px;
                    }
                    .error-list {
                        color: #d32f2f;
                        margin-bottom: 20px;
                    }
                    .error-list li {
                        margin: 10px 0;
                        list-style: none;
                    }
                    .back-button {
                        display: inline-block;
                        padding: 10px 25px;
                        background: #3b141c;
                        color: white;
                        text-decoration: none;
                        border-radius: 30px;
                        transition: 0.3s ease;
                    }
                    .back-button:hover {
                        background: #f3961c;
                        color: #3b141c;
                    }
                </style>
            </head>
            <body>
                <div class='error-container'>
                    <h2>Erreur lors de la création du compte</h2>
                    <ul class='error-list'>";
            
            foreach ($erreurs as $erreur) {
                echo "<li>• $erreur</li>";
            }
            
            echo "</ul>
                    <a href='index.html' class='back-button'>Retour au formulaire</a>
                </div>
            </body>
            </html>";
        }
    } else {
        // Si accès direct sans POST, rediriger vers la page principale
        header("Location: index.html");
        exit();
    }
    
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
