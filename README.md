# EcoRide - ECF Développeur Web et Web Mobile (Studi) ✅ **13/13 US VALIDÉES**

## 🚀 **Déploiement & Accès PROD**

### **Site en ligne (InfinityFree)**
🌐 URL : https://ecoride123.gt.tc/?i=1
🔐 Admin : https://ecoride123.gt.tc/?i=1/admin.php → admin2025
👨‍💼 Employé : https://ecoride123.gt.tc/?i=1/espace_employe.php → employe2025
👤 Chauffeur : https://ecoride123.gt.tc/?i=1/profil.php → testtest

text

### **Installation locale**
📥 Import dump_bdd.sql (phpMyAdmin)

📂 Copie fichiers → htdocs/XAMPP/ecoride

⚙️ Édite bootstrap.php (config PDO locale)

🚀 php -S localhost:8000

🌐 http://localhost:8000

text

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

text

## 👥 **Identifiants TEST COMPLETS**

### **🔑 ADMIN (Créer employés)**
→ https://ecoride123.gt.tc/?i=1/admin.php
→ MDP : admin2025
→ Créer employé : pseudo "testemploye" / email "testemploye@ecoride.com"
→ MDP employé : employe2025

text

### **👨‍💼 EMPLOYE**
→ Pseudo : testemploye
→ MDP : employe2025
→ https://ecoride123.gt.tc/?i=1/espace_employe.php

text

### **🚗 CHAUFFEUR**
→ Pseudo : testtest
→ MDP : test123
→ 20 crédits → Ajouter trajets

text

### **👤 UTILISATEUR**
→ Inscription libre (20cr offerts)

text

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

text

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

text

## 📈 **Fonctionnalités Admin (US13)**
✅ Stats 4 cartes (users/trajets/résa/credits)
✅ Créer employé (MDP: employe2025)
✅ Suspendre utilisateur
✅ Ajouter covoiturage test
✅ Dashboard responsive

text

## 🎯 **Test complet ECF (5 min)**
https://ecoride123.gt.tc/?i=1 → Recherche covoiturage

Inscription → 20cr offerts

/profil.php → Ajouter véhicule

/ajouter_trajet.php → Nouveau trajet

/admin.php → admin2025 → Stats + Créer employé

/espace_employe.php → employe2025 → Valider avis

text

## 🔗 **Liens jury**
🌐 PROD : https://ecoride123.gt.tc/?i=1
📱 Mobile : OK Bootstrap responsive
💾 GitHub : https://github.com/KiUiMez/Ecoride-ecf
🗄 Backup : dump_bdd.sql (inclus)

text

---

**Auteur** : KiUiMez  
**ECF Décembre 2025** - **13/13 US validées** - **Titre Professionnel** 🎓

**Présenté le** : 29/12/2025
