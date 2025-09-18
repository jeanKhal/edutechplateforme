<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']);
$user = null;

if ($isLoggedIn) {
    $user = getUserById($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu Tech AI - Plateforme Éducative</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">IA</span>
                            </div>
                            <span class="text-xl font-bold text-gray-900">Edu Tech AI</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <?php if ($isLoggedIn): ?>
                        <a href="dashboard.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-home mr-1"></i>Tableau de bord
                        </a>
                        <a href="courses.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-graduation-cap mr-1"></i>Cours
                        </a>
                        <a href="resources.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-book mr-1"></i>Ressources
                        </a>
                        <div class="relative">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-medium text-sm">
                                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                    </span>
                                </div>
                                <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden">
                                <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>Profil
                                </a>
                                <?php if ($user['role'] === 'teacher' || $user['role'] === 'admin'): ?>
                                <a href="admin.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Administration
                                </a>
                                <?php endif; ?>
                                <a href="logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-sign-in-alt mr-1"></i>Connexion
                        </a>
                        <a href="register.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-user-plus mr-1"></i>Inscription
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <?php if ($isLoggedIn): ?>
            <!-- Dashboard pour utilisateurs connectés -->
            <div class="px-4 py-6 sm:px-0">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Bienvenue, <?php echo htmlspecialchars($user['full_name']); ?> !
                    </h1>
                    <p class="text-gray-600">Découvrez nos cours spécialisés en IA, systèmes embarqués et génie logiciel</p>
                </div>

                <!-- Statistiques -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-graduation-cap text-2xl text-blue-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Cours Inscrits</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getEnrolledCoursesCount($user['id']); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-book text-2xl text-green-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Ressources</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getResourcesCount(); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-clock text-2xl text-purple-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Heures d'Étude</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getStudyHours($user['id']); ?>h</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-users text-2xl text-yellow-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Étudiants Actifs</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getActiveStudentsCount(); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cours récents -->
                <div class="bg-white shadow rounded-lg mb-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Cours Récents</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php 
                            $recentCourses = getRecentCourses(3);
                            foreach ($recentCourses as $course): 
                            ?>
                            <div class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-2xl"><?php echo getCategoryIcon($course['category']); ?></span>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo getLevelColor($course['level']); ?>">
                                        <?php echo getLevelLabel($course['level']); ?>
                                    </span>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($course['title']); ?></h4>
                                <p class="text-sm text-gray-600 mb-3"><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <span><i class="fas fa-clock mr-1"></i><?php echo $course['duration']; ?></span>
                                    <span><i class="fas fa-users mr-1"></i><?php echo $course['enrolled_students']; ?> étudiants</span>
                                </div>
                                <a href="course.php?id=<?php echo $course['id']; ?>" class="mt-3 inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                    Voir le cours
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Actions Rapides</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="courses.php" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                                <i class="fas fa-graduation-cap text-2xl text-blue-600 mr-4"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Parcourir les Cours</h4>
                                    <p class="text-sm text-gray-600">Découvrez nos formations spécialisées</p>
                                </div>
                            </a>
                            <a href="resources.php" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                                <i class="fas fa-book text-2xl text-green-600 mr-4"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Centre de Ressources</h4>
                                    <p class="text-sm text-gray-600">Accédez aux documents et vidéos</p>
                                </div>
                            </a>
                            <a href="forum.php" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-200">
                                <i class="fas fa-comments text-2xl text-purple-600 mr-4"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Forum de Discussion</h4>
                                    <p class="text-sm text-gray-600">Échangez avec la communauté</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Page d'accueil pour visiteurs -->
            <div class="px-4 py-6 sm:px-0">
                <!-- Hero Section -->
                <div class="text-center py-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">
                        Bienvenue à Edu Tech AI
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Découvrez nos cours spécialisés en Intelligence Artificielle, Systèmes Embarqués, 
                        Machine Learning, Deep Learning et Génie Logiciel.
                    </p>
                    <div class="flex justify-center space-x-4">
                        <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium">
                            <i class="fas fa-user-plus mr-2"></i>Commencer
                        </a>
                        <a href="courses.php" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg font-medium">
                            <i class="fas fa-eye mr-2"></i>Voir les cours
                        </a>
                    </div>
                </div>

                <!-- Catégories de cours -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">🔧</div>
                        <h3 class="text-xl font-semibold mb-2">Systèmes Embarqués</h3>
                        <p class="text-gray-600">Maîtrisez l'architecture et la programmation des systèmes embarqués</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">🤖</div>
                        <h3 class="text-xl font-semibold mb-2">Intelligence Artificielle</h3>
                        <p class="text-gray-600">Découvrez les algorithmes et techniques d'IA</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-semibold mb-2">Machine Learning</h3>
                        <p class="text-gray-600">Apprenez les techniques de machine learning</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">🧠</div>
                        <h3 class="text-xl font-semibold mb-2">Deep Learning</h3>
                        <p class="text-gray-600">Plongez dans les réseaux de neurones profonds</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">💻</div>
                        <h3 class="text-xl font-semibold mb-2">Génie Logiciel</h3>
                        <p class="text-gray-600">Développez des applications robustes</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="text-4xl mb-4">📚</div>
                        <h3 class="text-xl font-semibold mb-2">Ressources</h3>
                        <p class="text-gray-600">Accédez à notre bibliothèque de ressources</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Edu Tech AI</h3>
                    <p class="text-gray-300">Plateforme éducative spécialisée en Intelligence Artificielle et systèmes embarqués.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Cours</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="courses.php?category=embedded-systems" class="hover:text-white">Systèmes Embarqués</a></li>
                        <li><a href="courses.php?category=artificial-intelligence" class="hover:text-white">Intelligence Artificielle</a></li>
                        <li><a href="courses.php?category=machine-learning" class="hover:text-white">Machine Learning</a></li>
                        <li><a href="courses.php?category=deep-learning" class="hover:text-white">Deep Learning</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Ressources</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="resources.php" class="hover:text-white">Centre de Ressources</a></li>
                        <li><a href="forum.php" class="hover:text-white">Forum</a></li>
                        <li><a href="contact.php" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Suivez-nous</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-youtube text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2024 Edu Tech AI. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
