import { useRef, useState, useEffect } from 'react';
import { motion, AnimatePresence, useScroll, useTransform } from 'framer-motion';
import { useSettings, useItems, isOn, useEnquiry, lines } from '../lib/content';
import Icon from '../lib/icons';
import { SectionHead, stagger, ease, Reveal, Arrow, fadeUp } from './ui';
import { estimateStudy, sendEnquiry } from '../lib/api';
import { WaIcon } from './Contact';
import { LIMITS, onlyLetters, onlyDigits, emailChars, validateName, validateEmail, validatePhone, collectErrors } from '../lib/validate';

export function Projects() {
  const s = useSettings();
  const items = useItems('projects');
  if (!isOn(s('projects_enabled'))) return null;
  return (
    <section className="projects section dark" id="projects">
      <div className="dark-grid" />
      <div className="container">
        <SectionHead eyebrow={s('projects_eyebrow')} heading={s('projects_heading')} subtext={s('projects_subtext')} light lines="left" />
        <div className="projects-grid">
          {items.map((it, i) => (
            <motion.article key={it.id} className="project-card"
              initial={{ opacity: 0, y: 80 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true, margin: '-80px' }}
              transition={{ duration: 0.9, ease, delay: i * 0.15 }} whileHover="hover">
              <div className="project-img">
                <motion.div className="reveal-mask" initial={{ scaleY: 1 }} whileInView={{ scaleY: 0 }} viewport={{ once: true }} transition={{ duration: 1.1, ease, delay: 0.2 + i * 0.15 }} />
                <motion.img src={it.image} alt={it.image_alt} loading="lazy" variants={{ hover: { scale: 1.08 } }} transition={{ duration: 0.8, ease }} />
                {it.description && (
                  <motion.div className="project-hover" variants={{ hover: { opacity: 1, y: 0 } }} initial={{ opacity: 0, y: 20 }}>
                    <p>{it.description}</p>
                  </motion.div>
                )}
              </div>
              <div className="project-foot">
                <Icon name={it.icon} size={22} />
                <h3>{it.title}</h3>
              </div>
            </motion.article>
          ))}
        </div>
      </div>
    </section>
  );
}

export function Process() {
  const s = useSettings();
  const items = useItems('process');
  const { open } = useEnquiry();
  if (!isOn(s('process_enabled'))) return null;
  // Steps reveal one after another; the connector line grows in sync
  const STEP = 0.55;
  const stepV = {
    hidden: { opacity: 0, y: 40, scale: 0.9 },
    show: { opacity: 1, y: 0, scale: 1, transition: { duration: 0.6, ease } },
  };
  const numV = {
    hidden: { scale: 0, rotate: -90 },
    show: { scale: 1, rotate: 0, transition: { type: 'spring', stiffness: 260, damping: 16 } },
  };
  const ringV = { hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 0.6, ease, delay: 0.15 } } };
  const textV = { hidden: { opacity: 0, y: 14 }, show: { opacity: 1, y: 0, transition: { duration: 0.5, ease, delay: 0.25 } } };
  return (
    <section className="process section dark" id="process">
      <div className="container">
        <SectionHead eyebrow={s('process_eyebrow')} heading={s('process_heading')} subtext={s('process_subtext')} light />
        <motion.div className="steps" initial="hidden" whileInView="show" viewport={{ once: true, margin: '-120px' }}
          variants={{ hidden: {}, show: { transition: { staggerChildren: STEP, delayChildren: 0.2 } } }}>
          <div className="steps-line">
            <motion.i variants={{ hidden: { scaleX: 0 }, show: { scaleX: 1, transition: { duration: STEP * items.length, ease: 'linear', delay: 0.2 } } }} />
          </div>
          {items.map((it, i) => (
            <motion.div key={it.id} className="step" variants={stepV}>
              <motion.span className="step-num" variants={numV} whileHover={{ scale: 1.1, rotate: 6 }}>
                <span>{it.subtitle || String(i + 1).padStart(2, '0')}</span>
                <svg viewBox="0 0 60 60"><motion.circle cx="30" cy="30" r="28" variants={ringV} /></svg>
              </motion.span>
              <motion.span className="step-ic" variants={textV}><Icon name={it.icon} size={22} /></motion.span>
              <motion.h3 variants={textV}>{it.title}</motion.h3>
              <motion.p variants={textV}>{it.description}</motion.p>
            </motion.div>
          ))}
        </motion.div>
        {s('process_button') && (
          <Reveal className="section-cta"><button className="btn btn-sky" onClick={() => open()}>{s('process_button')} <Arrow /></button></Reveal>
        )}
      </div>
    </section>
  );
}

