<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est connecté
requireLogin();

$user = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Edu Tech AI</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-scroll {
            max-height: calc(100vh - 4rem);
            overflow-y: auto;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg flex flex-col">
            <!-- Header de la sidebar -->
            <div class="flex items-center justify-center h-16 px-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-purple-600">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-sm">IA</span>
                    </div>
                    <span class="text-white text-lg font-bold">Edu Tech AI</span>
                </div>
            </div>

            <!-- Navigation scrollable -->
            <nav class="flex-1 sidebar-scroll px-4 py-6 space-y-2">
                <!-- Section Navigation Principale -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Navigation</h3>
                    <div class="space-y-1">
                        <a href="dashboard.php" class="flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg">
                            <i class="fas fa-home w-5 h-5 mr-3"></i>
                            Tableau de bord
                        </a>
                        <a href="courses.php" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-graduation-cap w-5 h-5 mr-3"></i>
                            Mes Cours
                        </a>
                        <a href="resources.php" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-book w-5 h-5 mr-3"></i>
                            Ressources
                        </a>
                        <a href="forum.php" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-comments w-5 h-5 mr-3"></i>
                            Forum
                        </a>
                    </div>
                </div>

                <!-- Section Cours Inscrits -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Mes Cours</h3>
                    <div class="space-y-1">
                        <?php 
                        $enrolledCourses = getEnrolledCourses($user['id']);
                        foreach ($enrolledCourses as $course): 
                        ?>
                        <a href="course.php?id=<?php echo $course['id']; ?>" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <span class="text-lg mr-3"><?php echo getCategoryIcon($course['category']); ?></span>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate"><?php echo htmlspecialchars($course['title']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo $course['progress_percentage']; ?>% complété</p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                        
                        <?php if (empty($enrolledCourses)): ?>
                        <div class="px-3 py-2 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-2"></i>
                            Aucun cours inscrit
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section Progression -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Progression</h3>
                    <div class="space-y-3">
                        <div class="px-3 py-2 bg-gray-50 rounded-lg">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Cours complétés</span>
                                <span class="font-medium"><?php echo getCompletedCoursesCount($user['id']); ?></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo getOverallProgress($user['id']); ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="px-3 py-2 bg-gray-50 rounded-lg">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Heures d'étude</span>
                                <span class="font-medium"><?php echo getStudyHours($user['id']); ?>h</span>
                            </div>
                        </div>
                        
                        <div class="px-3 py-2 bg-gray-50 rounded-lg">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Certificats</span>
                                <span class="font-medium"><?php echo getCertificatesCount($user['id']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Activité Récente -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Activité Récente</h3>
                    <div class="space-y-2">
                        <?php 
                        $recentActivity = getRecentActivity($user['id'], 5);
                        foreach ($recentActivity as $activity): 
                        ?>
                        <div class="px-3 py-2 text-sm text-gray-600 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-<?php echo $activity['icon']; ?> w-4 h-4 mr-2 text-blue-500"></i>
                                <span class="truncate"><?php echo htmlspecialchars($activity['description']); ?></span>
                            </div>
                            <div class="text-xs text-gray-400 mt-1"><?php echo formatDate($activity['created_at']); ?></div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (empty($recentActivity)): ?>
                        <div class="px-3 py-2 text-sm text-gray-500">
                            <i class="fas fa-clock mr-2"></i>
                            Aucune activité récente
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section Notifications -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Notifications</h3>
                    <div class="space-y-2">
                        <?php 
                        $notifications = getUnreadNotifications($user['id'], 3);
                        foreach ($notifications as $notification): 
                        ?>
                        <div class="px-3 py-2 text-sm bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                            <div class="flex items-center justify-between">
                                <span class="text-blue-800"><?php echo htmlspecialchars($notification['title']); ?></span>
                                <span class="text-xs text-blue-600"><?php echo formatDate($notification['created_at']); ?></span>
                            </div>
                            <p class="text-blue-700 text-xs mt-1"><?php echo htmlspecialchars(substr($notification['message'], 0, 50)) . '...'; ?></p>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (empty($notifications)): ?>
                        <div class="px-3 py-2 text-sm text-gray-500">
                            <i class="fas fa-bell-slash mr-2"></i>
                            Aucune notification
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>

            <!-- Profil utilisateur en bas -->
            <div class="border-t border-gray-200 p-4 bg-gray-50">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-medium text-sm">
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </p>
                        <p class="text-xs text-gray-500 capitalize">
                            <?php echo $user['role'] === 'student' ? 'Étudiant' : $user['role'] === 'teacher' ? 'Enseignant' : 'Administrateur'; ?>
                        </p>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="mt-3 flex space-x-2">
                    <a href="profile.php" class="flex-1 bg-white text-gray-700 text-center py-2 px-3 rounded text-sm hover:bg-gray-100 transition-colors">
                        <i class="fas fa-user mr-1"></i>Profil
                    </a>
                    <a href="logout.php" class="flex-1 bg-red-600 text-white text-center py-2 px-3 rounded text-sm hover:bg-red-700 transition-colors">
                        <i class="fas fa-sign-out-alt mr-1"></i>Sortir
                    </a>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                Bienvenue, <?php echo htmlspecialchars($user['full_name']); ?> !
                            </h1>
                            <p class="text-gray-600">Voici un aperçu de votre progression et de vos cours</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Nouveau Cours
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Contenu scrollable -->
            <main class="flex-1 overflow-y-auto p-6">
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
                                    <i class="fas fa-check-circle text-2xl text-green-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Cours Complétés</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getCompletedCoursesCount($user['id']); ?></dd>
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
                                    <i class="fas fa-certificate text-2xl text-yellow-600"></i>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Certificats</dt>
                                        <dd class="text-lg font-medium text-gray-900"><?php echo getCertificatesCount($user['id']); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cours en cours -->
                <div class="bg-white shadow rounded-lg mb-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Mes Cours en Cours</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php 
                            $currentCourses = getCurrentCourses($user['id']);
                            foreach ($currentCourses as $course): 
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
                                
                                <!-- Barre de progression -->
                                <div class="mb-3">
                                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                                        <span>Progression</span>
                                        <span><?php echo $course['progress_percentage']; ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $course['progress_percentage']; ?>%"></div>
                                    </div>
                                </div>
                                
                                <a href="course.php?id=<?php echo $course['id']; ?>" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                    Continuer
                                </a>
                            </div>
                            <?php endforeach; ?>
                            
                            <?php if (empty($currentCourses)): ?>
                            <div class="col-span-full text-center py-12">
                                <div class="text-gray-400 text-6xl mb-4">📚</div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun cours en cours</h3>
                                <p class="text-gray-600 mb-4">Commencez votre parcours d'apprentissage dès maintenant</p>
                                <a href="courses.php" class="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                    Découvrir les cours
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Activité récente -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Activité Récente</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <?php 
                            $recentActivity = getRecentActivity($user['id'], 10);
                            foreach ($recentActivity as $activity): 
                            ?>
                            <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-<?php echo $activity['icon']; ?> text-blue-600 text-sm"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($activity['description']); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo formatDate($activity['created_at']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <?php if (empty($recentActivity)): ?>
                            <div class="text-center py-8">
                                <div class="text-gray-400 text-4xl mb-2">📊</div>
                                <p class="text-gray-600">Aucune activité récente</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
