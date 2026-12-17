import { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { useSettings, useItems, isOn } from '../lib/content';
import Icon from '../lib/icons';
import { stagger, fadeUp, ease } from './ui';
import { WaIcon } from './Contact';

export default function Footer() {
  const s = useSettings();
  const practice = useItems('practice_links');
  const certs = useItems('certifications');
  const bottom = useItems('footer_links');
  const [doc, setDoc] = useState(null);
  // Open a policy popup when its #hash is visited (e.g. shared link)
  useEffect(() => {
    const check = () => { const d = bottom.find(b => b.description && b.link === window.location.hash); if (d) setDoc(d); };
    check();
    window.addEventListener('hashchange', check);
    return () => window.removeEventListener('hashchange', check);
  }, [bottom]);
  return (
    <footer className="footer">
      <div className="footer-glow" />
      <motion.div className="container footer-grid" variants={stagger(0.1)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-40px' }}>
        <motion.div className="f-col brand-col" variants={fadeUp}>
          <div className="f-brand">
            <img src={s('logo')} alt={s('logo_alt')} width="110" height="46" loading="lazy" />
            <strong>{s('footer_brand')}</strong>
          </div>
          <p>{s('footer_about')}</p>
        </motion.div>
        <motion.div className="f-col" variants={fadeUp}>
          <h4>Offices &amp; Presence</h4>
          <p className="f-strong">{s('footer_offices')}</p>
          <p className="f-soft">{s('footer_region')}</p>
          <a href={`mailto:${s('footer_email')}`} className="f-mail">{s('footer_email')}</a>
        </motion.div>
        <motion.div className="f-col" variants={fadeUp}>
          <h4>Practice Areas</h4>
          <ul>{practice.map(p => <li key={p.id}><a href={p.link || '#services'}>{p.title}</a></li>)}</ul>
        </motion.div>
        <motion.div className="f-col" variants={fadeUp}>
          <h4>Statutory Certifications</h4>
          <ul className="certs">{certs.map(c => <li key={c.id}><Icon name={c.icon} size={18} />{c.title}</li>)}</ul>
        </motion.div>
      </motion.div>
      <div className="container footer-bottom">
        <p>{s('footer_copyright')}</p>
        <nav>
          {bottom.map(b => b.description
            ? <button key={b.id} type="button" className="f-doc-link" onClick={() => setDoc(b)}>{b.title}</button>
            : <a key={b.id} href={b.link}>{b.title}</a>)}
        </nav>
        {s('footer_credit_name') && (
          <p className="credit">{s('footer_credit_text')}{' '}
            <a href={s('footer_credit_url')} target="_blank" rel="noopener">{s('footer_credit_name')}</a>
          </p>
        )}
      </div>
      <AnimatePresence>{doc && <DocModal doc={doc} onClose={() => { setDoc(null); if (window.location.hash === doc.link) history.replaceState(null, '', window.location.pathname); }} />}</AnimatePresence>
    </footer>
  );
}

/** Floating WhatsApp + Call buttons (right side) and back-to-top */
/** Digits in international format; Indian numbers without country code get 91 (same rule as the PHP API). */
function waNumber(n = '') {
  let d = n.replace(/\D/g, '');
  if (d.startsWith('00')) d = d.slice(2);
  if (d.length === 11 && d[0] === '0') d = d.slice(1);
  if (d.length === 10 && /^[6-9]/.test(d)) d = '91' + d;
  return d;
}

export function FloatingActions() {
  const s = useSettings();
  const [show, setShow] = useState(false);
  const [top, setTop] = useState(false);
  useEffect(() => {
    const t = setTimeout(() => setShow(true), 1800);
    const onScroll = () => setTop(window.scrollY > 900);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => { clearTimeout(t); window.removeEventListener('scroll', onScroll); };
  }, []);
  const wa = waNumber(s('whatsapp_number'));
  const call = s('call_number') || s('contact_phone');
  const waText = encodeURIComponent(s('whatsapp_float_text') || 'Hello Nilaani Engineers, I would like to discuss a project.');
  return (
    <div className="floating">
      <AnimatePresence>
        {top && (
          <motion.a href="#top" className="fab fab-top" aria-label="Back to top" initial={{ opacity: 0, scale: 0.5 }} animate={{ opacity: 1, scale: 1 }} exit={{ opacity: 0, scale: 0.5 }}>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round" strokeLinejoin="round"><path d="m18 15-6-6-6 6" /></svg>
          </motion.a>
        )}
      </AnimatePresence>
      {show && isOn(s('call_float')) && call && (
        <motion.a href={`tel:${call.replace(/[^\d+]/g, '')}`} className="fab fab-call" aria-label={`Call ${call}`}
          initial={{ opacity: 0, x: 80 }} animate={{ opacity: 1, x: 0 }} transition={{ type: 'spring', stiffness: 200, damping: 16, delay: 0.15 }} whileHover={{ scale: 1.1 }} whileTap={{ scale: 0.92 }}>
          <span className="ring" /><span className="ring r2" />
          <Icon name="NeplPhone" size={24} />
          <span className="fab-tip">Call us now</span>
        </motion.a>
      )}
      {show && isOn(s('whatsapp_float')) && wa && (
        <motion.a href={`https://wa.me/${wa}?text=${waText}`} target="_blank" rel="noopener noreferrer" className="fab fab-wa" aria-label="Chat on WhatsApp"
          initial={{ opacity: 0, x: 80 }} animate={{ opacity: 1, x: 0 }} transition={{ type: 'spring', stiffness: 200, damping: 16 }} whileHover={{ scale: 1.1 }} whileTap={{ scale: 0.92 }}>
          <span className="ring" /><span className="ring r2" />
          <WaIcon size={28} />
          <span className="fab-tip">Chat on WhatsApp</span>
        </motion.a>
      )}
    </div>
  );
}

export function Preloader() {
  const s = useSettings();
  const [done, setDone] = useState(false);
  useEffect(() => {
    const t = setTimeout(() => setDone(true), 1400);
    return () => clearTimeout(t);
  }, []);
  return (
    <AnimatePresence>
      {!done && (
        <motion.div className="preloader" exit={{ clipPath: 'inset(0 0 100% 0)' }} transition={{ duration: 0.8, ease }}>
          <motion.img src={s('logo')} alt="" initial={{ opacity: 0, scale: 0.8 }} animate={{ opacity: 1, scale: 1 }} transition={{ duration: 0.6, ease }} />
          <div className="pl-bar"><motion.i initial={{ scaleX: 0 }} animate={{ scaleX: 1 }} transition={{ duration: 1.2, ease: 'easeInOut' }} /></div>
          <motion.small initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ delay: 0.3 }}>Powering up…</motion.small>
        </motion.div>
      )}
    </AnimatePresence>
  );
}

