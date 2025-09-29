const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.sql');
const orgSqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_2.sql');
const countriesPath = path.resolve(__dirname, '..', 'database', 'data', 'countries.json');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.json');

function loadCountryMapping() {
  try {
    const countries = JSON.parse(fs.readFileSync(countriesPath, 'utf8'));
    const map = new Map();
    
    // Create mapping from country name to ISO and other details
    for (const country of countries) {
      if (country && country.id !== undefined) {
        map.set(Number(country.id), {
          iso: country.iso,
          name: country.name,
          nicename: country.nicename
        });
      }
    }
    return map;
  } catch (e) {
    console.error('Error loading countries:', e);
    return new Map();
  }
}

function unescapeSqlString(s) {
  if (s == null) return s;
  return String(s)
    .replace(/\\'/g, "'")
    .replace(/\\"/g, '"')
    .replace(/\\\\/g, '\\')
    .replace(/\\n/g, '\n')
    .replace(/\\r/g, '\r')
    .replace(/\\t/g, '\t');
}

function splitTupleFields(tuple) {
  const fields = [];
  let i = 0;
  const n = tuple.length;
  while (i < n) {
    // skip spaces
    while (i < n && /\s|\n|\r/.test(tuple[i])) i++;
    if (i >= n) break;
    let ch = tuple[i];
    if (ch === '\'') {
      // quoted string
      i++;
      let buf = '';
      while (i < n) {
        if (tuple[i] === '\'' && tuple[i + 1] === '\'') {
          buf += '\'';
          i += 2;
          continue;
        }
        if (tuple[i] === '\\' && tuple[i + 1] === '\'') {
          buf += '\'';
          i += 2;
          continue;
        }
        if (tuple[i] === '\'') {
          i++;
          break;
        }
        buf += tuple[i++];
      }
      fields.push(buf);
    } else {
      // unquoted token until comma or end
      let start = i;
      let depth = 0;
      while (i < n) {
        if (tuple[i] === '(') depth++;
        if (tuple[i] === ')') {
          if (depth === 0) break;
          depth--;
        }
        if (tuple[i] === ',' && depth === 0) break;
        i++;
      }
      const token = tuple.slice(start, i).trim();
      fields.push(token);
    }
    // skip to next field (comma)
    while (i < n && tuple[i] !== ',') i++;
    if (tuple[i] === ',') i++;
  }
  return fields;
}

function parseSql(sql) {
  const results = [];
  const valuesBlocks = sql.split(/INSERT INTO `cities`[^]*?VALUES/).slice(1);
  
  for (const block of valuesBlocks) {
    let i = 0;
    const n = block.length;
    while (i < n) {
      // advance to next '('
      while (i < n && block[i] !== '(') i++;
      if (i >= n) break;
      let start = i;
      let depth = 0;
      let inStr = false;
      i++; depth = 1;
      while (i < n && depth > 0) {
        const ch = block[i];
        const prev = block[i - 1];
        if (!inStr && ch === '\'') { inStr = true; i++; continue; }
        if (inStr && ch === '\'' && prev !== '\\') { inStr = false; i++; continue; }
        if (!inStr && ch === '(') depth++;
        if (!inStr && ch === ')') depth--;
        i++;
      }
      const end = i; // position after ')'
      const tuple = block.slice(start + 1, end - 1); // inside parentheses
      const fields = splitTupleFields(tuple);
      const get = (idx) => fields[idx] ?? null;
      
      // Parse fields: (id, country_id, name, status, created, modified)
      const id = get(0) ? Number(get(0)) : null;
      const country_id = (get(1) && get(1).toUpperCase() !== 'NULL') ? Number(get(1)) : null;
      const name = get(2) || null;
      const status = (get(3) && get(3).toUpperCase() !== 'NULL') ? Number(get(3)) : null;
      
      if (id && name) {
        results.push({
          id,
          country_id,
          name: unescapeSqlString(name),
          status: status === 1 ? 'active' : 'inactive'
        });
      }
    }
  }
  return results;
}

function convertToJsonFormat(cities, countryMapping) {
  const jsonCities = [];
  
  for (const city of cities) {
    const country = countryMapping.get(city.country_id);
    
    // Create the JSON format to match existing cities.json structure
    const jsonCity = {
      country_iso: country ? country.iso : null,
      name: city.name,
      state_province: null, // Not available in SQL data
      latitude: null, // Not available in SQL data
      longitude: null, // Not available in SQL data
      population: null, // Not available in SQL data
      timezone: null, // Not available in SQL data
      status: city.status,
      country_id: city.country_id,
      id: city.id
    };
    
    jsonCities.push(jsonCity);
  }
  
  return jsonCities;
}

function main() {
  console.log('Loading countries mapping...');
  const countryMapping = loadCountryMapping();
  console.log(`Loaded ${countryMapping.size} countries`);
  
  console.log('Reading cities SQL file...');
  const sql = fs.readFileSync(sqlPath, 'utf8');
  
  console.log('Parsing SQL data...');
  const cities = parseSql(sql);
  console.log(`Parsed ${cities.length} cities from SQL`);
  
  console.log('Converting to JSON format...');
  const jsonCities = convertToJsonFormat(cities, countryMapping);
  
  console.log('Writing to JSON file...');
  fs.writeFileSync(outPath, JSON.stringify(jsonCities, null, 2));
  
  console.log(`Successfully created ${outPath} with ${jsonCities.length} cities`);
  
  // Verify Bryanston is included
  const bryanstonCity = jsonCities.find(city => city.name === 'Bryanston');
  if (bryanstonCity) {
    console.log('✓ Bryanston is included in the new cities.json');
  } else {
    console.log('✗ Bryanston is still missing');
  }
}

main();