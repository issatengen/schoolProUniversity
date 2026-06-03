# Export Excel - Guide d'utilisation

## 📋 Vue d'ensemble

Ce module fournit des fonctions JavaScript pour exporter des données en fichiers Excel/CSV de manière simple et flexible.

## 🚀 Installation

### Option 1: CSV simple (aucune dépendance)

Importez simplement la fonction dans votre fichier JavaScript:

```javascript
import { exportToExcel } from './assets/js/exportExcel.js';
```

### Option 2: Excel avancé avec SheetJS

Pour utiliser `exportToExcelAdvanced()`, vous devez d'abord installer SheetJS:

```bash
npm install xlsx
```

Puis charger SheetJS dans votre template:

```html
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.min.js"></script>
```

## 📚 Fonctions disponibles

### 1. `exportToExcel(data, fileName, sheetName)`

Exporte les données au format CSV (compatible avec Excel).

**Paramètres:**
- `data` (Array): Tableau d'objets à exporter
- `fileName` (String): Nom du fichier (sans extension)
- `sheetName` (String): Nom de la feuille (optionnel)

**Exemple:**
```javascript
const data = [
  { id: 1, nom: 'Jean', note: 15 },
  { id: 2, nom: 'Marie', note: 18 }
];

exportToExcel(data, 'resultats');
// Télécharge: resultats.csv
```

### 2. `exportToExcelAdvanced(data, fileName, options)`

Exporte en format XLSX avec formatage avancé. Nécessite SheetJS.

**Paramètres:**
- `data` (Array): Tableau d'objets
- `fileName` (String): Nom du fichier
- `options` (Object): Options de formatage
  - `sheetName`: Nom de la feuille
  - `columns`: Mapping des colonnes
  - `headerStyle`: Style l'en-tête

**Exemple:**
```javascript
exportToExcelAdvanced(data, 'rapport', {
  sheetName: 'Résultats',
  columns: [
    { key: 'nom', label: 'Étudiant' },
    { key: 'note', label: 'Note' }
  ],
  headerStyle: true
});
```

### 3. `exportTableToExcel(tableSelector, fileName)`

Exporte directement une table HTML.

**Paramètres:**
- `tableSelector` (String): Sélecteur CSS de la table
- `fileName` (String): Nom du fichier

**Exemple:**
```javascript
// HTML
<table id="myTable">
  <thead>
    <tr><th>Nom</th><th>Note</th></tr>
  </thead>
  <tbody>
    <tr><td>Jean</td><td>15</td></tr>
  </tbody>
</table>

// JavaScript
exportTableToExcel('#myTable', 'donnees');
```

## 💡 Cas d'usage

### Cas 1: Export d'une liste de tudiants

```javascript
import { exportToExcel } from './assets/js/exportExcel.js';

// Supposons que vous avez vos données
const students = [
  { id: 1, nom: 'Dupont', prenom: 'Jean', classe: 'L2A', moyenne: 15.5 },
  { id: 2, nom: 'Martin', prenom: 'Marie', classe: 'L2B', moyenne: 18.0 }
];

// Exporter
document.getElementById('exportBtn').addEventListener('click', () => {
  exportToExcel(students, 'etudiants_' + new Date().toISOString().split('T')[0]);
});
```

### Cas 2: Export depuis un formulaire Symfony

```javascript
import { exportToExcel } from './assets/js/exportExcel.js';

// Récupérer les données depuis une API Symfony
fetch('/api/marks')
  .then(response => response.json())
  .then(data => {
    exportToExcel(data, 'notes_export');
  })
  .catch(error => console.error('Erreur:', error));
```

### Cas 3: Export avec filtrage

```javascript
import { exportToExcel } from './assets/js/exportExcel.js';

const allData = [...]; // Vos données

// Exporter seulement certaines données
const filteredData = allData.filter(item => item.classe === 'L2A');
exportToExcel(filteredData, 'classe_L2A');
```

## 🎯 Intégration avec Symfony

### Dans votre contrôleur Twig:

```html
<button id="exportBtn" class="btn btn-primary">
  <i class="bi bi-download"></i> Exporter en Excel
</button>

<script type="module">
  import { exportToExcel } from "{{ asset('js/exportExcel.js') }}";
  
  document.getElementById('exportBtn').addEventListener('click', () => {
    const data = {{ studentsJson | raw }};
    exportToExcel(data, 'etudiants');
  });
</script>
```

### Dans votre contrôleur Symfony:

```php
public function exportStudents(): Response
{
    $students = $this->studentRepository->findAll();
    
    $data = array_map(fn($s) => [
        'id' => $s->getId(),
        'nom' => $s->getNom(),
        'prenom' => $s->getPrenom(),
        'email' => $s->getEmail()
    ], $students);
    
    return $this->render('export.html.twig', [
        'studentsJson' => json_encode($data)
    ]);
}
```

## ⚙️ Configuration avancée

### Personnaliser le nom du fichier avec date/heure

```javascript
const fileName = `export_${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
exportToExcel(data, fileName);
// Résultat: export_2026-03-03T14-30-45.csv
```

### Exporter avec colonnes personnalisées

```javascript
const data = [
  { id: 1, firstName: 'Jean', lastName: 'Dupont' },
  { id: 2, firstName: 'Marie', lastName: 'Martin' }
];

exportToExcelAdvanced(data, 'rapport', {
  columns: [
    { key: 'id', label: 'ID Étudiant' },
    { key: 'firstName', label: 'Prénom' },
    { key: 'lastName', label: 'Nom de famille' }
  ]
});
```

## 🐛 Dépannage

### Le fichier ne se télécharge pas
- Vérifiez que JavaScript est activé
- Vérifiez la console pour les erreurs
- Assurez-vous que `data` n'est pas vide

### Caractères spéciaux mal affichés
- Assurez-vous que vos données sont en UTF-8
- Excel ouvre correctement les fichiers CSV en UTF-8 si le BOM est présent

### SheetJS n'est pas chargé
- Installez xlsx: `npm install xlsx`
- Ou chargez le script CDN dans votre template
- La fonction basculera automatiquement sur CSV si SheetJS n'est pas disponible

## 📝 Notes

- Les données `null` ou `undefined` sont converties en chaînes vides
- Les chaînes avec virgules, guillemets ou retours à la ligne sont échappées correctement
- Le format CSV est ouvert automatiquement par Excel
- Le format XLSX nécessite la bibliothèque SheetJS

## 📄 Licence

Libre d'utilisation dans votre projet Symfony
