import { useEffect } from 'react';
import Lenis from 'lenis';
import { MotionConfig } from 'framer-motion';
import { ContentProvider, EnquiryProvider } from './lib/content';
import Navbar from './components/Navbar';
import Hero from './components/Hero';
import About from './components/About';
import { Services, Solar, Substation, Industries } from './components/Services';
import { Projects, Process, Gallery, Estimator, Faq } from './components/Works';
import Contact from './components/Contact';
import Footer, { FloatingActions, Preloader } from './components/Footer';

function useSmoothScroll() {
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
    let id;
    const raf = t => { lenis.raf(t); id = requestAnimationFrame(raf); };
    id = requestAnimationFrame(raf);
    // Smooth anchor links with header offset
    const onClick = e => {
      const a = e.target.closest('a[href^="#"]');
      if (!a) return;
      const href = a.getAttribute('href');
      const el = href === '#top' ? document.body : document.querySelector(href);
      if (!el || href === '#') return;
      e.preventDefault();
      lenis.scrollTo(href === '#top' ? 0 : el, { offset: -80 });
    };
    document.addEventListener('click', onClick);
    window.__lenis = lenis;
    return () => { cancelAnimationFrame(id); lenis.destroy(); document.removeEventListener('click', onClick); };
  }, []);
}

export default function App() {
  useSmoothScroll();
  return (
    <MotionConfig reducedMotion="user">
      <ContentProvider>
        <EnquiryProvider>
          <Preloader />
          <Navbar />
          <main>
            <Hero />
            <About />
            <Services />
            <Solar />
            <Substation />
            <Industries />
            <Projects />
            <Process />
            <Gallery />
            <Estimator />
            <Faq />
            <Contact />
          </main>
          <Footer />
          <FloatingActions />
        </EnquiryProvider>
      </ContentProvider>
    </MotionConfig>
  );
}
