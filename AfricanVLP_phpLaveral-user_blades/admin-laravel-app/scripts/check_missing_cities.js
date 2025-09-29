const fs = require('fs');
const path = require('path');

const citiesPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.json');
const cities = JSON.parse(fs.readFileSync(citiesPath, 'utf8'));

const missing = cities.filter(c => !c.country_iso).map(c => c.name);
console.log('Missing cities count:', missing.length);
console.log('Missing cities:', missing.join(', '));