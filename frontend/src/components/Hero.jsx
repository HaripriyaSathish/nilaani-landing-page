import { Fragment, useRef } from 'react';
import { motion, useScroll, useTransform } from 'framer-motion';
import { useSettings, useItems, useEnquiry } from '../lib/content';
import Icon from '../lib/icons';
import { Arrow, CountUp, Magnetic, ease } from './ui';

export default function Hero() {
  const s = useSettings();
  const stats = useItems('stats');
  const { open } = useEnquiry();
  const ref = useRef(null);
  const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
  const bgY = useTransform(scrollYProgress, [0, 1], ['0%', '18%']);
  const textY = useTransform(scrollYProgress, [0, 1], ['0%', '30%']);
  const fade = useTransform(scrollYProgress, [0, 0.8], [1, 0]);

  const line1 = s('hero_line1').split(' ');
  const line2 = s('hero_line2').split(' ');
  const word = (w, i, delay, cls = '') => (
    <Fragment key={i + w}>
      <span className="word-mask">
        <motion.span className={`word ${cls}`} initial={{ y: '115%' }} animate={{ y: 0 }} transition={{ duration: 1, ease, delay: delay + i * 0.07 }}>
          {w}
        </motion.span>
      </span>{' '}
    </Fragment>
  );

  return (
    <section className="hero" id="top" ref={ref}>
      <motion.div className="hero-bg" style={{ y: bgY }}>
        <motion.img
          src={s('hero_image')} alt={s('hero_image_alt')} fetchpriority="high"
          initial={{ scale: 1.18 }} animate={{ scale: 1.04 }} transition={{ duration: 2.6, ease: [0.16, 1, 0.3, 1] }}
        />
      </motion.div>
      <div className="hero-veil" />

      {/* Animated energy arcs (from design) */}
      <svg className="hero-arcs" viewBox="0 0 1440 800" preserveAspectRatio="none" aria-hidden="true">
        <motion.path d="M700 800 C 900 420, 1150 120, 1440 40" initial={{ pathLength: 0, opacity: 0 }} animate={{ pathLength: 1, opacity: 1 }} transition={{ duration: 2.4, delay: 0.8, ease }} />
        <motion.path d="M820 800 C 1000 480, 1220 220, 1440 150" initial={{ pathLength: 0, opacity: 0 }} animate={{ pathLength: 1, opacity: 1 }} transition={{ duration: 2.4, delay: 1.1, ease }} />
        <circle r="4" className="spark"><animateMotion dur="5s" repeatCount="indefinite" path="M700 800 C 900 420, 1150 120, 1440 40" /></circle>
        <circle r="3" className="spark s2"><animateMotion dur="6.5s" begin="1.5s" repeatCount="indefinite" path="M820 800 C 1000 480, 1220 220, 1440 150" /></circle>
      </svg>

      <motion.div className="container hero-content" style={{ y: textY, opacity: fade }}>
        <h1>
          <span className="line">{line1.map((w, i) => word(w, i, 0.5))}</span>
          <span className="line">
            {word(s('hero_highlight'), 0, 0.5 + line1.length * 0.07, 'hl')}
            {line2.map((w, i) => word(w, i + 1, 0.5 + line1.length * 0.07))}
          </span>
        </h1>
        <motion.p className="hero-sub" initial={{ opacity: 0, y: 24 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, delay: 1.2, ease }}>
          {s('hero_subtext')}
        </motion.p>
        <motion.div className="hero-btns" initial={{ opacity: 0, y: 24 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, delay: 1.4, ease }}>
          <Magnetic><button className="btn btn-primary btn-lg" onClick={() => open()}>{s('hero_btn1')} <Arrow /></button></Magnetic>
          <Magnetic><a className="btn btn-ghost btn-lg" href="#services">{s('hero_btn2')}</a></Magnetic>
        </motion.div>

        {stats.length > 0 && (
          <motion.div className="stats-card glass" initial={{ opacity: 0, y: 50, scale: 0.96 }} animate={{ opacity: 1, y: 0, scale: 1 }} transition={{ duration: 1, delay: 1.6, ease }}>
            {stats.map((st, i) => (
              <motion.div className="stat" key={st.id} initial={{ opacity: 0, y: 14 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 1.8 + i * 0.12, ease }}>
                <span className="stat-ic"><Icon name={st.icon} size={22} /></span>
                <span className="stat-tx">
                  <strong><CountUp value={st.title} /></strong>
                  <small>{st.subtitle}</small>
                </span>
              </motion.div>
            ))}
          </motion.div>
        )}
      </motion.div>

      <motion.a href="#about" className="scroll-cue" aria-label="Scroll down" initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ delay: 2.4 }}>
        <span />
      </motion.a>
    </section>
  );
}
