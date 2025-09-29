const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_2.sql');
const jsonPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.json');
const countriesPath = path.resolve(__dirname, '..', 'database', 'data', 'countries.json');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_full.json');

function normalizeKey(name) {
  return (name || '')
    .toLowerCase()
    .replace(/\s+/g, ' ')
    .trim()
    .replace(/[’']/g, "'");
}

function unescapeSqlString(s) {
  if (s == null) return s;
  return String(s)
    .replace(/\\n/g, '\n')
    .replace(/\\r/g, '\r')
    .replace(/\\t/g, '\t')
    .replace(/\\0/g, '\0')
    .replace(/\\\\/g, '\\');
}

function loadCountryIdToName() {
  try {
    const countries = JSON.parse(fs.readFileSync(countriesPath, 'utf8'));
    const map = new Map();
    for (const c of countries) {
      if (c && (c.id !== undefined || c.country_id !== undefined)) {
        const id = c.id ?? c.country_id;
        const name = c.name ?? c.country_name ?? c.country ?? null;
        if (id != null && name) map.set(Number(id), name);
      }
    }
    return map;
  } catch (e) {
    return new Map();
  }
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
  // Parse organizations_2.sql format: INSERT INTO o VALUES(id, name, category_id, description, logo, date_established, address, lat, lng, email, phone, website, facebook, twitter, instagram, some_id, status, verified, created, some_flag, country_name, city_name);
  const results = [];
  const valuesBlocks = sql.split(/INSERT INTO o VALUES/).slice(1);
  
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
      
      // Parse fields according to organizations_2.sql structure
      const id = get(0) ? Number(get(0)) : null;
      const name = get(1) || null;
      const category_id = (get(2) && get(2).toUpperCase && get(2).toUpperCase() !== 'NULL') ? Number(get(2)) : null;
      const about = get(3) || null;
      const logo = (get(4) && get(4).toUpperCase && get(4).toUpperCase() !== 'NULL') ? get(4) : null;
      const date_of_establishment = (get(5) && get(5).toUpperCase && get(5).toUpperCase() !== 'NULL') ? get(5) : null;
      const address = (get(6) && get(6).toUpperCase && get(6).toUpperCase() !== 'NULL') ? get(6) : null;
      const lat = (get(7) && get(7).toUpperCase && get(7).toUpperCase() !== 'NULL' && get(7) !== "") ? Number(get(7)) : null;
      const lng = (get(8) && get(8).toUpperCase && get(8).toUpperCase() !== 'NULL' && get(8) !== "") ? Number(get(8)) : null;
      const email = (get(9) && get(9).toUpperCase && get(9).toUpperCase() !== 'NULL') ? get(9) : null;
      const phone_number = (get(10) && get(10).toUpperCase && get(10).toUpperCase() !== 'NULL') ? get(10) : null;
      const website = (get(11) && get(11).toUpperCase && get(11).toUpperCase() !== 'NULL') ? get(11) : null;
      const facebook_url = (get(12) && get(12).toUpperCase && get(12).toUpperCase() !== 'NULL') ? get(12) : null;
      const twitter_url = (get(13) && get(13).toUpperCase && get(13).toUpperCase() !== 'NULL') ? get(13) : null;
      const instagram_url = (get(14) && get(14).toUpperCase && get(14).toUpperCase() !== 'NULL') ? get(14) : null;
      const statusRaw = (get(16) && get(16).toUpperCase && get(16).toUpperCase() !== 'NULL') ? Number(get(16)) : null;
      const is_verifiedRaw = (get(17) && get(17).toUpperCase && get(17).toUpperCase() !== 'NULL') ? Number(get(17)) : null;
      const country_name = (get(20) && get(20).toUpperCase && get(20).toUpperCase() !== 'NULL') ? get(20) : null;
      const city_name = (get(21) && get(21).toUpperCase && get(21).toUpperCase() !== 'NULL') ? get(21) : null;

      results.push({
        id,
        organization_type_id: category_id, // Map category_id to organization_type_id
        name: name != null ? unescapeSqlString(name) : null,
        about: about != null ? unescapeSqlString(about) : null,
        country_id: null, // Not available in organizations_2.sql
        city_id: null, // Not available in organizations_2.sql
        logo: logo != null ? unescapeSqlString(logo) : null,
        institution_type_id: null,
        government_affliliation: null,
        date_of_establishment,
        address: address != null ? unescapeSqlString(address) : null,
        lat,
        lng,
        email: email != null ? unescapeSqlString(email) : null,
        phone_number: phone_number != null ? unescapeSqlString(phone_number) : null,
        website: website != null ? unescapeSqlString(website) : null,
        facebook_url: facebook_url != null ? unescapeSqlString(facebook_url) : null,
        instagram_url: instagram_url != null ? unescapeSqlString(instagram_url) : null,
        twitter_url: twitter_url != null ? unescapeSqlString(twitter_url) : null,
        statusRaw,
        is_verifiedRaw,
        country_name: country_name != null ? unescapeSqlString(country_name) : null,
        city_name: city_name != null ? unescapeSqlString(city_name) : null,
      });
    }
  }
  return results;
}