export function Gallery() {
  const s = useSettings();
  const items = useItems('gallery');
  const [idx, setIdx] = useState(-1);
  useEffect(() => {
    if (idx < 0) return;
    const k = e => {
      if (e.key === 'Escape') setIdx(-1);
      if (e.key === 'ArrowRight') setIdx(i => (i + 1) % items.length);
      if (e.key === 'ArrowLeft') setIdx(i => (i - 1 + items.length) % items.length);
    };
    window.addEventListener('keydown', k);
    return () => window.removeEventListener('keydown', k);
  }, [idx, items.length]);
  if (!isOn(s('gallery_enabled')) || !items.length) return null;
  return (
    <section className="gallery section" id="gallery">
      <div className="container">
        <SectionHead eyebrow={s('gallery_eyebrow')} heading={s('gallery_heading')} subtext={s('gallery_subtext')} />
        <motion.div className="gallery-grid" variants={stagger(0.08)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-60px' }}>
          {items.map((it, i) => (
            <motion.button key={it.id} className={`g-item g${i % 6}`} variants={{ hidden: { opacity: 0, scale: 0.9 }, show: { opacity: 1, scale: 1, transition: { duration: 0.7, ease } } }} onClick={() => setIdx(i)} aria-label={`Open photo: ${it.title}`}>
              <img src={it.image} alt={it.image_alt || it.title} loading="lazy" />
              <span className="g-cap">{it.title}</span>
            </motion.button>
          ))}
        </motion.div>
      </div>
      <AnimatePresence>
        {idx >= 0 && (
          <motion.div className="lightbox" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setIdx(-1)}>
            <motion.img key={idx} src={items[idx].image} alt={items[idx].image_alt || items[idx].title}
              initial={{ scale: 0.85, opacity: 0 }} animate={{ scale: 1, opacity: 1 }} exit={{ scale: 0.9, opacity: 0 }} transition={{ duration: 0.4, ease }}
              onClick={e => e.stopPropagation()} />
            <p>{items[idx].title}</p>
            <button className="lb-btn prev" onClick={e => { e.stopPropagation(); setIdx((idx - 1 + items.length) % items.length); }} aria-label="Previous">‹</button>
            <button className="lb-btn next" onClick={e => { e.stopPropagation(); setIdx((idx + 1) % items.length); }} aria-label="Next">›</button>
            <button className="lb-close" onClick={() => setIdx(-1)} aria-label="Close">×</button>
          </motion.div>
        )}
      </AnimatePresence>
    </section>
  );
}

