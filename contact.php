<?php
session_start();
require_once 'config.php';
require_once 'db.php';
require_once 'includes/functions.php';

// Générer un token CSRF pour sécuriser le formulaire
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artist_name = trim($_POST['artist_name'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    // Vérification CSRF
    if ($csrf_token !== $_SESSION['csrf_token']) {
        die("Erreur de sécurité. Réessayez.");
    }

    // Vérification des champs obligatoires
    if (empty($artist_name) || empty($message)) {
        $error_msg = "Veuillez remplir tous les champs obligatoires.";
    } else {
        // Traitement du fichier uploadé
        if (isset($_FILES['demo_file']) && $_FILES['demo_file']['error'] === 0) {
            $file = $_FILES['demo_file'];
            $allowed_extensions = ['mp3', 'wav'];
            $max_file_size = 50 * 1024 * 1024; // Limite : 50MB

            // Vérifie la taille et l'extension du fichier
            if ($file['size'] > $max_file_size) {
                $error_msg = "Le fichier est trop volumineux. Maximum : 50MB.";
            } elseif (!validateFileExtension($file['name'], $allowed_extensions)) {
                $error_msg = "Le format du fichier n'est pas supporté. Formats acceptés : MP3, WAV.";
            } else {
                $uploadDir = __DIR__ . '/assets/uploads/demos/';
                $fileName = uniqid('demo_', true) . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
                $uploadPath = $uploadDir . $fileName;

                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    // Sauvegarder dans la base de données
                    $stmt = $conn->prepare("INSERT INTO messages (artist_name, message, demo_file) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $artist_name, $message, $fileName);

                    if ($stmt->execute()) {
                        $success_msg = "Votre démo a été envoyée avec succès !";
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Regénérer le token CSRF
                    } else {
                        $error_msg = "Erreur lors de l'enregistrement des données.";
                    }
                } else {
                    $error_msg = "Erreur lors de l'upload du fichier.";
                }
            }
        } else {
            $error_msg = "Vous devez envoyer un fichier audio (MP3 ou WAV).";
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

    <div class="form-container">
        <h1>Soumettez votre track</h1>

        <?php if (isset($error_msg)): ?>
            <p style="color: red;"><?php echo $error_msg; ?></p>
        <?php elseif (isset($success_msg)): ?>
            <p style="color: green;"><?php echo $success_msg; ?></p>
        <?php endif; ?>

        <form action="contact.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <label for="artist_name">Nom de l'artiste *</label>
            <input type="text" name="artist_name" id="artist_name" required>

            <label for="message">Votre message *</label>
            <textarea name="message" id="message" rows="5" required></textarea>

            <label for="demo_file">Fichier audio (.mp3 ou .wav) *</label>
            <input type="file" name="demo_file" id="demo_file" accept=".mp3,.wav" required>

            <button type="submit">Envoyer</button>
        </form>
    </div>

<?php require_once 'includes/footer.php'; ?>