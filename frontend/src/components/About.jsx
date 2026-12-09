import { useRef } from 'react';
import { motion, useScroll, useTransform } from 'framer-motion';
import { useSettings, useItems, isOn } from '../lib/content';
import Icon from '../lib/icons';
import { Reveal, Rich, SectionHead, stagger, fadeUp, ease } from './ui';

// Frame shape traced from the Figma design (0..1 box): slanted top edge, large top-right curve
// Figma frame: straight left side, top edge sloping down to the right, one large rounded
// top-right corner, straight vertical right side, small rounded bottom corners.
const ABOUT_SHAPE = 'M0,0.065 Q0,0.004 0.05,0.009 L0.79,0.138 C0.93,0.162 1,0.235 1,0.38 L1,0.935 Q1,1 0.945,1 L0.055,1 Q0,1 0,0.935 Z';

export default function About() {
  const s = useSettings();
  const cards = useItems('about_cards');
  const ref = useRef(null);
  const { scrollYProgress } = useScroll({ target: ref, offset: ['start end', 'end start'] });
  const imgY = useTransform(scrollYProgress, [0, 1], ['-8%', '8%']);
  if (!isOn(s('about_enabled'))) return null;

  return (
    <section className="about section" id="about" ref={ref}>
      <div className="about-glow" />
      <div className="container about-grid">
        <motion.div className="about-media"
          initial={{ opacity: 0, x: -60, rotate: -3 }} whileInView={{ opacity: 1, x: 0, rotate: 0 }}
          viewport={{ once: true, margin: '-100px' }} transition={{ duration: 1.1, ease }}>
          {/* Curved cut-out frame from the design; hover swaps to the second image */}
          <svg width="0" height="0" style={{ position: 'absolute' }} aria-hidden="true">
            <defs>
              <clipPath id="aboutClip" clipPathUnits="objectBoundingBox">
                <path d={ABOUT_SHAPE} />
              </clipPath>
            </defs>
          </svg>
          <div className="about-frame">
            <div className="about-clip">
              <motion.img className="about-img main" src={s('about_image')} alt={s('about_image_alt')} loading="lazy" style={{ y: imgY }} />
              {s('about_image_hover') && (
                <motion.img className="about-img alt" src={s('about_image_hover')} alt={s('about_image_hover_alt') || s('about_image_alt')} loading="lazy" style={{ y: imgY }} />
              )}
            </div>
            <svg className="about-outline" viewBox="0 0 1 1" preserveAspectRatio="none" aria-hidden="true">
              <path d={ABOUT_SHAPE} />
            </svg>
          </div>
        </motion.div>

        <div className="about-text">
          <SectionHead eyebrow={s('about_eyebrow')} heading={s('about_heading')} lines="left" />
          <Reveal delay={0.1}><p><Rich text={s('about_p1')} /></p></Reveal>
          <Reveal delay={0.2}><p><Rich text={s('about_p2')} /></p></Reveal>
          {s('about_gstin') && (
            <Reveal delay={0.3}><span className="gstin"><span className="gstin-shine" />{s('about_gstin')}</span></Reveal>
          )}
          <motion.div className="value-cards" variants={stagger(0.12)} initial="hidden" whileInView="show" viewport={{ once: true, margin: '-60px' }}>
            {cards.map(c => (
              <motion.div className="value-card" key={c.id} variants={fadeUp} whileHover={{ y: -6 }}>
                <span className="vc-icon"><Icon name={c.icon} size={22} /></span>
                <div><h3>{c.title}</h3><p>{c.description}</p></div>
              </motion.div>
            ))}
          </motion.div>
        </div>
      </div>
    </section>
  );
}
