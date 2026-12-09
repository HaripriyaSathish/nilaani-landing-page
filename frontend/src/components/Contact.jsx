import { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { useSettings, useEnquiry, isOn, lines } from '../lib/content';
import Icon from '../lib/icons';
import { SectionHead, Reveal, Arrow, stagger, fadeUp, ease } from './ui';
import { LIMITS, onlyLetters, onlyDigits, emailChars, validateName, validateEmail, validatePhone, validateService, validateMessage, collectErrors } from '../lib/validate';

const empty = { name: '', email: '', phone: '', service: '', message: '', website: '' };

export default function Contact() {
  const s = useSettings();
  const { prefill } = useEnquiry();
  const [f, setF] = useState(empty);
  const [extra, setExtra] = useState({ source: 'contact', meta: null });
  const [errors, setErrors] = useState({});
  const [state, setState] = useState('idle'); // idle | sending | done | error
  const [result, setResult] = useState(null);
  const [flash, setFlash] = useState(false);

  useEffect(() => {
    if (!prefill) return;
    setF(v => ({ ...v, service: prefill.service ?? v.service, message: prefill.message ?? v.message }));
    setExtra({ source: prefill.source || 'contact', meta: prefill.meta || null });
    setFlash(true);
    const t = setTimeout(() => setFlash(false), 1600);
    return () => clearTimeout(t);
  }, [prefill]);

  const filters = { name: onlyLetters, phone: onlyDigits, email: emailChars, message: v => v.slice(0, LIMITS.msgMax) };
  const set = k => e => { const v = filters[k] ? filters[k](e.target.value) : e.target.value; setF({ ...f, [k]: v }); setErrors({ ...errors, [k]: undefined }); };

  const serviceOptions = [...lines(s('form_services')), ...(f.service && !lines(s('form_services')).includes(f.service) ? [f.service] : [])];
  const check = (k, v = f[k]) => ({
    name: () => validateName(v), email: () => validateEmail(v), phone: () => validatePhone(v),
    service: () => validateService(v, serviceOptions), message: () => validateMessage(v),
  })[k]?.() || '';
  // validate a field when the visitor leaves it
  const blur = k => () => { if (f[k] !== '') setErrors(er => ({ ...er, [k]: check(k) || undefined })); };

  const validate = () => {
    const e = collectErrors({ name: check('name'), email: check('email'), phone: check('phone'), service: check('service'), message: check('message') });
    setErrors(e);
    if (Object.keys(e).length) document.querySelector('.enquiry-form .has-err input, .enquiry-form .has-err select, .enquiry-form .has-err textarea')?.focus();
    return !Object.keys(e).length;
  };

  const submit = async e => {
    e.preventDefault();
    if (!validate()) return;
    setState('sending');
    try {
      const r = await fetch('/api/enquiry.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ ...f, name: f.name.trim(), email: f.email.trim().toLowerCase(), message: f.message.trim(), ...extra }),
      });
      const j = await r.json().catch(() => ({}));
      if (!r.ok || !j.ok) {
        if (j.fields) setErrors(j.fields);
        throw new Error(j.error || 'Something went wrong. Please call us directly.');
      }
      setResult(j);
      setState('done');
      setF(empty);
      setExtra({ source: 'contact', meta: null });
    } catch (err) {
      setResult({ error: err.message });
      setState('error');
    }
  };

  const tel = n => `tel:${n.replace(/[^\d+]/g, '')}`;
  if (!isOn(s('contact_enabled'))) return null;

  return (
    <section className="contact section" id="contact">
      <div className="contact-bg" style={{ backgroundImage: `url(${s('contact_bg')})` }} role="img" aria-label={s('contact_bg_alt')} />
      <div className="container">
        <motion.div className="contact-card" initial={{ opacity: 0, y: 70 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true, margin: '-80px' }} transition={{ duration: 1, ease }}>
          <div className="contact-info">
            <SectionHead eyebrow={s('contact_eyebrow')} heading={s('contact_heading')} subtext={s('contact_subtext')} align="left" light lines="left" />
            <motion.ul className="info-list" variants={stagger(0.1, 0.2)} initial="hidden" whileInView="show" viewport={{ once: true }}>
              <motion.li variants={fadeUp}>
                <span className="info-ic"><Icon name="NeplPhone" size={20} /></span>
                <div>
                  <a href={tel(s('contact_phone'))}>{s('contact_phone')}</a>
                  {s('contact_phone2') && <a href={tel(s('contact_phone2'))}>{s('contact_phone2')}</a>}
                </div>
              </motion.li>
              <motion.li variants={fadeUp}>
                <span className="info-ic"><Icon name="NeplMail" size={20} /></span>
                <div>
                  {s('contact_email1') && <a href={`mailto:${s('contact_email1')}`}>{s('contact_email1')}</a>}
                  {s('contact_email2') && <a href={`mailto:${s('contact_email2')}`}>{s('contact_email2')}</a>}
                </div>
              </motion.li>
              <motion.li variants={fadeUp}>
                <span className="info-ic"><Icon name="NeplPin" size={20} /></span>
                <div><address>{s('contact_address')}</address></div>
              </motion.li>
            </motion.ul>
          </div>

          <form className={`enquiry-form ${flash ? 'flash' : ''}`} onSubmit={submit} noValidate>
            <h3>{s('form_title')}</h3>
            <div className="hp" aria-hidden="true"><input tabIndex={-1} autoComplete="off" value={f.website} onChange={set('website')} name="website" /></div>
            <div className="f-grid">
              <Field label="Your Name *" error={errors.name}><input value={f.name} onChange={set('name')} onBlur={blur('name')} autoComplete="name" placeholder="Letters only" aria-invalid={!!errors.name} /></Field>
              <Field label="Your Email *" error={errors.email}><input type="email" value={f.email} onChange={set('email')} onBlur={blur('email')} autoComplete="email" placeholder="name@company.com" aria-invalid={!!errors.email} /></Field>
              <Field label="Phone Number *" error={errors.phone}><input type="tel" inputMode="numeric" value={f.phone} onChange={set('phone')} onBlur={blur('phone')} autoComplete="tel-national" placeholder="10-digit mobile number" aria-invalid={!!errors.phone} /></Field>
              <Field label="Service Required *" error={errors.service}>
                <select value={f.service} onChange={set('service')} onBlur={blur('service')} aria-invalid={!!errors.service}>
                  <option value="">Select Service</option>
                  {lines(s('form_services')).map(o => <option key={o}>{o}</option>)}
                  {f.service && !lines(s('form_services')).includes(f.service) && <option>{f.service}</option>}
                </select>
              </Field>
              <Field label="Your Message *" error={errors.message} full counter={`${f.message.trim().length}/${LIMITS.msgMax}`}>
                <textarea rows={4} value={f.message} onChange={set('message')} onBlur={blur('message')} maxLength={LIMITS.msgMax} placeholder={s('form_message_placeholder')} aria-invalid={!!errors.message} />
              </Field>
            </div>
            <button className={`btn btn-primary btn-block submit ${state === 'sending' ? 'sending' : ''}`} disabled={state === 'sending'}>
              {state === 'sending' ? <><span className="spinner" /> Sending…</> : <>{s('form_button')} <Arrow /></>}
            </button>
            <AnimatePresence>
              {state === 'error' && (
                <motion.p className="form-err" initial={{ opacity: 0, y: -6 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0 }}>{result?.error}</motion.p>
              )}
            </AnimatePresence>
          </form>
        </motion.div>
      </div>

      <AnimatePresence>
        {state === 'done' && (
          <motion.div className="success-modal" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setState('idle')}>
            <motion.div className="success-box" initial={{ scale: 0.7, y: 40 }} animate={{ scale: 1, y: 0 }} exit={{ scale: 0.9, opacity: 0 }} transition={{ type: 'spring', stiffness: 220, damping: 18 }} onClick={e => e.stopPropagation()} role="dialog" aria-modal="true">
              <svg className="success-check" viewBox="0 0 52 52"><circle cx="26" cy="26" r="24" /><path d="M15 27l7 7 15-16" /></svg>
              <h3>Enquiry Sent!</h3>
              <p>{result?.message}</p>
              <div className="success-actions">
                {result?.whatsapp_url && (
                  <a className="btn btn-wa" href={result.whatsapp_url} target="_blank" rel="noopener noreferrer" onClick={() => setState('idle')}>
                    <WaIcon /> Also send on WhatsApp
                  </a>
                )}
                <button className="btn btn-light" onClick={() => setState('idle')}>Close</button>
              </div>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </section>
  );
}

function Field({ label, error, full, counter, children }) {
  return (
    <label className={`f-field ${full ? 'full' : ''} ${error ? 'has-err' : ''}`}>
      <span>{label}{counter && <em className="f-count">{counter}</em>}</span>
      {children}
      <AnimatePresence>{error && <motion.small initial={{ opacity: 0, y: -4 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0 }}>{error}</motion.small>}</AnimatePresence>
    </label>
  );
}

export function WaIcon({ size = 20 }) {
  return (
    <svg width={size} height={size} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.32l-.34-.2-3.57.94.95-3.48-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.23-9.43 9.44-9.43a9.37 9.37 0 0 1 6.67 2.77 9.37 9.37 0 0 1 2.76 6.67c0 5.2-4.23 9.43-9.44 9.43zm8.03-17.47A11.3 11.3 0 0 0 12.05.7C5.79.7.7 5.79.7 12.05c0 2 .52 3.95 1.52 5.67L.6 23.6l6.01-1.58a11.3 11.3 0 0 0 5.43 1.38h.01c6.26 0 11.35-5.09 11.35-11.35 0-3.03-1.18-5.88-3.32-8.02z" />
    </svg>
  );
}
