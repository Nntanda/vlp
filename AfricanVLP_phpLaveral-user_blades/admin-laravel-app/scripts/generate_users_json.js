const fs = require('fs');
const path = require('path');

const sqlPath = path.resolve(__dirname, '..', 'database', 'data', 'users.sql');
const outPath = path.resolve(__dirname, '..', 'database', 'data', 'users.json');

function parseInsertLine(line) {
  // Expecting: INSERT INTO u VALUES( ...12 fields... );
  const m = line.match(/INSERT\s+INTO\s+u\s+VALUES\((.*)\);/i);
  if (!m) return null;
  const tuple = m[1];
  // Split 12 fields, with quotes and escaped quotes handled
  const fields = [];
  let i = 0;
  while (i < tuple.length) {
    while (i < tuple.length && /\s/.test(tuple[i])) i++;
    if (i >= tuple.length) break;
    if (tuple[i] === '\'') {
      i++;
      let buf = '';
      while (i < tuple.length) {
        if (tuple[i] === '\'' && tuple[i + 1] === '\'') { buf += '\''; i += 2; continue; }
        if (tuple[i] === '\\' && tuple[i + 1] === '\'') { buf += '\''; i += 2; continue; }
        if (tuple[i] === '\'') { i++; break; }
        buf += tuple[i++];
      }
      fields.push(buf);
    } else {
      let start = i;
      while (i < tuple.length && tuple[i] !== ',') i++;
      fields.push(tuple.slice(start, i).trim());
    }
    while (i < tuple.length && tuple[i] !== ',') i++;
    if (tuple[i] === ',') i++;
  }
  return fields;
}

function toNull(val) {
  if (val == null) return null;
  const t = String(val).trim();
  if (t === '' || t.toUpperCase() === 'NULL') return null;
  return val;
}

function mapGender(g) {
  if (!g) return null;
  const v = String(g).trim().toLowerCase();
  if (v === 'male') return 'male';
  if (v === 'female') return 'female';
  if (v === 'other') return 'other';
  return null;
}

function main() {
  const lines = fs.readFileSync(sqlPath, 'utf8').split(/\r?\n/);
  const users = [];
  for (const line of lines) {
    if (!/^INSERT\s+INTO\s+u\s+VALUES/i.test(line)) continue;
    const fields = parseInsertLine(line);
    if (!fields || fields.length < 12) continue;

    const id = Number(fields[0]);
    const first_name = toNull(fields[1]);
    const last_name = toNull(fields[2]);
    const email = toNull(fields[3]);
    const phone_number = toNull(fields[4]);
    const profile_image = toNull(fields[5]);
    const gender = mapGender(toNull(fields[6]));
    const date_of_birth = toNull(fields[7]);
    const address = toNull(fields[8]);
    const availability = toNull(fields[9]); // Part time / Full time (not used in enum)
    const country_name = toNull(fields[10]);
    const city_name = toNull(fields[11]);

    users.push({
      id,
      first_name,
      last_name,
      email,
      password: null, // to be set by seeder/migration logic when inserting
      phone_number,
      address,
      city_name,
      country_name,
      profile_image,
      profile_image_thumbnail: null,
      profile_image_medium: null,
      profile_image_large: null,
      cv_url: null,
      date_of_birth,
      gender,
      status: 'pending',
      is_admin: false,
      email_verified_at: null,
      email_verification_token: null,
      password_reset_token: null,
      last_login_at: null,
      login_count: 0,
      fcm_token: null,
      volunteer_notification_preferences: null,
      registration_step: 1,
      registration_completed_at: null,
      preferred_language: null,
      time_commitment: null,
      volunteer_mode: null // skip mapping from availability due to enum mismatch
    });
  }
  fs.writeFileSync(outPath, JSON.stringify(users, null, 2));
  console.log(`Wrote ${users.length} users to ${outPath}`);
}

main();


