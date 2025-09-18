<?php
require_once 'config/database.php';

// Fonctions d'authentification
function registerUser($fullName, $email, $password, $role = 'student') {
    $pdo = getDB();
    
    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
    }
    
    // Hasher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insérer l'utilisateur
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt->execute([$fullName, $email, $hashedPassword, $role])) {
        return ['success' => true, 'message' => 'Inscription réussie'];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
}

function loginUser($email, $password) {
    $pdo = getDB();
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Démarrer la session et stocker les informations utilisateur
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        return ['success' => true, 'user' => $user];
    }
    
    return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
}

function getUserById($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['user_role'] !== $role && $_SESSION['user_role'] !== 'admin') {
        header('Location: index.php');
        exit();
    }
}

// Fonctions pour les cours
function getAllCourses($category = null, $level = null) {
    $pdo = getDB();
    
    $sql = "SELECT * FROM courses WHERE 1=1";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    if ($level) {
        $sql .= " AND level = ?";
        $params[] = $level;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getCourseById($courseId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    return $stmt->fetch();
}

function getRecentCourses($limit = 6) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM courses ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getEnrolledCoursesCount($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM user_courses WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'];
}

function getEnrolledCourses($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT c.*, uc.progress_percentage, uc.enrolled_at 
        FROM courses c 
        JOIN user_courses uc ON c.id = uc.course_id 
        WHERE uc.user_id = ? 
        ORDER BY uc.enrolled_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getCompletedCoursesCount($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM user_courses WHERE user_id = ? AND progress_percentage = 100");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'];
}

function getOverallProgress($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT AVG(progress_percentage) as avg_progress FROM user_courses WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return round($result['avg_progress'] ?: 0);
}

function getCertificatesCount($userId) {
    // Simulation - à remplacer par une vraie logique
    return rand(0, 3);
}

function getCurrentCourses($userId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT c.*, uc.progress_percentage 
        FROM courses c 
        JOIN user_courses uc ON c.id = uc.course_id 
        WHERE uc.user_id = ? AND uc.progress_percentage < 100
        ORDER BY uc.enrolled_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getRecentActivity($userId, $limit = 10) {
    // Simulation - à remplacer par une vraie logique
    $activities = [
        ['icon' => 'book', 'description' => 'A terminé le module "Introduction aux algorithmes"', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
        ['icon' => 'video', 'description' => 'A regardé la vidéo "Machine Learning Basics"', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
        ['icon' => 'check', 'description' => 'A passé le quiz "Systèmes embarqués"', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['icon' => 'comment', 'description' => 'A posté dans le forum', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['icon' => 'download', 'description' => 'A téléchargé "Guide Python IA"', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
    ];
    
    return array_slice($activities, 0, $limit);
}

function getUnreadNotifications($userId, $limit = 5) {
    // Simulation - à remplacer par une vraie logique
    $notifications = [
        ['title' => 'Nouveau cours disponible', 'message' => 'Le cours "Deep Learning Avancé" est maintenant disponible', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
        ['title' => 'Rappel de cours', 'message' => 'N\'oubliez pas de continuer votre cours "Machine Learning"', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['title' => 'Nouvelle ressource', 'message' => 'Une nouvelle ressource a été ajoutée à votre cours', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))],
    ];
    
    return array_slice($notifications, 0, $limit);
}

// Fonctions pour les ressources
function getAllResources($type = null, $category = null) {
    $pdo = getDB();
    
    $sql = "SELECT * FROM resources WHERE 1=1";
    $params = [];
    
    if ($type) {
        $sql .= " AND type = ?";
        $params[] = $type;
    }
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY upload_date DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getResourceById($resourceId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM resources WHERE id = ?");
    $stmt->execute([$resourceId]);
    return $stmt->fetch();
}

function getResourcesCount() {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM resources");
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['count'];
}

// Fonctions utilitaires
function getStudyHours($userId) {
    // Simulation - à remplacer par une vraie logique
    return rand(10, 50);
}

function getActiveStudentsCount() {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student' AND last_login > DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['count'] ?: rand(50, 200);
}

function getCategoryIcon($category) {
    $icons = [
        'embedded-systems' => '🔧',
        'artificial-intelligence' => '🤖',
        'machine-learning' => '📊',
        'deep-learning' => '🧠',
        'software-engineering' => '💻'
    ];
    return $icons[$category] ?? '📚';
}

function getLevelColor($level) {
    $colors = [
        'beginner' => 'bg-green-100 text-green-800',
        'intermediate' => 'bg-yellow-100 text-yellow-800',
        'advanced' => 'bg-red-100 text-red-800'
    ];
    return $colors[$level] ?? 'bg-gray-100 text-gray-800';
}

function getLevelLabel($level) {
    $labels = [
        'beginner' => 'Débutant',
        'intermediate' => 'Intermédiaire',
        'advanced' => 'Avancé'
    ];
    return $labels[$level] ?? 'Inconnu';
}

function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// Fonctions pour les messages flash
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Fonctions pour la pagination
function paginate($query, $params = [], $page = 1, $perPage = 10) {
    $pdo = getDB();
    
    // Compter le total
    $countSql = "SELECT COUNT(*) as total FROM ($query) as subquery";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];
    
    // Calculer les limites
    $offset = ($page - 1) * $perPage;
    $totalPages = ceil($total / $perPage);
    
    // Récupérer les données
    $dataSql = $query . " LIMIT $perPage OFFSET $offset";
    $dataStmt = $pdo->prepare($dataSql);
    $dataStmt->execute($params);
    $data = $dataStmt->fetchAll();
    
    return [
        'data' => $data,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages,
        'hasNext' => $page < $totalPages,
        'hasPrev' => $page > 1
    ];
}
?>
