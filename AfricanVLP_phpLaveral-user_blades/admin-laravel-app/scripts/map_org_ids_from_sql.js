/*
 Maps organization IDs from database/data/organizations.sql into database/data/organizations.json by matching on name.
 Usage:
   node scripts/map_org_ids_from_sql.js
*/

const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.sql');
const jsonPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.json');

function normalizeName(name) {
  if (typeof name !== 'string') return '';
  return name
    .replace(/\s+/g, ' ')
    .replace(/\u00A0/g, ' ')
    .trim();
}

function unescapeSqlString(s) {
  // Handle \\ and \", \", and \' sequences appearing in SQL dump
  return s
    .replace(/\\n/g, '\n')
    .replace(/\\r/g, '\r')
    .replace(/\\t/g, '\t')
    .replace(/\\'/g, "'")
    .replace(/\\\\/g, '\\');
}

function buildIdByNameFromSql(sqlContent) {
  const idByName = new Map();
  // Extract tuples inside INSERT INTO `organizations` ... VALUES (...),(...);
  // We only need first 3 columns: (id, organization_type_id, 'name', ...)
  const valuesSectionRegex = /INSERT INTO `organizations`[\s\S]*?VALUES\s*([\s\S]*?);/gi;
  let sectionMatch;
  while ((sectionMatch = valuesSectionRegex.exec(sqlContent)) !== null) {
    const section = sectionMatch[1];
    // Iterate tuples via a tolerant regex capturing id and name (3rd field)
    const tupleRegex = /\(\s*(\d+)\s*,\s*[^,]*\s*,\s*'((?:[^'\\]|\\.)*)'/g;
    let m;
    while ((m = tupleRegex.exec(section)) !== null) {
      const id = parseInt(m[1], 10);
      const rawName = unescapeSqlString(m[2]);
      const norm = normalizeName(rawName);
      if (norm && !idByName.has(norm)) {
        idByName.set(norm, id);
      }
    }
  }
  return idByName;
}

function main() {
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const json = JSON.parse(fs.readFileSync(jsonPath, 'utf8'));

  const idByName = buildIdByNameFromSql(sql);

  let updated = 0;
  let missingBefore = 0;
  let stillMissing = 0;

  for (const obj of json) {
    if (obj.id === undefined || obj.id === null) {
      missingBefore += 1;
      const norm = normalizeName(obj.name);
      const foundId = idByName.get(norm);
      if (foundId !== undefined) {
        obj.id = foundId;
        updated += 1;
      }
    }
  }

  // Sort by id if present to keep deterministic order
  json.sort((a, b) => {
    const ai = a.id ?? Number.MAX_SAFE_INTEGER;
    const bi = b.id ?? Number.MAX_SAFE_INTEGER;
    if (ai !== bi) return ai - bi;
    const an = normalizeName(a.name);
    const bn = normalizeName(b.name);
    return an.localeCompare(bn);
  });

  // Count remaining missing
  for (const obj of json) {
    if (obj.id === undefined || obj.id === null) stillMissing += 1;
  }

  fs.writeFileSync(jsonPath, JSON.stringify(json, null, 2) + '\n', 'utf8');

  console.log(JSON.stringify({
    total: json.length,
    missing_before: missingBefore,
    updated_from_sql: updated,
    missing_after: stillMissing,
    mapped_sql_names: idByName.size
  }, null, 2));
}

main();


