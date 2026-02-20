# Scraper Copines de Voyage

Script Python complet pour scraper le site https://www.copinesdevoyage.com/ et extraire toutes les données des voyages, départs et vols.

## 🎯 Fonctionnalités

- **Scraping complet** de tous les voyages du catalogue
- **Connexion automatique** avec email pour accéder aux données protégées
- **Extraction des départs** pour chaque voyage (dates, prix, disponibilités)
- **Récupération des vols** inclus (villes, aéroports, horaires, compagnies)
- **Export multi-format** (JSON et CSV)
- **Gestion des erreurs** et reprises automatiques
- **Interface utilisateur** en ligne de commande

## 📋 Données extraites

### Pour chaque voyage :
- Titre et description
- Note et nombre de voyageuses
- Durée et prix de départ
- URL et image
- Catégories

### Pour chaque départ :
- Date et durée
- Prix et statut
- Nombre d'inscrites et de personnes intéressées
- URL détaillée

### Pour chaque vol :
- Villes et aéroports de départ/arrivée
- Horaires
- Numéro de vol et compagnie
- Prix (si disponible)

## 🛠️ Installation

1. **Installer Python 3.8+**
2. **Installer Chrome/Chromium browser**
3. **Installer les dépendances** :

```bash
pip install -r requirements.txt
```

4. **Télécharger ChromeDriver** (automatique avec webdriver-manager)

## 🚀 Utilisation

### Lancement du scraper

```bash
python scrape_copines_voyage.py
```

### Options disponibles

- **Email pour connexion** : Permet d'accéder aux données protégées
- **Limite de voyages** : Pour tester avec un nombre réduit de voyages
- **Mode headless** : Pour exécution sans interface graphique

### Exemple d'utilisation

```bash
# Mode visiteur (sans connexion)
python scrape_copines_voyage.py

# Avec connexion et limitation à 5 voyages
python scrape_copines_voyage.py
# Email: votre@email.com
# Nombre max de voyages: 5
```

## 📁 Fichiers générés

### `copines_voyage_data.json`
```json
{
  "scraping_date": "2024-01-15T10:30:00",
  "total_trips": 150,
  "total_departures": 1200,
  "total_flights": 2400,
  "trips": [
    {
      "title": "Le Vietnam, incontournable !",
      "description": "D'Hanoï à Hô-Chi-Minh-Ville...",
      "rating": 4.5,
      "traveler_count": 219,
      "duration": "12 nuits",
      "price_from": "2 775 €",
      "url": "https://www.copinesdevoyage.com/offre/le-vietnam-incontournable-cool",
      "categories": ["Asie", "Culture", "Aventure"],
      "departures": [...]
    }
  ]
}
```

### `copines_voyage_data.csv`
Tableau plat avec toutes les données (voyages + départs + vols)

## 🔧 Configuration

### Modification du scraper

Le script est modulable et peut être adapté :

```python
# Mode headless pour serveur
scraper = CopinesVoyageScraper(headless=True)

# Modification des sélecteurs CSS
# Dans les méthodes extract_trip_info(), get_trip_departures(), etc.
```

### Gestion des erreurs

Le script inclut une gestion robuste des erreurs :
- Timeouts étendus pour les pages lentes
- Retry automatique sur les erreurs réseau
- Logging détaillé pour le débogage

## ⚠️ Notes importantes

### Légalité et éthique
- Respectez les conditions d'utilisation du site
- Ne surchargez pas le serveur (délais intégrés)
- Utilisez les données à des fins personnelles/étude uniquement

### Limitations
- Certaines données peuvent nécessiter une connexion valide
- Le site peut changer sa structure (sélecteurs CSS)
- Les prix et disponibilités sont dynamiques

### Performance
- Temps estimé : 2-5 secondes par voyage
- Mémoire requise : ~500MB pour 100+ voyages
- Recommandé : Exécution par lots pour gros volumes

## 🐛 Dépannage

### Problèmes courants

**ChromeDriver non trouvé**
```bash
pip install webdriver-manager
```

**Timeout lors de la connexion**
- Vérifiez votre connexion internet
- Attendez la confirmation par email du site

**Sélecteurs CSS obsolètes**
- Le site a mis à jour son design
- Mettez à jour les sélecteurs dans le code

### Logs et debug

Le script affiche des logs détaillés :
- ✅ Actions réussies
- ⚠️ Avertissements
- ❌ Erreurs

## 📈 Statistiques

Après exécution, le script affiche un résumé :
```
🎉 Scraping terminé!
📊 Résumé:
   • 150 voyages extraits
   • 1200 départs extraits  
   • 2400 vols extraits
   • Fichiers sauvegardés: copines_voyage_data.json, copines_voyage_data.csv
```

## 🤝 Contribution

Pour améliorer le scraper :
1. Ajoutez de nouveaux sélecteurs CSS
2. Améliorez la gestion des erreurs
3. Ajoutez de nouveaux formats d'export
4. Optimisez les performances

## 📞 Support

En cas de problème :
1. Vérifiez les logs d'erreur
2. Mettez à jour les dépendances
3. Testez avec un petit nombre de voyages

---

**Avertissement** : Ce script est fourni à des fins éducatives. Respectez toujours les conditions d'utilisation du site cible et les lois applicables.
