/** POST an enquiry to the PHP backend. Throws Error with .fields on validation errors. */
export async function sendEnquiry(payload) {
  const r = await fetch('/api/enquiry.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify(payload),
  });
  const j = await r.json().catch(() => ({}));
  if (!r.ok || !j.ok) {
    const err = new Error(j.error || 'Something went wrong. Please call us directly.');
    err.fields = j.fields || {};
    throw err;
  }
  return j;
}

/* ---------- Arc flash & system study estimator ---------- */
const kv = v => {
  const m = String(v).match(/([\d.]+)\s*kV/i);
  return m ? parseFloat(m[1]) : 0.415; // LT (415 V)
};

/**
 * Builds an indicative scope for the selected inputs.
 * Returns { studies: [{name, why}], days: [min,max], complexity, buses, summary }
 */
export function estimateStudy({ voltage, category, block, daily }) {
  const v = kv(voltage);
  const cat = String(category || '');
  const studies = [
    { name: 'Load Flow & Short Circuit Study', why: 'Fault levels and equipment duty ratings' },
    { name: 'Arc Flash Study (IEEE 1584)', why: 'Incident energy, PPE category and arc flash labels' },
  ];
  if (v >= 11 || /Substation|Industrial/.test(cat)) studies.push({ name: 'Relay Coordination Study', why: 'Protection settings and selectivity' });
  if (/Solar|Industrial/.test(cat)) studies.push({ name: 'Harmonic Analysis', why: 'Inverter / VFD harmonics and filter sizing' });
  if (/Solar/.test(cat)) studies.push({ name: 'Grid Compliance & Power Evacuation', why: 'Interconnection and evacuation studies' });
  if (v >= 33 || /Substation/.test(cat)) studies.push({ name: 'Earthing / Grounding Study', why: 'Step & touch potential (IEEE 80)' });
  if (/Commercial|MEP/.test(cat)) studies.push({ name: 'Electrical Load Calculation', why: 'Connected / demand load and cable sizing' });

  const loadIdx = ['Up to 100 kW', '100 kW to 500 kW', '500 kW to 1 MW', 'Above 1 MW'].indexOf(block);
  const baseDays = [[5, 7], [7, 10], [10, 15], [15, 25]][loadIdx >= 0 ? loadIdx : 1];
  const extra = (v >= 110 ? 4 : v >= 33 ? 2 : 0) + Math.max(0, studies.length - 3);
  const days = [baseDays[0] + extra, baseDays[1] + extra];

  const score = (loadIdx >= 0 ? loadIdx : 1) + (v >= 110 ? 2 : v >= 11 ? 1 : 0) + (/Substation|Solar/.test(cat) ? 1 : 0);
  const complexity = score >= 4 ? 'High' : score >= 2 ? 'Medium' : 'Standard';
  const buses = [[4, 8], [8, 15], [15, 30], [30, 60]][loadIdx >= 0 ? loadIdx : 1];

  const dailyKwh = daily ? Math.round(parseFloat(daily) * 24 * 0.6) : null; // ~60% load factor
  return { studies, days, complexity, buses, dailyKwh };
}
