// The contact and subscribe forms (send_mail.php, subscribe.php).
// PHP used mail() on the cPanel server; here mail goes out over SMTP.
import nodemailer from 'nodemailer';
import { esc } from './html';
import { alertAndRedirect } from './respond';

const CONTACT_TO = process.env.CONTACT_TO ?? 'info@bsgkarnataka.org';
const CONTACT_FROM = process.env.CONTACT_FROM ?? 'connect@bsgkarnataka.in';
const SUBSCRIBE_TO = process.env.SUBSCRIBE_TO ?? 'connect@bsgkarnataka.in';
const SUBSCRIBE_FROM = process.env.SUBSCRIBE_FROM ?? 'no-reply@bsgkarnataka.in';
const EMAIL_RE = /^[^\s@<>()]+@[^\s@<>()]+\.[^\s@<>()]+$/;

type Send = (m: { from: string; to: string; replyTo?: string; subject: string; html?: string; text?: string }) => Promise<unknown>;
let sender: Send | undefined;
function send(): Send {
  if (!sender) {
    const t = nodemailer.createTransport({
      host: process.env.SMTP_HOST, port: Number(process.env.SMTP_PORT ?? 587),
      secure: process.env.SMTP_SECURE === 'true',
      auth: process.env.SMTP_USER ? { user: process.env.SMTP_USER, pass: process.env.SMTP_PASS } : undefined,
    });
    sender = m => t.sendMail(m);
  }
  return sender;
}
/** For tests. */
export function setMailer(s: Send) { sender = s; }

const oneLine = (s: string) => s.replace(/[\r\n]+/g, ' ').trim(); // no header injection via the subject

export async function contactForm(form: FormData): Promise<Response> {
  const get = (k: string) => form.get(k);
  if ([get('name'), get('email'), get('subject'), get('message')].some(v => v == null)) {
    return alertAndRedirect('Please fill all the fields.');
  }
  const email = String(get('email')).trim();
  if (!EMAIL_RE.test(email)) return alertAndRedirect('Invalid email address.');
  const name = esc(get('name')), subject = String(get('subject')), message = esc(get('message'));
  try {
    await send()({
      from: CONTACT_FROM, to: CONTACT_TO, replyTo: email,
      subject: `BS&G Karnataka Contact Form - ${oneLine(subject)}`,
      html: `
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> ${name}</p>
    <p><strong>Email:</strong> ${esc(email)}</p>
    <p><strong>Subject:</strong> ${esc(subject)}</p>
    <p><strong>Message:</strong><br>${message}</p>
`,
    });
    return alertAndRedirect('Your message has been sent successfully.');
  } catch (e) {
    console.error('contact form mail failed', e);
    return alertAndRedirect('Failed to send message. Please try again later.');
  }
}

export async function subscribeForm(form: FormData, now = new Date()): Promise<Response> {
  const email = oneLine(String(form.get('subscribe') ?? ''));
  const when = now.toLocaleString('sv-SE', { timeZone: 'Asia/Kolkata' }); // YYYY-MM-DD HH:MM:SS
  try {
    await send()({
      from: SUBSCRIBE_FROM, to: SUBSCRIBE_TO, replyTo: SUBSCRIBE_FROM,
      subject: 'Email Subscription From BSGKARNATAKA',
      text: `Hello Admin,\n\nA new user has subscribed to your BSGKARNATAKA:\n\nSubscription Email: ${email}\n`
        + `Date of Subscription: ${when}\n\nYou can now engage them with your latest updates, news and offers.\n\n`
        + 'Best regards,\nBSGKARNATAKA Website Notification System\n',
    });
    return alertAndRedirect('Your subscription has been sent successfully.');
  } catch (e) {
    console.error('subscribe mail failed', e);
    return alertAndRedirect('Your subscription has failed. Please contact: 8884184240');
  }
}
