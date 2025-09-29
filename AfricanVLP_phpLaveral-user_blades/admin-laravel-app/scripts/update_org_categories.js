const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.sql');
const jsonPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.json');

function normalizeName(name) {
  return name
    .toLowerCase()
    .replace(/\s+/g, ' ')
    .replace(/^\s+|\s+$/g, '')
    .replace(/[’']/g, "'");
}

function parseSqlForTypeMap(sql) {
  const map = new Map();
  // Match tuples in INSERT statements: (id, organization_type_id, 'name', ...)
  // This is a heuristic; names use single quotes and may contain commas. We rely on the fact that name is the 3rd field and quoted.
  const insertRegex = /\((\s*\d+\s*),(\s*\d+|NULL\s*),\s*'((?:[^']|''|\\')*)'/g;
  let match;
  while ((match = insertRegex.exec(sql)) !== null) {
    const orgTypeRaw = match[2].trim();
    const nameRaw = match[3]
      .replace(/''/g, "'")
      .replace(/\\'/g, "'");
    const key = normalizeName(nameRaw);
    const orgType = orgTypeRaw.toUpperCase() === 'NULL' ? null : parseInt(orgTypeRaw, 10);
    if (!map.has(key)) {
      map.set(key, orgType);
    }
  }
  return map;
}

function main() {
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const json = JSON.parse(fs.readFileSync(jsonPath, 'utf8'));

  const nameToType = parseSqlForTypeMap(sql);

  let updated = 0;
  let matched = 0;
  let missing = 0;

  for (const org of json) {
    if (!org || typeof org.name !== 'string') continue;
    const key = normalizeName(org.name);
    if (nameToType.has(key)) {
      matched += 1;
      const newVal = nameToType.get(key);
      if (org.organization_category_id !== newVal) {
        org.organization_category_id = newVal;
        updated += 1;
      }
    } else {
      missing += 1;
    }
  }

  fs.writeFileSync(jsonPath, JSON.stringify(json, null, 2));
  console.log(JSON.stringify({ matched, updated, missing }, null, 2));
}

main();



