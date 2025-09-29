const fs = require('fs');
const path = require('path');

const citiesPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.json');

function addSettingsField() {
  console.log('Reading cities.json...');
  const cities = JSON.parse(fs.readFileSync(citiesPath, 'utf8'));
  
  console.log('Adding settings field to all cities...');
  let updatedCount = 0;
  
  for (const city of cities) {
    if (!city.hasOwnProperty('settings')) {
      city.settings = null;
      updatedCount++;
    }
  }
  
  console.log('Writing updated cities.json...');
  fs.writeFileSync(citiesPath, JSON.stringify(cities, null, 2));
  
  console.log(`✓ Successfully added settings field to ${updatedCount} cities`);
  console.log(`Total cities: ${cities.length}`);
}

addSettingsField();