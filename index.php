<?php
session_start();

// Base de données des exercices avec instructions détaillées et vidéos YouTube
// NOTE : Tous les exercices demandés par l'utilisateur ont été retirés.
$exercices = [
    'Force/Muscu' => [
        'Débutant' => [
            ['nom' => 'Pompes sur les genoux', 'video' => 'jWxvty2KROs', 'type' => 'youtube', 'instructions' => 'Position : Mettez-vous à quatre pattes, mains écartées largeur d\'épaules. Descendez lentement votre buste en fléchissant les coudes à 90°, gardez le dos droit et les abdominaux engagés. Remontez en poussant sur vos mains. Respirez : inspirez en descendant, expirez en remontant. 3 séries de 8-12 répétitions.']
        ],
        'Intermédiaire' => [
            ['nom' => 'Pompes classiques', 'video' => 'IODxDxX7oi4', 'type' => 'youtube', 'instructions' => 'Position de planche, mains écartées largeur d\'épaules, corps aligné des pieds à la tête. Descendez en contrôlant jusqu\'à ce que votre poitrine touche presque le sol. Gardez les coudes près du corps (45° du torse). Poussez pour remonter. 3 séries de 12-20 répétitions.']
        ],
        'Avancé' => [
            ['nom' => 'Pompes diamant', 'video' => 'J0DnG1_S92I', 'type' => 'youtube', 'instructions' => 'Mains rapprochées sous la poitrine, index et pouces formant un diamant. Cette variation cible intensément les triceps. Gardez les coudes près du corps, descendez lentement et remontez en puissance. 3 séries de 10-15 répétitions.']
        ]
    ],
    'Fitness/Abdos' => [
        'Débutant' => [
            ['nom' => 'Planche classique', 'video' => 'pSHjTRCQxIw', 'type' => 'youtube', 'instructions' => 'Sur les avant-bras et orteils, corps aligné de la tête aux pieds. Contractez les abdominaux et les fessiers, ne laissez pas le bassin s\'affaisser. Respirez normalement. Maintenez 20-30 secondes, 3 répétitions avec 30s de repos.'],
            ['nom' => 'Abdos classiques', 'video' => 'Xyd_fa5zoEU', 'type' => 'youtube', 'instructions' => 'Allongé sur le dos, genoux fléchis, pieds au sol. Mains derrière la tête (sans tirer), soulevez les épaules du sol en contractant les abdominaux. Le bas du dos reste au sol. Expirez en montant, inspirez en descendant. 3 séries de 15-20 répétitions.']
        ],
        'Intermédiaire' => [
            ['nom' => 'Planche latérale', 'video' => 'K2VljzCC16g', 'type' => 'youtube', 'instructions' => 'Sur le côté, appui sur un avant-bras, pieds empilés ou décalés. Corps aligné, bassin levé. Travaille intensément les obliques. Maintenez 20-30s de chaque côté, 3 répétitions.']
        ],
        'Avancé' => [
            // Aucun exercice restant dans cette catégorie pour ce niveau
        ]
    ],
    'Glisse/Équilibre' => [
        'Débutant' => [
            // Aucun exercice restant dans cette catégorie pour ce niveau
        ],
        'Intermédiaire' => [
            ['nom' => 'Fentes statiques', 'video' => 'QOVaHwm-Q6U', 'type' => 'youtube', 'instructions' => 'Une jambe devant, l\'autre derrière. Descendez en fléchissant les deux genoux à 90°. Le genou avant ne dépasse pas les orteils, le genou arrière frôle le sol. Remontez en poussant sur le talon avant. 3 séries de 12-15 de chaque côté.']
        ],
        'Avancé' => [
            ['nom' => 'Pistol squat assisté', 'video' => 'qDcniqddTeE', 'type' => 'youtube', 'instructions' => 'Squat sur une jambe, l\'autre jambe tendue devant. Utilisez un support pour l\'équilibre au début. Descendez le plus bas possible, remontez en poussant sur le talon. Extrêmement difficile, travaille force et équilibre. 3 séries de 5-8 de chaque côté.']
        ]
    ],
    'Cardio/Athlétisme' => [
        'Débutant' => [
            // Aucun exercice restant dans cette catégorie pour ce niveau
        ],
        'Intermédiaire' => [
            ['nom' => 'Fractionné débutant', 'video' => 'brFHyOtTwH4', 'type' => 'youtube', 'instructions' => 'Alternez 1 minute de course modérée avec 2 minutes de marche rapide. Répétez 6-8 fois. Excellent pour améliorer l\'endurance cardiovasculaire progressivement. 20-25 minutes au total.']
        ],
        'Avancé' => [
            ['nom' => 'Burpees', 'video' => 'TU8QYVW0gDU', 'type' => 'youtube', 'instructions' => 'Debout, descendez en squat, posez les mains au sol, jetez les pieds en arrière en position de planche, effectuez une pompe (optionnel), ramenez les pieds, sautez en levant les bras. Exercice complet intense. 3 séries de 10-15 répétitions.']
        ]
    ],
    'Polyvalent' => [
        'Débutant' => [
            ['nom' => 'Superman', 'video' => 'cc6UVRS7PW4', 'type' => 'youtube', 'instructions' => 'Allongé sur le ventre, bras tendus devant. Soulevez simultanément bras et jambes du sol en contractant le bas du dos. Maintenez 2-3 secondes, redescendez. Excellent pour renforcer le dos. 3 séries de 10-12 répétitions.'],
            ['nom' => 'Pont (Bridge)', 'video' => 'wPM8icPu6H8', 'type' => 'youtube', 'instructions' => 'Allongé sur le dos, genoux fléchis, pieds au sol. Soulevez les hanches en contractant les fessiers jusqu\'à aligner épaules-hanches-genoux. Maintenez 2 secondes en haut. 3 séries de 12-15 répétitions.']
        ],
        'Intermédiaire' => [
            ['nom' => 'Mountain climbers', 'video' => 'nmwgirgXLYM', 'type' => 'youtube', 'instructions' => 'Position de planche, amenez alternativement les genoux vers la poitrine rapidement. Gardez les hanches basses, le dos droit. Excellent pour le cardio et le gainage. 3 séries de 30-45 secondes.']
        ],
        'Avancé' => [
            ['nom' => 'Burpees avec pompe', 'video' => 'JZQA08SlJnM', 'type' => 'youtube', 'instructions' => 'Burpee complet incluant une pompe complète en position de planche. Version la plus intense. Travaille tout le corps. 3 séries de 12-15 répétitions.'],
            ['nom' => 'Jump squats', 'video' => 'CVaEhXotL7M', 'type' => 'youtube', 'instructions' => 'Squat profond suivi d\'un saut explosif. Atterrissez en douceur en fléchissant immédiatement. Excellent pour la puissance des jambes. 3 séries de 12-15 répétitions.']
        ]
    ]
];