function main() {
  const existing = JSON.parse(fs.readFileSync(jsonPath, 'utf8'));
  const existingByKey = new Map();
  for (const obj of existing) {
    if (!obj || typeof obj.name !== 'string') continue;
    existingByKey.set(normalizeKey(obj.name), obj);
  }

  const countryIdToName = loadCountryIdToName();
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const rows = parseSql(sql);

  const out = [];
  const seen = new Set();

  for (const row of rows) {
    if (!row.name) continue;
    const key = normalizeKey(row.name);
    if (seen.has(key)) continue;
    seen.add(key);

    const base = existingByKey.get(key);
    const organization_category_id = row.organization_type_id == null ? null : Number(row.organization_type_id);

    // Map fields
    const established_year = row.date_of_establishment && /\d{4}/.test(row.date_of_establishment)
      ? Number(row.date_of_establishment.slice(0, 4))
      : (base && base.established_year != null ? base.established_year : null);
    const country_name = row.country_name || (base ? base.country_name ?? null : null);
    const city_name = row.city_name || (base ? base.city_name ?? null : null);

    const merged = {
      id: base?.id ?? row.id ?? undefined,
      name: base?.name ?? row.name,
      description: base?.description ?? row.about ?? null,
      email: base?.email ?? row.email ?? null,
      phone_number: base?.phone_number ?? row.phone_number ?? null,
      website: base?.website ?? row.website ?? null,
      address: base?.address ?? row.address ?? null,
      organization_category_id: organization_category_id,
      institution_type_id: base?.institution_type_id ?? (row.institution_type_id ?? null),
      logo: base?.logo ?? row.logo ?? null,
      status: base?.status ?? (row.statusRaw === 1 ? 'active' : 'inactive'),
      is_verified: base?.is_verified ?? (row.is_verifiedRaw === 1),
      is_featured: base?.is_featured ?? false,
      facebook_url: base?.facebook_url ?? row.facebook_url ?? null,
      twitter_url: base?.twitter_url ?? row.twitter_url ?? null,
      linkedin_url: base?.linkedin_url ?? null,
      instagram_url: base?.instagram_url ?? row.instagram_url ?? null,
      latitude: base?.latitude ?? row.lat ?? null,
      longitude: base?.longitude ?? row.lng ?? null,
      established_year,
      employee_count: base?.employee_count ?? null,
      volunteers_engaged: base?.volunteers_engaged ?? null,
      volunteers_male: base?.volunteers_male ?? null,
      volunteers_female: base?.volunteers_female ?? null,
      people_served_per_year: base?.people_served_per_year ?? null,
      average_volunteer_hours: base?.average_volunteer_hours ?? null,
      proof_of_existence: base?.proof_of_existence ?? null,
      city_name,
      country_name,
    };

    out.push(merged);
    existingByKey.delete(key);
  }

  // Add remaining existing entries that weren't found in SQL (preserve as-is)
  for (const [, obj] of existingByKey) {
    out.push(obj);
  }

  fs.writeFileSync(outPath, JSON.stringify(out, null, 2));
  console.log(`Wrote ${out.length} records to ${outPath}`);
}

main();


