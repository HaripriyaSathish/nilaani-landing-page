import { createContext, useContext, useEffect, useState, useCallback } from 'react';

const ContentCtx = createContext(null);
const EMPTY = { settings: {}, items: {} };

/** Loads all website content from the PHP API (database). There is no bundled fallback copy. */
export function ContentProvider({ children }) {
  const [data, setData] = useState(EMPTY);
  const [status, setStatus] = useState('loading'); // loading | ready | error
  const [attempt, setAttempt] = useState(0);

  useEffect(() => {
    let alive = true;
    setStatus('loading');
    fetch('/api/content.php', { headers: { Accept: 'application/json' }, cache: 'no-store' })
      .then(r => (r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status))))
      .then(json => {
        if (!alive) return;
        if (!json || !json.settings) throw new Error('Invalid content response');
        setData({ settings: json.settings, items: json.items || {} });
        setStatus('ready');
      })
      .catch(err => {
        console.error('Website content could not be loaded from /api/content.php:', err);
        if (alive) setStatus('error');
      });
    return () => { alive = false; };
  }, [attempt]);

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

  if (status === 'loading') {
    return (
      <div className="content-state" role="status" aria-live="polite">
        <div className="pl-bar"><i className="pl-indeterminate" /></div>
        <small>Loading…</small>
      </div>
    );
  }
  if (status === 'error') {
    return (
      <div className="content-state" role="alert">
        <strong>Website content is unavailable right now.</strong>
        <p>Please try again in a moment.</p>
        <button type="button" className="btn btn-primary" onClick={() => setAttempt(a => a + 1)}>Try again</button>
      </div>
    );
  }
  return <ContentCtx.Provider value={{ ...data, loaded: true }}>{children}</ContentCtx.Provider>;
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
