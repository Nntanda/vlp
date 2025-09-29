const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.sql');
const countriesPath = path.resolve(__dirname, '..', 'database', 'data', 'countries.json');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_full.json');

const TARGETS = [
  'ONG TIBENA',
  'AGISSONS POUR SAUVER (APS/BÉNIN)'
];

function loadCountryIdToName() {
  try {
    const countries = JSON.parse(fs.readFileSync(countriesPath, 'utf8'));
    const map = new Map();
    for (const c of countries) {
      const id = c.id ?? c.country_id;
      const name = c.name ?? c.country_name ?? c.country ?? null;
      if (id != null && name) map.set(Number(id), name);
    }
    return map;
  } catch {
    return new Map();
  }
}

function splitTupleFields(tuple) {
  const fields = [];
  let i = 0;
  const n = tuple.length;
  while (i < n) {
    while (i < n && /\s|\n|\r/.test(tuple[i])) i++;
    if (i >= n) break;
    if (tuple[i] === '\'') {
      i++;
      let buf = '';
      while (i < n) {
        if (tuple[i] === '\'' && tuple[i + 1] === '\'') { buf += '\''; i += 2; continue; }
        if (tuple[i] === '\\' && tuple[i + 1] === '\'') { buf += '\''; i += 2; continue; }
        if (tuple[i] === '\'') { i++; break; }
        buf += tuple[i++];
      }
      fields.push(buf);
    } else {
      let start = i;
      let depth = 0;
      while (i < n) {
        if (tuple[i] === '(') depth++;
        if (tuple[i] === ')') { if (depth === 0) break; depth--; }
        if (tuple[i] === ',' && depth === 0) break;
        i++;
      }
      fields.push(tuple.slice(start, i).trim());
    }
    while (i < n && tuple[i] !== ',') i++;
    if (tuple[i] === ',') i++;
  }
  return fields;
}

function extractTuples(sql, name) {
  const results = [];
  const namePattern = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const re = new RegExp(`\\((?:[^)]|'[^']*')*${namePattern}(?:[^)]|'[^']*')*\\)`, 'g');
  let m;
  while ((m = re.exec(sql)) !== null) {
    results.push(m[0]);
  }
  return results;
}

function buildRecord(fields, countryIdToName) {
  const get = (i) => fields[i] ?? null;
  const organization_type_id = (get(1) && get(1).toUpperCase && get(1).toUpperCase() !== 'NULL') ? Number(get(1)) : null;
  const name = get(2) || null;
  const about = get(3) || null;
  const country_id = (get(4) && get(4).toUpperCase && get(4).toUpperCase() !== 'NULL') ? Number(get(4)) : null;
  const city_id = (get(5) && get(5).toUpperCase && get(5).toUpperCase() !== 'NULL') ? Number(get(5)) : null;
  const logo = (get(6) && get(6).toUpperCase && get(6).toUpperCase() !== 'NULL') ? get(6) : null;
  const institution_type_id = (get(7) && get(7).toUpperCase && get(7).toUpperCase() !== 'NULL') ? Number(get(7)) : null;
  const address = (get(11) && get(11).toUpperCase && get(11).toUpperCase() !== 'NULL') ? get(11) : null;
  const lat = (get(12) && get(12).toUpperCase && get(12).toUpperCase() !== 'NULL' && get(12) !== '') ? Number(get(12)) : null;
  const lng = (get(13) && get(13).toUpperCase && get(13).toUpperCase() !== 'NULL' && get(13) !== '') ? Number(get(13)) : null;
  const email = (get(14) && get(14).toUpperCase && get(14).toUpperCase() !== 'NULL') ? get(14) : null;
  const phone_number = (get(15) && get(15).toUpperCase && get(15).toUpperCase() !== 'NULL') ? get(15) : null;
  const website = (get(16) && get(16).toUpperCase && get(16).toUpperCase() !== 'NULL') ? get(16) : null;
  const facebook_url = (get(17) && get(17).toUpperCase && get(17).toUpperCase() !== 'NULL') ? get(17) : null;
  const instagram_url = (get(18) && get(18).toUpperCase && get(18).toUpperCase() !== 'NULL') ? get(18) : null;
  const twitter_url = (get(19) && get(19).toUpperCase && get(19).toUpperCase() !== 'NULL') ? get(19) : null;

  return {
    name,
    description: about ?? null,
    email,
    phone_number,
    website,
    address,
    organization_category_id: organization_type_id,
    institution_type_id,
    logo,
    status: 'active',
    is_verified: false,
    is_featured: false,
    facebook_url,
    twitter_url,
    linkedin_url: null,
    instagram_url,
    latitude: lat,
    longitude: lng,
    established_year: null,
    employee_count: null,
    volunteers_engaged: null,
    volunteers_male: null,
    volunteers_female: null,
    people_served_per_year: null,
    average_volunteer_hours: null,
    proof_of_existence: null,
    city_name: null,
    country_name: country_id != null ? (countryIdToName.get(country_id) || null) : null,
  };
}

function normalizeKey(name) {
  return (name || '').toLowerCase().replace(/\s+/g, ' ').trim();
}

function main() {
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const countryIdToName = loadCountryIdToName();
  const out = JSON.parse(fs.readFileSync(outPath, 'utf8'));
  const byKey = new Map(out.map(o => [normalizeKey(o.name), o]));

  let added = 0;
  for (const t of TARGETS) {
    if (byKey.has(normalizeKey(t))) continue;
    const tuples = extractTuples(sql, t);
    if (tuples.length === 0) {
      console.warn(`Not found in SQL: ${t}`);
      continue;
    }
    const fields = splitTupleFields(tuples[0].slice(1, -1));
    const rec = buildRecord(fields, countryIdToName);
    out.push(rec);
    added++;
  }

  fs.writeFileSync(outPath, JSON.stringify(out, null, 2));
  console.log(JSON.stringify({ added }, null, 2));
}

main();