export function Estimator() {
  const s = useSettings();
  const trust = useItems('trust');
  const [f, setF] = useState({ voltage: '', category: '', block: '', daily: '' });
  const [err, setErr] = useState('');
  const [est, setEst] = useState(null);
  // Daily load: numbers only (max 6 digits + 2 decimals)
  const loadChars = v => { const [a, ...b] = v.replace(/[^\d.]/g, '').split('.'); return (a.slice(0, 6) + (b.length ? '.' + b.join('').slice(0, 2) : '')); };
  const set = k => e => { setF({ ...f, [k]: k === 'daily' ? loadChars(e.target.value) : e.target.value }); setErr(''); };
  const submit = e => {
    e.preventDefault();
    if (!f.voltage || !f.category || !f.block) { setErr('Please select voltage level, project category and block load.'); return; }
    if (f.daily !== '' && !(/^\d{1,6}(\.\d{1,2})?$/.test(f.daily) && Number(f.daily) > 0)) { setErr('Daily load must be a number greater than 0 (kW).'); return; }
    setErr('');
    setEst({ ...estimateStudy(f), input: { ...f } });
  };
  const on = isOn(s('estimator_enabled'));
  return (
    <>
      {on && (
        <section className="estimator section" id="estimator">
          <div className="est-bg" style={{ backgroundImage: `url(${s('estimator_bg')})` }} />
          <div className="container">
            <motion.div className="est-card" initial={{ opacity: 0, y: 70 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true, margin: '-80px' }} transition={{ duration: 1, ease }}>
              <div className="est-left">
                <SectionHead eyebrow={s('estimator_eyebrow')} heading={s('estimator_heading')} subtext={s('estimator_subtext')} align="left" lines="left" />
              </div>
              <motion.form className="est-form" onSubmit={submit} variants={stagger(0.08, 0.2)} initial="hidden" whileInView="show" viewport={{ once: true }}>
                <motion.label variants={fadeUp}><span>Voltage Level</span>
                  <select value={f.voltage} onChange={set('voltage')}><option value="">Select Voltage</option>{lines(s('estimator_voltages')).map(o => <option key={o}>{o}</option>)}</select>
                </motion.label>
                <motion.label variants={fadeUp}><span>Project Category</span>
                  <select value={f.category} onChange={set('category')}><option value="">Select Category</option>{lines(s('estimator_categories')).map(o => <option key={o}>{o}</option>)}</select>
                </motion.label>
                <motion.label variants={fadeUp}><span>Block Load</span>
                  <select value={f.block} onChange={set('block')}><option value="">Select Load</option>{lines(s('estimator_loads')).map(o => <option key={o}>{o}</option>)}</select>
                </motion.label>
                <motion.label variants={fadeUp}><span>Daily Load (kW)</span>
                  <input type="text" inputMode="decimal" placeholder="Enter Load" value={f.daily} onChange={set('daily')} />
                </motion.label>
                <motion.div className="est-actions" variants={fadeUp}>
                  {err && <span className="form-err">{err}</span>}
                  <button className="btn btn-primary">{s('estimator_button')} <Arrow /></button>
                </motion.div>
              </motion.form>
            </motion.div>
          </div>
        </section>
      )}
      <AnimatePresence>{est && <EstimateModal est={est} onClose={() => setEst(null)} />}</AnimatePresence>
      {trust.length > 0 && (
        <div className="trust-strip">
          <div className="marquee">
            {[0, 1].map(k => (
              <div className="marquee-track" key={k} aria-hidden={k === 1}>
                {[...trust, ...trust].map((t, i) => (
                  <span className="trust-item" key={k + '-' + i}><Icon name={t.icon} size={22} />{t.title}</span>
                ))}
              </div>
            ))}
          </div>
        </div>
      )}
    </>
  );
}