/** Popup for footer policy pages. "## " = heading, "- " = bullet. */
function DocModal({ doc, onClose }) {
  useEffect(() => {
    const k = e => e.key === 'Escape' && onClose();
    window.addEventListener('keydown', k);
    document.body.style.overflow = 'hidden';
    window.__lenis?.stop();
    return () => { window.removeEventListener('keydown', k); document.body.style.overflow = ''; window.__lenis?.start(); };
  }, []); // eslint-disable-line
  const blocks = [];
  let list = null;
  String(doc.description).split('\n').forEach((ln, i) => {
    const t = ln.trim();
    if (t.startsWith('- ')) { if (!list) { list = []; blocks.push(<ul key={'u' + i}>{list}</ul>); } list.push(<li key={i}>{t.slice(2)}</li>); return; }
    list = null;
    if (!t) return;
    if (t.startsWith('## ')) blocks.push(<h4 key={i}>{t.slice(3)}</h4>);
    else blocks.push(<p key={i}>{t}</p>);
  });
  return (
    <motion.div className="est-modal" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={onClose} data-lenis-prevent>
      <motion.article className="est-result doc-modal" role="dialog" aria-modal="true" aria-label={doc.title}
        initial={{ y: 60, scale: 0.95, opacity: 0 }} animate={{ y: 0, scale: 1, opacity: 1 }} exit={{ y: 40, opacity: 0 }} transition={{ type: 'spring', stiffness: 200, damping: 22 }}
        onClick={e => e.stopPropagation()}>
        <button className="est-close" onClick={onClose} aria-label="Close">×</button>
        <span className="eyebrow"><i />NEPL</span>
        <h3>{doc.title}</h3>
        <div className="doc-body">{blocks}</div>
      </motion.article>
    </motion.div>
  );
}