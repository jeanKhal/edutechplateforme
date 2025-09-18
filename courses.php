<?php
session_start();
require_once 'includes/functions.php';

// Récupérer les paramètres de filtrage
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : null;
$level = isset($_GET['level']) ? sanitizeInput($_GET['level']) : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;

// Récupérer les cours
$courses = getAllCourses($category, $level);

// Filtrer par recherche si nécessaire
if ($search) {
    $courses = array_filter($courses, function($course) use ($search) {
        return stripos($course['title'], $search) !== false || 
               stripos($course['description'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours - Edu Tech AI</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Cours Disponibles</h1>
                <p class="text-gray-600">Découvrez nos cours spécialisés en IA, systèmes embarqués et génie logiciel</p>
            </div>

            <!-- Filtres et recherche -->
            <div class="bg-white rounded-lg shadow-sm border p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Recherche -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Rechercher un cours
                        </label>
                        <input
                            type="text"
                            name="search"
                            placeholder="Rechercher par titre ou description..."
                            value="<?php echo htmlspecialchars($search ?? ''); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie
                        </label>
                        <select
                            name="category"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Toutes les catégories</option>
                            <option value="embedded-systems" <?php echo $category === 'embedded-systems' ? 'selected' : ''; ?>>Systèmes Embarqués</option>
                            <option value="artificial-intelligence" <?php echo $category === 'artificial-intelligence' ? 'selected' : ''; ?>>Intelligence Artificielle</option>
                            <option value="machine-learning" <?php echo $category === 'machine-learning' ? 'selected' : ''; ?>>Machine Learning</option>
                            <option value="deep-learning" <?php echo $category === 'deep-learning' ? 'selected' : ''; ?>>Deep Learning</option>
                            <option value="software-engineering" <?php echo $category === 'software-engineering' ? 'selected' : ''; ?>>Génie Logiciel</option>
                        </select>
                    </div>

                    <!-- Niveau -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Niveau
                        </label>
                        <select
                            name="level"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Tous les niveaux</option>
                            <option value="beginner" <?php echo $level === 'beginner' ? 'selected' : ''; ?>>Débutant</option>
                            <option value="intermediate" <?php echo $level === 'intermediate' ? 'selected' : ''; ?>>Intermédiaire</option>
                            <option value="advanced" <?php echo $level === 'advanced' ? 'selected' : ''; ?>>Avancé</option>
                        </select>
                    </div>
                </form>
            </div>

            <!-- Résultats -->
            <div class="mb-4">
                <p class="text-gray-600">
                    <?php echo count($courses); ?> cours trouvé<?php echo count($courses) !== 1 ? 's' : ''; ?>
                </p>
            </div>

            <!-- Grille des cours -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($courses as $course): ?>
                <div class="bg-white rounded-lg shadow-sm border hover:shadow-md transition-shadow duration-200">
                    <!-- Image du cours -->
                    <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 rounded-t-lg flex items-center justify-center">
                        <span class="text-6xl"><?php echo getCategoryIcon($course['category']); ?></span>
                    </div>

                    <!-- Contenu du cours -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo getLevelColor($course['level']); ?>">
                                <?php echo getLevelLabel($course['level']); ?>
                            </span>
                            <span class="text-sm text-gray-500"><?php echo $course['category']; ?></span>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars(substr($course['description'], 0, 120)) . '...'; ?></p>

                        <!-- Statistiques -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-1"></i>
                                <?php echo $course['duration']; ?>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-book mr-1"></i>
                                <?php echo $course['modules_count']; ?> modules
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users mr-1"></i>
                                <?php echo $course['enrolled_students']; ?> étudiants
                            </div>
                        </div>

                        <!-- Instructeur -->
                        <div class="flex items-center mb-4">
                            <i class="fas fa-user-tie text-gray-400 mr-2"></i>
                            <span class="text-sm text-gray-600"><?php echo htmlspecialchars($course['instructor']); ?></span>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="flex space-x-2">
                            <a href="course.php?id=<?php echo $course['id']; ?>" class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded text-sm hover:bg-blue-700 transition-colors">
                                Voir le cours
                            </a>
                            <?php if (isLoggedIn()): ?>
                            <button class="bg-gray-600 text-white py-2 px-4 rounded text-sm hover:bg-gray-700 transition-colors">
                                S'inscrire
                            </button>
                            <?php else: ?>
                            <a href="login.php" class="bg-gray-600 text-white py-2 px-4 rounded text-sm hover:bg-gray-700 transition-colors">
                                S'inscrire
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Message si aucun cours trouvé -->
            <?php if (empty($courses)): ?>
            <div class="text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">📚</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun cours trouvé</h3>
                <p class="text-gray-600">Essayez de modifier vos critères de recherche</p>
                <a href="courses.php" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Voir tous les cours
                </a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>
