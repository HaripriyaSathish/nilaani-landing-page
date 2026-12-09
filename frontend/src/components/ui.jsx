import { motion, useInView, useMotionValue, useSpring, animate } from 'framer-motion';
import { Fragment, useEffect, useRef, useState } from 'react';

export const ease = [0.22, 1, 0.36, 1];

export const fadeUp = {
  hidden: { opacity: 0, y: 40 },
  show: { opacity: 1, y: 0, transition: { duration: 0.8, ease } },
};
export const stagger = (s = 0.1, d = 0) => ({
  hidden: {},
  show: { transition: { staggerChildren: s, delayChildren: d } },
});

/** Fades children up when scrolled into view */
export function Reveal({ children, delay = 0, y = 40, className = '', as = 'div', ...rest }) {
  const M = motion[as];
  return (
    <M
      className={className}
      initial={{ opacity: 0, y }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true, margin: '-60px' }}
      transition={{ duration: 0.85, ease, delay }}
      {...rest}
    >
      {children}
    </M>
  );
}

/** Eyebrow + H2 + subtext with line-draw and word reveal */
export function SectionHead({ eyebrow, heading, subtext, align = 'center', light = false, lines = 'both' }) {
  if (!heading && !eyebrow) return null;
  const words = (heading || '').split(' ');
  return (
    <motion.div
      className={`section-head ${align} ${light ? 'light' : ''}`}
      initial="hidden" whileInView="show" viewport={{ once: true, margin: '-80px' }}
      variants={stagger(0.04)}
    >
      {eyebrow && (
        <motion.span className="eyebrow" variants={fadeUp}>
          <motion.i initial={{ scaleX: 0 }} whileInView={{ scaleX: 1 }} viewport={{ once: true }} transition={{ duration: 0.8, ease, delay: 0.2 }} />
          {eyebrow}
          {align === 'center' && lines === 'both' && <motion.i initial={{ scaleX: 0 }} whileInView={{ scaleX: 1 }} viewport={{ once: true }} transition={{ duration: 0.8, ease, delay: 0.2 }} />}
        </motion.span>
      )}
      <h2>
        {words.map((w, i) => (
          <Fragment key={i}>
            <span className="word-mask">
              <motion.span
                className="word"
                variants={{ hidden: { y: '110%' }, show: { y: 0, transition: { duration: 0.8, ease } } }}
              >{w}</motion.span>
            </span>{i < words.length - 1 ? ' ' : ''}
          </Fragment>
        ))}
      </h2>
      {subtext && <motion.p variants={fadeUp}>{subtext}</motion.p>}
    </motion.div>
  );
}

/** "50+ MW" -> counts 0..50 keeping prefix/suffix */
export function CountUp({ value, duration = 2 }) {
  const ref = useRef(null);
  const inView = useInView(ref, { once: true, margin: '-40px' });
  const m = String(value).match(/^(\D*)([\d.,]+)(.*)$/);
  const [txt, setTxt] = useState(m ? m[1] + '0' + m[3] : value);
  useEffect(() => {
    if (!m || !inView) return;
    const target = parseFloat(m[2].replace(/,/g, ''));
    const dec = (m[2].split('.')[1] || '').length;
    const ctl = animate(0, target, {
      duration, ease: [0.16, 1, 0.3, 1],
      onUpdate: v => setTxt(m[1] + v.toFixed(dec) + m[3]),
    });
    return () => ctl.stop();
  }, [inView, value]); // eslint-disable-line
  return <span ref={ref}>{txt}</span>;
}

/** Button that is pulled slightly toward the cursor */
export function Magnetic({ children, strength = 0.25, className = '', ...rest }) {
  const ref = useRef(null);
  const x = useSpring(useMotionValue(0), { stiffness: 200, damping: 15 });
  const y = useSpring(useMotionValue(0), { stiffness: 200, damping: 15 });
  const move = e => {
    const r = ref.current.getBoundingClientRect();
    x.set((e.clientX - r.left - r.width / 2) * strength);
    y.set((e.clientY - r.top - r.height / 2) * strength);
  };
  const reset = () => { x.set(0); y.set(0); };
  return (
    <motion.span ref={ref} className={`magnetic ${className}`} style={{ x, y }} onMouseMove={move} onMouseLeave={reset} {...rest}>
      {children}
    </motion.span>
  );
}

/** Mouse-follow spotlight + 3D tilt for cards */
export function TiltCard({ children, className = '', max = 8, ...rest }) {
  const ref = useRef(null);
  const rx = useSpring(0, { stiffness: 150, damping: 15 });
  const ry = useSpring(0, { stiffness: 150, damping: 15 });
  const onMove = e => {
    const r = ref.current.getBoundingClientRect();
    const px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
    ref.current.style.setProperty('--mx', `${px * 100}%`);
    ref.current.style.setProperty('--my', `${py * 100}%`);
    if (window.matchMedia('(hover: hover)').matches) { ry.set((px - 0.5) * max * 2); rx.set(-(py - 0.5) * max * 2); }
  };
  const onLeave = () => { rx.set(0); ry.set(0); };
  return (
    <motion.div ref={ref} className={`tilt ${className}`} style={{ rotateX: rx, rotateY: ry, transformPerspective: 900 }} onMouseMove={onMove} onMouseLeave={onLeave} {...rest}>
      {children}
    </motion.div>
  );
}

/** Renders **bold** markup safely */
export function Rich({ text }) {
  const parts = String(text || '').split(/(\*\*[^*]+\*\*)/g);
  return parts.map((p, i) => (p.startsWith('**') && p.endsWith('**') ? <strong key={i}>{p.slice(2, -2)}</strong> : p));
}

export function Arrow() {
  return (
    <svg className="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
      <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
    </svg>
  );
}
