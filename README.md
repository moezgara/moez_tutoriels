# 🎓 Moez Tutoriels — Projet web

  Présentation
Le module **Tutoriels** permet d’afficher et de gérer des tutoriels vidéos intégrés au thème **Cyborg Gaming**.  
Il respecte l’architecture **MVC (Modèle - Vue - Contrôleur)**
   Technologies utilisées
- HTML5 / CSS3 / JavaScript (ES6)
- Bootstrap 5
- AdminLTE (Back Office)
- Cyborg Gaming Template (Front Office)
- JSON (pour les données locales)
   Structure du projet
  moez_tutoriels_final/
├── data/
│ ├── tutorials.json
│ └── categories.json
├── models/
│ └── tutorialModel.js
├── controllers/
│ ├── tutorialController.js
│ └── adminTutorialController.js
├── views/
│ ├── front/
│ │ ├── index.html
│ │ ├── tutorial.html
│ │ └── assets/
│ └── back/
│ └── tutoriels.html
