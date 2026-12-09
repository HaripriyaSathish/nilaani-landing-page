import { useEffect, useState } from 'react';
import { motion, AnimatePresence, useScroll, useSpring } from 'framer-motion';
import { useSettings, useItems, useEnquiry } from '../lib/content';
import { Arrow, ease } from './ui';
import Icon from '../lib/icons';
import { WaIcon } from './Contact';

export default function Navbar() {
  const s = useSettings();
  const nav = useItems('nav');
  const { open } = useEnquiry();
  const [scrolled, setScrolled] = useState(false);
  const [menu, setMenu] = useState(false);
  const [active, setActive] = useState('');
  const waNum = (s('whatsapp_number') || '').replace(/\D/g, '');
  const { scrollYProgress } = useScroll();
  const progress = useSpring(scrollYProgress, { stiffness: 120, damping: 25 });

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 30);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  // Active link highlighting
  useEffect(() => {
    const ids = nav.map(n => n.link).filter(l => l.startsWith('#')).map(l => l.slice(1));
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => e.isIntersecting && setActive('#' + e.target.id));
    }, { rootMargin: '-45% 0px -50% 0px' });
    ids.forEach(id => { const el = document.getElementById(id); el && io.observe(el); });
    return () => io.disconnect();
  }, [nav]);

  useEffect(() => { document.body.style.overflow = menu ? 'hidden' : ''; }, [menu]);

  return (
    <>
      <motion.div className="scroll-progress" style={{ scaleX: progress }} />
      <motion.header
        className={`navbar ${scrolled ? 'scrolled' : ''}`}
        initial={{ y: -90, opacity: 0 }} animate={{ y: 0, opacity: 1 }} transition={{ duration: 0.9, ease, delay: 0.2 }}
      >
        <div className="container nav-inner">
          <a href="#top" className="brand" aria-label={s('site_name')}>
            <img src={s('logo')} alt={s('logo_alt')} width="104" height="44" />
            <span className="brand-text">
              <strong>{s('site_name')}</strong>
              <small>{s('site_tagline')}</small>
            </span>
          </a>
          <nav className="nav-links" aria-label="Main">
            {nav.map(n => (
              <a key={n.id} href={n.link} className={active === n.link ? 'active' : ''}>
                {n.title}
                {active === n.link && <motion.i layoutId="nav-dot" className="nav-underline" />}
              </a>
            ))}
          </nav>
          <button className="btn btn-primary nav-cta" onClick={() => open()}>
            {s('nav_cta', 'Contact Us')} <Arrow />
          </button>
          <button className={`burger ${menu ? 'on' : ''}`} onClick={() => setMenu(!menu)} aria-label="Menu" aria-expanded={menu}>
            <span /><span /><span />
          </button>
        </div>
      </motion.header>

      <AnimatePresence>
        {menu && (
          <motion.div className="mobile-menu" initial={{ clipPath: 'circle(0% at 92% 4%)' }} animate={{ clipPath: 'circle(150% at 92% 4%)' }} exit={{ clipPath: 'circle(0% at 92% 4%)' }} transition={{ duration: 0.6, ease }}>
            <nav>
              {nav.map((n, i) => (
                <motion.a key={n.id} href={n.link} onClick={() => setMenu(false)}
                  initial={{ opacity: 0, x: 40 }} animate={{ opacity: 1, x: 0 }} transition={{ delay: 0.15 + i * 0.06, ease }}>
                  <em>0{i + 1}</em>{n.title}
                </motion.a>
              ))}
            </nav>
            <motion.button className="btn btn-sky" onClick={() => { setMenu(false); open(); }}
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.5 }}>
              {s('nav_cta', 'Contact Us')} <Arrow />
            </motion.button>
            <div className="mm-contact">
              {[
                s('contact_phone') && { key: 'call', href: `tel:${s('contact_phone').replace(/[^\d+]/g, '')}`, label: 'Call us', value: s('contact_phone'), icon: <Icon name="Phone" size={20} /> },
                waNum && { key: 'wa', href: `https://wa.me/${waNum}`, label: 'WhatsApp', value: 'Chat with our team', icon: <WaIcon size={22} />, ext: true },
                s('contact_email2') && { key: 'mail', href: `mailto:${s('contact_email2')}`, label: 'Email us', value: s('contact_email2'), icon: <Icon name="Mail" size={20} /> },
              ].filter(Boolean).map((c, i) => (
                <motion.a key={c.key} href={c.href} className={`mm-card mm-${c.key}`} onClick={() => setMenu(false)}
                  {...(c.ext ? { target: '_blank', rel: 'noopener noreferrer' } : {})}
                  initial={{ opacity: 0, y: 18 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.55 + i * 0.08, ease }}>
                  <span className="mm-ic">{c.icon}</span>
                  <span className="mm-txt"><small>{c.label}</small><b>{c.value}</b></span>
                  <span className="mm-go"><Arrow /></span>
                </motion.a>
              ))}
            </div>
          </motion.div>
        )}
      </AnimatePresence>
    </>
  );
}
