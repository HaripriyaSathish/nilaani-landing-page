// Strict enquiry-form rules. The PHP API (backend/api/enquiry.php) enforces the same rules.

export const LIMITS = { nameMin: 3, nameMax: 50, emailMax: 100, msgMin: 10, msgMax: 1000 };

const NAME_RE = /^[A-Za-z]+(?: [A-Za-z]+)*$/;                                         // letters, single spaces between words
const EMAIL_RE = /^[A-Za-z0-9](?:[A-Za-z0-9._%+-]*[A-Za-z0-9])?@[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?)*\.[A-Za-z]{2,}$/;
const PHONE_RE = /^[6-9]\d{9}$/;                                                     // Indian mobile, 10 digits
const LINK_RE = /(https?:\/\/|www\.|<[^>]*>|\[url)/i;

/** Input filters: block invalid characters while typing / pasting. */
export const onlyLetters = v => v.replace(/[^A-Za-z ]/g, '').replace(/ {2,}/g, ' ').replace(/^ /, '').slice(0, LIMITS.nameMax);
export const onlyDigits = v => {
  let d = v.replace(/\D/g, '');
  if (d.length > 10 && /^(91|0)/.test(d)) d = d.replace(/^(91|0)/, '');   // pasted +91 / 0 prefix
  return d.slice(0, 10);
};
export const emailChars = v => v.replace(/[^A-Za-z0-9._%+@-]/g, '').slice(0, LIMITS.emailMax);

export function validateName(v) {
  const s = v.trim();
  if (!s) return 'Please enter your name';
  if (!NAME_RE.test(s)) return 'Name can contain only letters and spaces';
  if (s.replace(/ /g, '').length < LIMITS.nameMin) return `Name must have at least ${LIMITS.nameMin} letters`;
  if (s.length > LIMITS.nameMax) return `Name must be under ${LIMITS.nameMax} characters`;
  return '';
}

export function validateEmail(v) {
  const s = v.trim();
  if (!s) return 'Please enter your email';
  if (s.length > LIMITS.emailMax || !EMAIL_RE.test(s) || s.includes('..')) return 'Please enter a valid email (e.g. name@company.com)';
  return '';
}

export function validatePhone(v) {
  if (!v) return 'Please enter your mobile number';
  if (!/^\d+$/.test(v)) return 'Mobile number can contain only digits';
  if (v.length !== 10) return 'Mobile number must be exactly 10 digits';
  if (!PHONE_RE.test(v)) return 'Enter a valid mobile number starting with 6, 7, 8 or 9';
  if (/^(\d)\1{9}$/.test(v)) return 'Please enter a real mobile number';
  return '';
}

export function validateService(v, options) {
  if (!v) return 'Please select a service';
  if (options && options.length && !options.includes(v)) return 'Please select a service from the list';
  return '';
}

export function validateMessage(v) {
  const s = v.trim();
  if (!s) return 'Please tell us about your project';
  if (s.length < LIMITS.msgMin) return `Message must be at least ${LIMITS.msgMin} characters`;
  if (s.length > LIMITS.msgMax) return `Message must be under ${LIMITS.msgMax} characters`;
  if (!/[A-Za-z]{2,}/.test(s)) return 'Please describe your project in words';
  if (LINK_RE.test(s)) return 'Links and HTML are not allowed in the message';
  return '';
}

/** Run a set of rules: { field: errorText } containing only failing fields. */
export function collectErrors(rules) {
  const e = {};
  for (const [k, msg] of Object.entries(rules)) if (msg) e[k] = msg;
  return e;
}
