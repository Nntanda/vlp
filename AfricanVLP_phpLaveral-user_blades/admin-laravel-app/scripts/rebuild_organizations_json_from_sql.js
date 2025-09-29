/*
 Rebuild organizations JSON from database/data/organizations.sql
 Output: database/data/organizations_from_sql.json
*/

const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.sql');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_from_sql.json');

function unescapeSqlString(s) {
  return s
    .replace(/\\n/g, '\n')
    .replace(/\\r/g, '\r')
    .replace(/\\t/g, '\t')
    .replace(/\\'/g, "'")
    .replace(/\\\\/g, '\\');
}

function normalizeStatus(n) {
  // SQL uses int (1=active?), map conservative values
  if (n === 1) return 'active';
  if (n === 0) return 'inactive';
  if (n === 2) return 'inactive';
  return 'pending';
}

function toFloatOrNull(v) {
  if (v == null || v === '') return null;
  const n = parseFloat(v);
  return Number.isFinite(n) ? n : null;
}

function parseDateYearOrNull(s) {
  if (!s) return null;
  const m = String(s).match(/^(\d{4})/);
  return m ? parseInt(m[1], 10) : null;
}

function parseInsertTuples(sql) {
  const valuesSectionRegex = /INSERT INTO `organizations`[\s\S]*?VALUES\s*([\s\S]*?);/gi;
  const tuples = [];
  let section;
  while ((section = valuesSectionRegex.exec(sql)) !== null) {
    const body = section[1];
    // Very tolerant tuple tokenizer: balances parentheses at top level
    let i = 0, depth = 0, start = -1;
    while (i < body.length) {
      const ch = body[i];
      if (ch === '(' && depth === 0) { start = i; depth = 1; i++; continue; }
      if (ch === '(') { depth++; i++; continue; }
      if (ch === ')') { depth--; if (depth === 0 && start >= 0) { tuples.push(body.slice(start, i + 1)); start = -1; } i++; continue; }
      i++;
    }
  }
  return tuples;
}

function splitCsvPreservingStrings(tuple) {
  // remove surrounding parentheses
  const s = tuple.trim().replace(/^\(/, '').replace(/\)$/,'');
  const out = [];
  let cur = '';
  let i = 0;
  let inStr = false;
  while (i < s.length) {
    const ch = s[i];
    if (inStr) {
      if (ch === "'" && s[i - 1] !== '\\') { inStr = false; cur += ch; i++; continue; }
      cur += ch; i++; continue;
    }
    if (ch === "'") { inStr = true; cur += ch; i++; continue; }
    if (ch === ',') { out.push(cur.trim()); cur = ''; i++; continue; }
    cur += ch; i++;
  }
  if (cur.length) out.push(cur.trim());
  return out;
}

function stripQuotes(val) {
  if (val === 'NULL' || val === 'null' || val == null) return null;
  const m = val.match(/^'(.*)'$/s);
  if (m) return unescapeSqlString(m[1]);
  // numeric
  if (/^[-+]?\d+(?:\.\d+)?$/.test(val)) return val;
  return val;
}

function buildJsonFromSql(sql) {
  const tuples = parseInsertTuples(sql);
  const items = [];
  for (const t of tuples) {
    const cols = splitCsvPreservingStrings(t).map(stripQuotes);
    // Expect legacy columns as defined in SQL dump
    // [0] id, [1] organization_type_id, [2] name, [3] about, [4] country_id, [5] city_id,
    // [6] logo, [7] institution_type_id, [8] government_affliliation, [9] category_id,
    // [10] date_of_establishment, [11] address, [12] lat, [13] lng,
    // [14] email, [15] phone_number, [16] website, [17] facebook_url, [18] instagram_url, [19] twitter_url,
    // [20] user_id, [21] status, [22] is_verified, [23] created, [24] modified, ... many nulls we ignore
    const id = parseInt(cols[0], 10);
    const name = cols[2] ? String(cols[2]) : null;
    const about = cols[3] ? String(cols[3]) : null;
    const country_id = cols[4] ? parseInt(cols[4], 10) : null;
    const city_id = cols[5] ? parseInt(cols[5], 10) : null;
    const logo = cols[6] ? String(cols[6]) : null;
    const institution_type_id = cols[7] ? parseInt(cols[7], 10) : null;
    const category_id = cols[9] ? parseInt(cols[9], 10) : null;
    const date_of_establishment = cols[10] ? String(cols[10]) : null;
    const address = cols[11] ? String(cols[11]) : null;
    const lat = cols[12] != null ? String(cols[12]) : null;
    const lng = cols[13] != null ? String(cols[13]) : null;
    const email = cols[14] ? String(cols[14]) : null;
    const phone_number = cols[15] ? String(cols[15]) : null;
    const website = cols[16] ? String(cols[16]) : null;
    const facebook_url = cols[17] ? String(cols[17]) : null;
    const instagram_url = cols[18] ? String(cols[18]) : null;
    const twitter_url = cols[19] ? String(cols[19]) : null;
    const statusInt = cols[21] != null ? parseInt(cols[21], 10) : null;
    const isVerifiedInt = cols[22] != null ? parseInt(cols[22], 10) : 0;

    const item = {
      id,
      name,
      description: about,
      email,
      phone_number,
      website,
      address,
      organization_category_id: category_id ?? null,
      institution_type_id: institution_type_id ?? null,
      logo,
      status: normalizeStatus(statusInt ?? 0),
      is_verified: isVerifiedInt === 1,
      is_featured: false,
      facebook_url,
      twitter_url,
      linkedin_url: null,
      instagram_url,
      latitude: toFloatOrNull(lat),
      longitude: toFloatOrNull(lng),
      established_year: parseDateYearOrNull(date_of_establishment),
      employee_count: null,
      volunteers_engaged: null,
      volunteers_male: null,
      volunteers_female: null,
      people_served_per_year: null,
      average_volunteer_hours: null,
      proof_of_existence: null,
      // Prefer direct IDs so seeder can support them; names unknown in SQL
      city_id,
      country_id,
    };
    items.push(item);
  }
  // Sort by id
  items.sort((a, b) => a.id - b.id);
  return items;
}

function main() {
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const items = buildJsonFromSql(sql);
  fs.writeFileSync(outPath, JSON.stringify(items, null, 2) + '\n', 'utf8');
  console.log(JSON.stringify({ output: outPath, total: items.length }, null, 2));
}

main();