// Fonction principale de détermination des recommandations (mise à jour pour 3 exercices)
function determinerRecommandations($reponses) {
    global $exercices;
    
    // 1. Déterminer le niveau de difficulté
    $niveau = 'Débutant';
    $frequence = $reponses['frequence'];
    $objectif = $reponses['objectif'];
    $experience = isset($reponses['experience']) ? $reponses['experience'] : 'debutant';
    
    // Logique de niveau
    if ($frequence === 'C' || $objectif === 'performance' || $experience === 'avance') {
        $niveau = 'Avancé';
    } elseif ($frequence === 'B' || in_array($objectif, ['tonification', 'endurance']) || $experience === 'intermediaire') {
        $niveau = 'Intermédiaire';
    }
    
    // Si douleurs importantes, forcer niveau débutant
    if ($reponses['douleurs'] === 'C') {
        $niveau = 'Débutant';
    }
    
    // 2. Déterminer le type de sport
    $typeSport = $reponses['type_sport'];
    
    // 3. Sélectionner les exercices appropriés (Logique ajustée pour garantir 3 exercices)
    $exercicesRecommandes = [];
    
    // Mapping des types de sport vers les catégories d'exercices
    $mappingSport = [
        'force' => 'Force/Muscu',
        'fitness' => 'Fitness/Abdos',
        'glisse' => 'Glisse/Équilibre',
        'athletisme' => 'Cardio/Athlétisme',
        'collectifs' => 'Cardio/Athlétisme',
        'raquette' => 'Glisse/Équilibre'
    ];
    
    $categorieExercice = $mappingSport[$typeSport] ?? 'Polyvalent';
    
    // 3.1. Sélectionner les exercices de la catégorie principale
    if (isset($exercices[$categorieExercice][$niveau])) {
        $exercicesDisponibles = $exercices[$categorieExercice][$niveau];
        $exercicesRecommandes = $exercicesDisponibles; // Prendre tous les exercices disponibles dans la catégorie/niveau
    }
    
    // 3.2. Compléter jusqu'à 3 avec la catégorie Polyvalent si nécessaire
    $exercicesPolyvalents = $exercices['Polyvalent'][$niveau] ?? [];
    
    $i = 0;
    while (count($exercicesRecommandes) < 3 && $i < count($exercicesPolyvalents)) {
        // Ajouter un exercice Polyvalent, s'il n'est pas déjà dans la liste (par sécurité)
        $isDuplicate = false;
        foreach ($exercicesRecommandes as $rec) {
            if ($rec['nom'] === $exercicesPolyvalents[$i]['nom']) {
                $isDuplicate = true;
                break;
            }
        }
        
        if (!$isDuplicate) {
            $exercicesRecommandes[] = $exercicesPolyvalents[$i];
        }
        $i++;
    }
    
    // 3.3. Si la catégorie principale ou Polyvalent est vide, tenter de compléter avec des doublons si possible
    $allExercises = [];
    foreach ($exercices as $cat) {
        if (isset($cat[$niveau])) {
            $allExercises = array_merge($allExercises, $cat[$niveau]);
        }
    }
    
    while (count($exercicesRecommandes) < 3 && count($allExercises) > 0) {
         // Répéter le premier exercice disponible
        $exercicesRecommandes[] = $allExercises[0];
    }
    
    // Limiter au top 3
    $exercicesRecommandes = array_slice($exercicesRecommandes, 0, 3);
    
    return [
        'niveau' => $niveau,
        'exercices' => $exercicesRecommandes,
        'categorie' => $categorieExercice
    ];
}

