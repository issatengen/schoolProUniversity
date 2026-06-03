/**
 * Exemples d'utilisation de la fonction d'export Excel
 */

import { exportToExcel, exportToExcelAdvanced, exportTableToExcel } from './exportExcel.js';

// ==========================================
// EXEMPLE 1: Export simple de données
// ==========================================
function example1() {
  const data = [
    { id: 1, nom: 'Jean Dupont', email: 'jean@email.com', note: 15.5 },
    { id: 2, nom: 'Marie Martin', email: 'marie@email.com', note: 18.0 },
    { id: 3, nom: 'Pierre Bernard', email: 'pierre@email.com', note: 14.5 }
  ];

  exportToExcel(data, 'etudiants');
}

// ==========================================
// EXEMPLE 2: Export avancé avec SheetJS
// ==========================================
function example2() {
  const data = [
    { studentId: 1, firstName: 'Jean', lastName: 'Dupont', average: 15.5 },
    { studentId: 2, firstName: 'Marie', lastName: 'Martin', average: 18.0 }
  ];

  const options = {
    sheetName: 'Étudiants',
    columns: [
      { key: 'studentId', label: 'ID' },
      { key: 'firstName', label: 'Prénom' },
      { key: 'lastName', label: 'Nom' },
      { key: 'average', label: 'Moyenne' }
    ],
    headerStyle: true
  };

  exportToExcelAdvanced(data, 'rapport_etudiants', options);
}

// ==========================================
// EXEMPLE 3: Export depuis une table HTML
// ==========================================
function example3() {
  exportTableToExcel('#tableStudents', 'donnees_etudiants');
}

// ==========================================
// EXEMPLE 4: Export avec gestion d'événement
// ==========================================
function setupExportButton() {
  const exportBtn = document.getElementById('exportBtn');
  
  if (exportBtn) {
    exportBtn.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Récupérer les données (exemple)
      const data = getDataFromTable(); // À adapter selon votre code
      
      if (data.length > 0) {
        exportToExcel(data, `export_${new Date().toISOString().split('T')[0]}`);
      }
    });
  }
}

// ==========================================
// EXEMPLE 5: Export avec récupération de données via API
// ==========================================
async function exportFromAPI() {
  try {
    const response = await fetch('/api/students'); // À adapter
    const data = await response.json();
    
    exportToExcel(data, 'etudiants_api');
  } catch (error) {
    console.error('Erreur lors de la récupération des données:', error);
    alert('Erreur lors de l\'export');
  }
}

// Initialiser les boutons au chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
  setupExportButton();
});
