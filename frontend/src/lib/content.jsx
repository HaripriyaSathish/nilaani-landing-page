import { createContext, useContext, useEffect, useState, useCallback } from 'react';
import defaults from '../data/defaults.json';

const ContentCtx = createContext(null);

/** Loads all website content from the PHP API; falls back to bundled defaults. */
export function ContentProvider({ children }) {
  const [data, setData] = useState(defaults);
  const [loaded, setLoaded] = useState(false);

  useEffect(() => {
    let alive = true;
    fetch('/api/content.php', { headers: { Accept: 'application/json' } })
      .then(r => (r.ok ? r.json() : Promise.reject(r.status)))
      .then(json => {
        if (!alive || !json.settings) return;
        setData({ settings: { ...defaults.settings, ...json.settings }, items: json.items || {} });
      })
      .catch(() => { /* keep defaults */ })
      .finally(() => alive && setLoaded(true));
    return () => { alive = false; };
  }, []);

  // Keep SEO tags in sync with admin settings
  useEffect(() => {
    const s = data.settings;
    if (s.seo_title) document.title = s.seo_title;
    const setMeta = (sel, attr, val) => { if (!val) return; const el = document.querySelector(sel); if (el) el.setAttribute(attr, val); };
    setMeta('meta[name="description"]', 'content', s.seo_description);
    setMeta('meta[name="keywords"]', 'content', s.seo_keywords);
    setMeta('meta[property="og:title"]', 'content', s.seo_title);
    setMeta('meta[property="og:description"]', 'content', s.seo_description);
    setMeta('link[rel="canonical"]', 'href', s.seo_canonical);

    // FAQ rich results
    const faqs = data.items.faqs || [];
    let tag = document.getElementById('faq-jsonld');
    if (faqs.length && s.faq_enabled !== '0') {
      if (!tag) { tag = document.createElement('script'); tag.type = 'application/ld+json'; tag.id = 'faq-jsonld'; document.head.appendChild(tag); }
      tag.textContent = JSON.stringify({
        '@context': 'https://schema.org', '@type': 'FAQPage',
        mainEntity: faqs.map(f => ({ '@type': 'Question', name: f.title, acceptedAnswer: { '@type': 'Answer', text: f.description } })),
      });
    } else if (tag) tag.remove();
  }, [data]);

  return <ContentCtx.Provider value={{ ...data, loaded }}>{children}</ContentCtx.Provider>;
}

export function useContent() {
  return useContext(ContentCtx);
}

/** Settings helper: s('hero_line1') */
export function useSettings() {
  const { settings } = useContext(ContentCtx);
  return useCallback((k, d = '') => (settings[k] ?? d), [settings]);
}

export function useItems(section) {
  const { items } = useContext(ContentCtx);
  return items[section] || [];
}

export const isOn = v => v !== '0' && v !== 0 && v !== false;
export const lines = v => String(v || '').split('\n').map(x => x.trim()).filter(Boolean);

/* ---------- Enquiry prefill (shared by buttons, estimator and form) ---------- */
const EnquiryCtx = createContext(null);
export function EnquiryProvider({ children }) {
  const [prefill, setPrefill] = useState(null);
  const open = useCallback((p = {}) => {
    setPrefill({ ...p, t: Date.now() });
    document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, []);
  return <EnquiryCtx.Provider value={{ prefill, open }}>{children}</EnquiryCtx.Provider>;
}
export const useEnquiry = () => useContext(EnquiryCtx);