// Traitement du formulaire
$resultats = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reponses = [
        'age' => $_POST['age'] ?? '',
        'genre' => $_POST['genre'] ?? '',
        'frequence' => $_POST['frequence'] ?? '',
        'duree' => $_POST['duree'] ?? '',
        'type_sport' => $_POST['type_sport'] ?? '',
        'objectif' => $_POST['objectif'] ?? '',
        'experience' => $_POST['experience'] ?? '',
        'douleurs' => $_POST['douleurs'] ?? ''
    ];
    
    $resultats = determinerRecommandations($reponses);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilage Sportif - Recommandations Personnalisées</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .form-section {
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .form-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        select, input[type="radio"] {
            margin-right: 5px;
        }
        
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .radio-option:hover {
            border-color: #667eea;
            background: #f0f0ff;
        }
        
        .radio-option input[type="radio"]:checked + label {
            color: #667eea;
            font-weight: bold;
        }
        
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .results {
            margin-top: 30px;
        }
        
        .niveau-badge {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .exercice-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .exercice-card:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }
        
        .exercice-card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.4em;
        }
        
        .exercice-card .niveau-tag {
            display: inline-block;
            padding: 5px 10px;
            background: #f0f0ff;
            color: #667eea;
            border-radius: 5px;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        
        .exercice-instructions {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        
        .video-container {
            margin-top: 15px;
            position: relative;
            padding-bottom: 56.25%; /* Ratio 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 10px;
        }
        
        .video-label {
            text-align: center;
            margin-top: 10px;
            color: #666;
            font-size: 0.9em;
        }
        
        .btn-reset {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .btn-reset:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏋️ Profilage Sportif</h1>
            <p>Découvrez votre programme d'entraînement personnalisé</p>
        </div>
        
        <div class="content">
            <?php if (!$resultats): ?>
            <!-- Formulaire QCM -->
            <form method="POST" action="">
                <div class="form-section">
                    <h2>📊 Informations Démographiques</h2>
                    
                    <div class="form-group">
                        <label for="age">Tranche d'âge :</label>
                        <select name="age" id="age" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="18-25">18-25 ans</option>
                            <option value="26-35">26-35 ans</option>
                            <option value="36-45">36-45 ans</option>
                            <option value="46-55">46-55 ans</option>
                            <option value="56+">56 ans et plus</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Genre :</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="genre" id="homme" value="homme" required>
                                <label for="homme">Homme</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="genre" id="femme" value="femme" required>
                                <label for="femme">Femme</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="genre" id="autre" value="autre" required>
                                <label for="autre">Autre</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>💪 Engagement Sportif</h2>
                    
                    <div class="form-group">
                        <label>Fréquence des séances par semaine :</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="frequence" id="freq_a" value="A" required>
                                <label for="freq_a">A : 1-2 fois/semaine</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="frequence" id="freq_b" value="B" required>
                                <label for="freq_b">B : 3-4 fois/semaine</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="frequence" id="freq_c" value="C" required>
                                <label for="freq_c">C : 5+ fois/semaine</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="duree">Durée moyenne par séance :</label>
                        <select name="duree" id="duree" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="court">Moins de 30 minutes</option>
                            <option value="moyen">30-60 minutes</option>
                            <option value="long">Plus de 60 minutes</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>🎯 Objectifs Sportifs</h2>
                    
                    <div class="form-group">
                        <label for="type_sport">Type de sport principal :</label>
                        <select name="type_sport" id="type_sport" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="force">Force / Musculation</option>
                            <option value="fitness">Fitness / Abdos</option>
                            <option value="collectifs">Sports collectifs</option>
                            <option value="raquette">Sports de raquette</option>
                            <option value="athletisme">Athlétisme / Course</option>
                            <option value="glisse">Sports de glisse / Équilibre</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="objectif">Objectif principal :</label>
                        <select name="objectif" id="objectif" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="initiation">Initiation / Découverte</option>
                            <option value="perte_poids">Perte de poids</option>
                            <option value="tonification">Tonification musculaire</option>
                            <option value="endurance">Améliorer l'endurance</option>
                            <option value="performance">Performance sportive</option>
                            <option value="sante">Santé et bien-être</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="experience">Niveau d'expérience :</label>
                        <select name="experience" id="experience" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="debutant">Débutant (moins de 6 mois)</option>
                            <option value="intermediaire">Intermédiaire (6 mois - 2 ans)</option>
                            <option value="avance">Avancé (plus de 2 ans)</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>🏥 État de Santé</h2>
                    
                    <div class="form-group">
                        <label>Douleurs ou blessures actuelles :</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="douleurs" id="douleur_a" value="A" required>
                                <label for="douleur_a">A : Aucune</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="douleurs" id="douleur_b" value="B" required>
                                <label for="douleur_b">B : Légères (occasionnelles)</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="douleurs" id="douleur_c" value="C" required>
                                <label for="douleur_c">C : Importantes (limitantes)</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">Obtenir mes recommandations 🚀</button>
            </form>
            
            <?php else: ?>
            <!-- Affichage des résultats -->
            <div class="results">
                <h2>✨ Vos Recommandations Personnalisées</h2>
                
                <div class="niveau-badge">
                    Niveau : **<?php echo htmlspecialchars($resultats['niveau']); ?>**
                </div>
                
                <p style="margin-bottom: 30px; color: #666; font-size: 1.1em;">
                    Basé sur votre profil **<?php echo htmlspecialchars($resultats['categorie']); ?>**, 
                    voici les exercices recommandés pour vous :
                </p>
                
                <?php foreach ($resultats['exercices'] as $index => $exercice): ?>
                <div class="exercice-card">
                    <h3><?php echo ($index + 1) . '. ' . htmlspecialchars($exercice['nom']); ?></h3>
                    <span class="niveau-tag"><?php echo htmlspecialchars($resultats['niveau']); ?></span>
                    
                    <div class="exercice-instructions">
                        <?php echo nl2br(htmlspecialchars($exercice['instructions'])); ?>
                    </div>
                    
                    <?php if (!empty($exercice['video'])): ?>
                        <div class="video-container">
                            <iframe 
                                src="https://www.youtube.com/embed/<?php echo htmlspecialchars($exercice['video']); ?>" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        <p class="video-label">📹 Tutoriel vidéo (YouTube) : <?php echo htmlspecialchars($exercice['nom']); ?></p>
                    <?php else: ?>
                        <p class="video-label">Pas de vidéo disponible. Illustration du mouvement :</p>
                        <!-- Tag pour générer une image du mouvement -->
                        ); ?> workout demonstration]
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                
                <a href="" class="btn-reset">← Refaire le questionnaire</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>