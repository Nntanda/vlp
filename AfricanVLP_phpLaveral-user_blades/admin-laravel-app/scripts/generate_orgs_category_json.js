const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations.sql');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'organizations_mapped.json');

function normalizeName(name) {
  return name
    .replace(/''/g, "'")
    .replace(/\\'/g, "'")
    .trim();
}

function parse(sql) {
  const records = [];
  const tupleRegex = /\((\s*\d+\s*),(\s*\d+|NULL\s*),\s*'((?:[^']|''|\\')*)'/g;
  let match;
  while ((match = tupleRegex.exec(sql)) !== null) {
    const typeRaw = match[2].trim();
    const nameRaw = normalizeName(match[3]);
    const organization_category_id = typeRaw.toUpperCase() === 'NULL' ? null : parseInt(typeRaw, 10);
    records.push({ name: nameRaw, organization_category_id });
  }
  return records;
}

function main() {
  const sql = fs.readFileSync(sqlPath, 'utf8');
  const records = parse(sql);
  fs.writeFileSync(outPath, JSON.stringify(records, null, 2));
  console.log(`Wrote ${records.length} records to ${outPath}`);
}

main();