export function Faq() {
  const s = useSettings();
  const items = useItems('faqs');
  const [openId, setOpen] = useState(items[0]?.id ?? null);
  if (!isOn(s('faq_enabled')) || !items.length) return null;
  return (
    <section className="faq section" id="faq">
      <div className="container faq-grid">
        <div className="faq-left">
          <SectionHead eyebrow={s('faq_eyebrow')} heading={s('faq_heading')} subtext={s('faq_subtext')} align="left" lines="left" />
          <Reveal className="faq-help" delay={0.2}>
            <span className="sc-icon sm"><Icon name="NeplPhone" size={22} /></span>
            <div><strong>Still have questions?</strong><a href={`tel:${s('contact_phone').replace(/\s/g, '')}`}>{s('contact_phone')}</a></div>
          </Reveal>
        </div>
        <motion.div className="faq-list" variants={stagger(0.07)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-60px' }}>
          {items.map(q => {
            const isOpen = openId === q.id;
            return (
              <motion.div key={q.id} className={`faq-item ${isOpen ? 'open' : ''}`} variants={fadeUp}>
                <button onClick={() => setOpen(isOpen ? null : q.id)} aria-expanded={isOpen}>
                  <h3>{q.title}</h3>
                  <span className="faq-plus"><i /><i /></span>
                </button>
                <AnimatePresence initial={false}>
                  {isOpen && (
                    <motion.div className="faq-a" initial={{ height: 0, opacity: 0 }} animate={{ height: 'auto', opacity: 1 }} exit={{ height: 0, opacity: 0 }} transition={{ duration: 0.45, ease }}>
                      <p>{q.description}</p>
                    </motion.div>
                  )}
                </AnimatePresence>
              </motion.div>
            );
          })}
        </motion.div>
      </div>
    </section>
  );
}

function EstimateModal({ est, onClose }) {
  const { input, studies, days, complexity, buses, dailyKwh } = est;
  const [c, setC] = useState({ name: '', phone: '', email: '', website: '' });
  const [state, setState] = useState('idle');
  const [res, setRes] = useState(null);
  const [errors, setErrors] = useState({});
  useEffect(() => {
    const k = e => e.key === 'Escape' && onClose();
    window.addEventListener('keydown', k);
    document.body.style.overflow = 'hidden';
    window.__lenis?.stop();
    return () => { window.removeEventListener('keydown', k); document.body.style.overflow = ''; window.__lenis?.start(); };
  }, [onClose]);
  const filters = { name: onlyLetters, phone: onlyDigits, email: emailChars };
  const set = k => e => { const v = filters[k] ? filters[k](e.target.value) : e.target.value; setC({ ...c, [k]: v }); setErrors({ ...errors, [k]: undefined }); };
  const rule = { name: validateName, phone: validatePhone, email: validateEmail };
  const blur = k => () => { if (c[k] !== '') setErrors(er => ({ ...er, [k]: rule[k](c[k]) || undefined })); };
  const svc = input.category === 'Solar Power Plant' ? 'Solar Power Solutions' : input.category === 'Substation' ? 'Switchgear & Substation Works' : input.category.startsWith('MEP') ? 'MEP Services' : 'Testing & Commissioning';
  const send = async e => {
    e.preventDefault();
    const er = collectErrors({ name: validateName(c.name), phone: validatePhone(c.phone), email: validateEmail(c.email) });
    setErrors(er);
    if (Object.keys(er).length) return;
    setState('sending');
    const message = `Arc flash / system study estimate request\n` +
      `Voltage level: ${input.voltage}\nProject category: ${input.category}\nBlock load: ${input.block}\nDaily load: ${input.daily ? input.daily + ' kW' : '-'}\n` +
      `Recommended studies: ${studies.map(x => x.name).join(', ')}\nIndicative timeline: ${days[0]}–${days[1]} working days (${complexity} complexity)`;
    try {
      const j = await sendEnquiry({ ...c, name: c.name.trim(), email: c.email.trim().toLowerCase(), service: svc, message, source: 'estimator',
        meta: { voltage_level: input.voltage, project_category: input.category, block_load: input.block, daily_load_kw: input.daily, timeline: `${days[0]}-${days[1]} days`, complexity } });
      setRes(j); setState('done');
    } catch (ex) { setErrors(ex.fields || {}); setRes({ error: ex.message }); setState('error'); }
  };
  return (
    <motion.div className="est-modal" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={onClose} data-lenis-prevent>
      <motion.div className="est-result" role="dialog" aria-modal="true" aria-label="Your estimate"
        initial={{ y: 60, scale: 0.94, opacity: 0 }} animate={{ y: 0, scale: 1, opacity: 1 }} exit={{ y: 40, opacity: 0 }} transition={{ type: 'spring', stiffness: 200, damping: 22 }}
        onClick={e => e.stopPropagation()}>
        <button className="est-close" onClick={onClose} aria-label="Close">×</button>
        {state !== 'done' ? (
          <>
            <span className="eyebrow"><i />YOUR ESTIMATE</span>
            <h3>System Study Scope for {input.voltage} · {input.category}</h3>
            <div className="est-kpis">
              <div><small>Indicative timeline</small><strong>{days[0]}–{days[1]}</strong><span>working days</span></div>
              <div><small>Complexity</small><strong>{complexity}</strong><span>{input.block}</span></div>
              <div><small>Approx. buses / nodes</small><strong>{buses[0]}–{buses[1]}</strong><span>to be modelled</span></div>
              {dailyKwh ? <div><small>Approx. daily energy</small><strong>{dailyKwh.toLocaleString('en-IN')}</strong><span>kWh (60% load factor)</span></div> : null}
            </div>
            <h4>Recommended studies</h4>
            <motion.ul className="est-studies" initial="hidden" animate="show" variants={stagger(0.07, 0.2)}>
              {studies.map(x => (
                <motion.li key={x.name} variants={fadeUp}><Icon name="NeplCircleCheck" size={20} /><div><b>{x.name}</b><small>{x.why}</small></div></motion.li>
              ))}
            </motion.ul>
            <form className="est-lead" onSubmit={send} noValidate>
              <p>Get the detailed quotation from our engineers. We usually reply within one working day.</p>
              <div className="hp" aria-hidden="true"><input tabIndex={-1} autoComplete="off" value={c.website} onChange={set('website')} /></div>
              <div className="est-lead-grid">
                <label className={errors.name ? 'has-err' : ''}><input placeholder="Your Name * (letters only)" value={c.name} onChange={set('name')} onBlur={blur('name')} autoComplete="name" aria-invalid={!!errors.name} />{errors.name && <small>{errors.name}</small>}</label>
                <label className={errors.phone ? 'has-err' : ''}><input type="tel" inputMode="numeric" placeholder="10-digit Mobile Number *" value={c.phone} onChange={set('phone')} onBlur={blur('phone')} autoComplete="tel-national" aria-invalid={!!errors.phone} />{errors.phone && <small>{errors.phone}</small>}</label>
                <label className={errors.email ? 'has-err' : ''}><input type="email" placeholder="Your Email *" value={c.email} onChange={set('email')} onBlur={blur('email')} autoComplete="email" aria-invalid={!!errors.email} />{errors.email && <small>{errors.email}</small>}</label>
              </div>
              {state === 'error' && <p className="form-err">{res?.error}</p>}
              <button className="btn btn-primary btn-block" disabled={state === 'sending'}>
                {state === 'sending' ? <><span className="spinner" /> Sending…</> : <>Get Detailed Quotation <Arrow /></>}
              </button>
              <small className="est-note">Indicative only. Final scope and fees are confirmed after reviewing your single line diagram.</small>
            </form>
          </>
        ) : (
          <div className="est-done">
            <svg className="success-check" viewBox="0 0 52 52"><circle cx="26" cy="26" r="24" /><path d="M15 27l7 7 15-16" /></svg>
            <h3>Estimate request sent!</h3>
            <p>{res?.message}</p>
            <div className="success-actions">
              {res?.whatsapp_url && <a className="btn btn-wa" href={res.whatsapp_url} target="_blank" rel="noopener noreferrer"><WaIcon /> Also send on WhatsApp</a>}
              <button className="btn btn-light" onClick={onClose}>Close</button>
            </div>
          </div>
        )}
      </motion.div>
    </motion.div>
  );
}