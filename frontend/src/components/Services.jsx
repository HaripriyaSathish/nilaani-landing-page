import { motion } from 'framer-motion';
import { useSettings, useItems, isOn, useEnquiry } from '../lib/content';
import Icon from '../lib/icons';
import { SectionHead, TiltCard, stagger, ease, Reveal, Arrow } from './ui';

const card = {
  hidden: { opacity: 0, y: 60, scale: 0.94 },
  show: { opacity: 1, y: 0, scale: 1, transition: { duration: 0.8, ease } },
};

export function Services() {
  const s = useSettings();
  const items = useItems('services');
  const { open } = useEnquiry();
  if (!isOn(s('services_enabled'))) return null;
  return (
    <section className="services section" id="services">
      <div className="services-bg" style={{ backgroundImage: `url(${s('services_bg')})` }} role="img" aria-label={s('services_bg_alt')} />
      <div className="container">
        <SectionHead eyebrow={s('services_eyebrow')} heading={s('services_heading')} subtext={s('services_subtext')} />
        <motion.div className="services-grid" variants={stagger(0.1)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-80px' }}>
          {items.map(it => (
            <motion.div key={it.id} variants={card}>
              <TiltCard className="service-card" onClick={() => open({ service: it.title })} role="button" tabIndex={0}
                onKeyDown={e => e.key === 'Enter' && open({ service: it.title })}>
                <span className="spot" />
                <span className="sc-icon"><Icon name={it.icon} size={40} /></span>
                <h3>{it.title}</h3>
                <p>{it.description}</p>
                <span className="sc-more">Enquire <Arrow /></span>
              </TiltCard>
            </motion.div>
          ))}
        </motion.div>
      </div>
    </section>
  );
}

export function Solar() {
  const s = useSettings();
  const items = useItems('solar');
  const { open } = useEnquiry();
  if (!isOn(s('solar_enabled'))) return null;
  return (
    <section className="solar section" id="solar">
      <div className="container">
        <SectionHead eyebrow={s('solar_eyebrow')} heading={s('solar_heading')} subtext={s('solar_subtext')} />
        <motion.div className="solar-grid" variants={stagger(0.15)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-80px' }}>
          {items.map(it => (
            <motion.article key={it.id} className="solar-card" variants={card} whileHover="hover">
              <div className="solar-img">
                <motion.img src={it.image} alt={it.image_alt} loading="lazy" variants={{ hover: { scale: 1.1 } }} transition={{ duration: 0.8, ease }} />
                {it.subtitle && <span className="cap-badge">{it.subtitle}</span>}
                <motion.span className="solar-shine" variants={{ hover: { x: '220%' } }} transition={{ duration: 0.9 }} />
              </div>
              <div className="solar-body">
                <span className="sc-icon sm"><Icon name={it.icon} size={24} /></span>
                <h3>{it.title}</h3>
                <p>{it.description}</p>
              </div>
            </motion.article>
          ))}
        </motion.div>
        <Reveal className="section-cta">
          {s('solar_closing') && <p>{s('solar_closing')}</p>}
          {s('solar_button') && (
            <button className="btn btn-primary" onClick={() => open({ service: s('solar_button_service') })}>{s('solar_button')} <Arrow /></button>
          )}
        </Reveal>
      </div>
    </section>
  );
}

export function Substation() {
  const s = useSettings();
  const items = useItems('substation');
  const { open } = useEnquiry();
  if (!isOn(s('substation_enabled'))) return null;
  return (
    <section className="substation section" id="substation">
      <div className="sub-pattern" />
      <div className="container">
        <SectionHead eyebrow={s('substation_eyebrow')} heading={s('substation_heading')} subtext={s('substation_subtext')} />
        <div className="ladder-wrap">
          <svg className="ladder-line" viewBox="0 0 1000 20" preserveAspectRatio="none" aria-hidden="true">
            <motion.path d="M0 10 H1000" initial={{ pathLength: 0 }} whileInView={{ pathLength: 1 }} viewport={{ once: true }} transition={{ duration: 1.8, ease }} />
            <circle r="5" className="pulse-dot"><animateMotion dur="3.5s" repeatCount="indefinite" path="M0 10 H1000" /></circle>
          </svg>
          <motion.div className="ladder" variants={stagger(0.12)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-80px' }}>
            {items.map((it, i) => (
              <motion.div key={it.id} className="v-tile" variants={card} whileHover={{ y: -10 }} style={{ '--lvl': i }}>
                <span className="v-node" />
                <span className="v-num">{it.subtitle}</span>
                <span className="v-bar"><motion.i initial={{ scaleY: 0 }} whileInView={{ scaleY: 1 }} viewport={{ once: true }} transition={{ duration: 1, delay: 0.4 + i * 0.12, ease }} /></span>
                <h3>{it.title}</h3>
                <p>{it.description}</p>
              </motion.div>
            ))}
          </motion.div>
        </div>
        <div className="sub-bottom">
          {s('substation_image') && (
            <Reveal className="sub-image" y={60}>
              <img src={s('substation_image')} alt={s('substation_image_alt')} loading="lazy" />
            </Reveal>
          )}
          <Reveal className="section-cta left" delay={0.15}>
            {s('substation_closing') && <p>{s('substation_closing')}</p>}
            {s('substation_button') && (
              <button className="btn btn-primary" onClick={() => open({ service: s('substation_button_service') })}>{s('substation_button')} <Arrow /></button>
            )}
          </Reveal>
        </div>
      </div>
    </section>
  );
}

export function Industries() {
  const s = useSettings();
  const items = useItems('industries');
  const { open } = useEnquiry();
  if (!isOn(s('industries_enabled'))) return null;
  return (
    <section className="industries section" id="industries">
      <div className="container">
        <SectionHead eyebrow={s('industries_eyebrow')} heading={s('industries_heading')} subtext={s('industries_subtext')} />
        <motion.div className="ind-grid" variants={stagger(0.08)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-80px' }}>
          {items.map((it, i) => (
            <motion.div key={it.id} className="ind-card" variants={card}>
              <span className="ind-num">{String(i + 1).padStart(2, '0')}</span>
              <span className="sc-icon sm"><Icon name={it.icon} size={26} /></span>
              <h3>{it.title}</h3>
              <p>{it.description}</p>
            </motion.div>
          ))}
        </motion.div>
        <Reveal className="section-cta">
          {s('industries_closing') && <p>{s('industries_closing')}</p>}
          {s('industries_button') && <button className="btn btn-primary" onClick={() => open()}>{s('industries_button')} <Arrow /></button>}
        </Reveal>
      </div>
    </section>
  );
}
