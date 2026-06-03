/**
 * Fonction pour exporter les données en fichier Excel
 * 
 * @param {Array<Object>} data - Les données à exporter
 * @param {string} fileName - Le nom du fichier (sans extension)
 * @param {string|null} sheetName - Le nom de la feuille Excel (optionnel)
 */
export function exportToExcel(data, fileName = 'export', sheetName = 'Sheet1') {
  if (!data || data.length === 0) {
    alert('Aucune donnée à exporter');
    return;
  }

  // Créer l'en-tête du fichier CSV-like pour Excel
  const headers = Object.keys(data[0]);
  
  // Créer les lignes de données
  const rows = data.map(item => 
    headers.map(header => {
      const value = item[header];
      // Échapper les guillemets et envelopper dans des guillemets si nécessaire
      if (value === null || value === undefined) return '';
      return typeof value === 'string' && (value.includes(',') || value.includes('"') || value.includes('\n'))
        ? `"${value.replace(/"/g, '""')}"` 
        : value;
    }).join(',')
  );

  // Créer le contenu CSV
  const csvContent = [
    headers.join(','),
    ...rows
  ].join('\n');

  // Télécharger le fichier
  downloadFile(csvContent, `${fileName}.csv`, 'text/csv;charset=utf-8;');
}

/**
 * Fonction avancée pour exporter en Excel avec formatage
 * (Utilise SheetJS si disponible)
 * 
 * @param {Array<Object>} data - Les données à exporter
 * @param {string} fileName - Le nom du fichier
 * @param {Object} options - Options de formatage
 */
export function exportToExcelAdvanced(data, fileName = 'export', options = {}) {
  const {
    sheetName = 'Sheet1',
    columns = null,
    headerStyle = true
  } = options;

  // Vérifier si SheetJS est chargé
  if (typeof XLSX === 'undefined') {
    console.warn('SheetJS (XLSX) n\'est pas chargé. Utilisation du format CSV simple.');
    return exportToExcel(data, fileName, sheetName);
  }

  // Préparer les données
  const exportData = columns 
    ? data.map(item => {
        const newItem = {};
        columns.forEach(col => {
          newItem[col.label || col.key] = item[col.key];
        });
        return newItem;
      })
    : data;

  // Créer le workbook
  const worksheet = XLSX.utils.json_to_sheet(exportData);
  
  // Appliquer le style à l'en-tête si demandé
  if (headerStyle) {
    const range = XLSX.utils.decode_range(worksheet['!ref']);
    for (let C = range.s.c; C <= range.e.c; ++C) {
      const address = XLSX.utils.encode_cell({ r: 0, c: C });
      if (!worksheet[address]) continue;
      worksheet[address].s = {
        font: { bold: true },
        fill: { fgColor: { rgb: 'FFD9D9D9' } },
        alignment: { horizontal: 'center', vertical: 'center' }
      };
    }
  }

  // Ajuster la largeur des colonnes
  worksheet['!cols'] = Object.keys(exportData[0] || {}).map(() => ({ width: 15 }));

  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, sheetName);

  // Télécharger le fichier
  XLSX.writeFile(workbook, `${fileName}.xlsx`);
}

/**
 * Fonction utilitaire pour télécharger un fichier
 * 
 * @param {string} content - Le contenu du fichier
 * @param {string} fileName - Le nom du fichier
 * @param {string} contentType - Le type MIME
 */
function downloadFile(content, fileName, contentType = 'text/plain') {
  const blob = new Blob([content], { type: contentType });
  const link = document.createElement('a');
  const url = URL.createObjectURL(blob);
  
  link.setAttribute('href', url);
  link.setAttribute('download', fileName);
  link.style.visibility = 'hidden';
  
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  
  // Libérer la mémoire
  URL.revokeObjectURL(url);
}

/**
 * Exporter depuis un tableau HTML
 * 
 * @param {string} tableSelector - Sélecteur CSS de la table
 * @param {string} fileName - Nom du fichier
 */
export function exportTableToExcel(tableSelector, fileName = 'export') {
  const table = document.querySelector(tableSelector);
  
  if (!table) {
    alert('Table non trouvée');
    return;
  }

  // Extraire les données du tableau
  const rows = Array.from(table.querySelectorAll('tr'));
  const data = rows.map(row => {
    const cells = Array.from(row.querySelectorAll('td, th'));
    const rowData = {};
    
    cells.forEach((cell, index) => {
      const header = rows[0].querySelectorAll('th, td')[index]?.textContent.trim();
      rowData[header || `Col${index}`] = cell.textContent.trim();
    });
    
    return rowData;
  });

  // Supprimer la première ligne si c'est l'en-tête
  if (data.length > 0 && Object.keys(data[0]).some(key => rows[0].querySelector('th'))) {
    data.shift();
  }

  exportToExcel(data, fileName);
}
