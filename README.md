# EcoRide - ECF Développeur Web et Web Mobile (Studi) ✅ **13/13 US VALIDÉES**

## 🚀 **Déploiement & Accès PROD**

### **Site en ligne (InfinityFree)**

🌐 URL : http://ecoride123.gt.tc.infinityfreeapp.com
🔐 Admin : /admin.php → admin2025
👨‍💼 Employé : /espace_employe.php → employe2025
👤 Chauffeur : /profil.php → testtest


### **Installation locale**
📥 Import dump_bdd.sql (phpMyAdmin)

📂 Copie fichiers → htdocs/XAMPP

⚙️ Édite bootstrap.php (config PDO locale)

🚀 php -S localhost:8000

🌐 http://localhost:8000


## 📊 **US ECF VALIDÉES (13/13)**

| US | Fonctionnalité | Statut | Fichiers clés |
|----|----------------|--------|---------------|
| **6** | Participer (crédits - double confirm) | ✅ | `details_trajet.php` |
| **7** | Inscription (20cr + rôle) | ✅ | `inscription.php` |
| **8** | Profil (rôles + véhicules) | ✅ | `profil.php` |
| **9** | Ajouter trajet (-2€ plateforme) | ✅ | `ajouter_trajet.php` |
| **10** | Mes trajets (tableau chauffeur) | ✅ | `mes_trajets.php` |
| **11** | Démarrer/Arrivée trajet | ✅ | `demarrer_trajet.php`, `arrivee_trajet.php` |
| **12** | Employé (valider avis) | ✅ | `espace_employe.php` |
| **13** | Admin (stats + employés) | ✅ | `admin.php` |

## 🛠 **Stack technique**
Backend : PHP 8.2+ + PDO MySQL
Frontend : Bootstrap 5.3 + Bootstrap Icons
Base : MySQL 8 (10 tables)
Sécurité : Sessions + Hash mdp + CSRF
Responsive : Mobile-first (Bootstrap)


## 👥 **Identifiants TEST COMPLETS**
🔑 ADMIN
→ /admin.php
→ MDP : admin2025
→ Créer employés / Suspendre users / Stats

👨‍💼 EMPLOYE
→ Pseudo : testemploye@ecoride.com
→ MDP : employe2025
→ /espace_employe.php (valider avis)

🚗 CHAUFFEUR
→ Pseudo : testtest
→ MDP : test123
→ 20 crédits → Ajouter trajets

👤 UTILISATEUR
→ Inscription libre (20cr offerts)


## 📁 **Structure projet**
├── admin.php (US13 - Dashboard stats)
├── espace_employe.php (US12 - Avis)
├── profil.php (US8 - Véhicules)
├── mes_trajets.php (US10 - Chauffeur)
├── ajouter_trajet.php (US9 - -2€)
├── details_trajet.php (US6 - Réserver)
├── demarrer_trajet.php (US11)
├── arrivee_trajet.php (US11)
├── bootstrap.php (PDO + sessions)
├── dump_bdd.sql (10 tables)
└── templates/partials/ (header/footer)


## 🗄 **Base de données (10 tables)**
utilisateurs (id, pseudo, email, credits, role, photo)
covoiturages (id, titre, status, vehicule_id, prix)
reservations (user_id, trajet_id, credits_utilises)
vehicules (marque, energie, nb_places)
avis (note, valide, employe_id)
trajets_problematiques
sessions_users
categories_trajets
paiements
notifications


## 📈 **Fonctionnalités Admin (US13)**
✅ Stats 4 cartes (users/trajets/résa/credits)
✅ Créer employé (MDP: employe2025)
✅ Suspendre utilisateur
✅ Ajouter covoiturage test
✅ Dashboard responsive


## 🎯 **Test complet ECF (5 min)**
/ → Recherche covoiturage
Inscription → 20cr offerts
/profil.php → Ajouter véhicule
/ajouter_trajet.php → Nouveau trajet
/admin.php → admin2025 → Stats
Créer employé → Suspendre user


## 🔗 **Liens jury**
🌐 PROD : http://ecoride123.gt.tc.infinityfreeapp.com
📱 Mobile : OK Bootstrap responsive
💾 GitHub : https://github.com/[TON_USERNAME]/ecoride-ecf
🗄 Backup : dump_bdd.sql (inclus)


---

**Auteur** : [TON NOM]  
**ECF Décembre 2025** - **13/13 US validées** - **Titre Professionnel** 🎓

**Présenté le** : 29/12/2025
