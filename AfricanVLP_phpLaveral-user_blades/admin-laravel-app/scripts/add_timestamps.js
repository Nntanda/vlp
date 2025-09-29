const fs = require('fs');
const path = require('path');

const citiesPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.json');

function addTimestamps() {
  console.log('Reading cities.json...');
  const cities = JSON.parse(fs.readFileSync(citiesPath, 'utf8'));
  
  console.log('Adding timestamp fields to all cities...');
  let updatedCount = 0;
  const now = new Date().toISOString().slice(0, 19).replace('T', ' '); // Laravel datetime format
  
  for (const city of cities) {
    let updated = false;
    
    if (!city.hasOwnProperty('created_at')) {
      city.created_at = now;
      updated = true;
    }
    
    if (!city.hasOwnProperty('updated_at')) {
      city.updated_at = now;
      updated = true;
    }
    
    if (!city.hasOwnProperty('deleted_at')) {
      city.deleted_at = null;
      updated = true;
    }
    
    if (updated) {
      updatedCount++;
    }
  }
  
  console.log('Writing updated cities.json...');
  fs.writeFileSync(citiesPath, JSON.stringify(cities, null, 2));
  
  console.log(`✓ Successfully added timestamp fields to ${updatedCount} cities`);
  console.log(`Total cities: ${cities.length}`);
}

addTimestamps();