import { useSearchParams } from 'react-router-dom';
import { Clock, Globe, Instagram, Mail, MapPin, Phone } from 'lucide-react';
import { BRAND } from '../data/siteData';
import EnquiryForm from '../components/EnquiryForm';
import Reveal from '../components/Reveal';
import './ContactPage.css';

export default function ContactPage() {
  const [searchParams] = useSearchParams();
  const defaultEvent = searchParams.get('event') || '';
  const defaultPackage = searchParams.get('package') || '';
  const defaultTheme = searchParams.get('theme') || '';
  const defaultFlowerColor = searchParams.get('flowers') || '';
  const defaultLighting = searchParams.get('lighting') || '';
  const defaultDecor = searchParams.get('decor') || '';

  return (
    <div className="contact-page">
      <section className="page-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow eyebrow--burgundy">Private Inquiries</span>
          <h1 className="display-title">
            Initiate a dialogue with <em>our directors</em>.
          </h1>
          <p className="lead-copy">
            Share the date, destination, and atmosphere you envision. Our New York and Paris
            salons welcome private appointments Tuesday through Saturday.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container contact-layout">
          <Reveal className="contact-form-panel">
            <div className="contact-form-panel__head">
              <span className="eyebrow eyebrow--burgundy">Commission Dossier</span>
              <h2 className="section-heading">Tell us about your celebration</h2>
            </div>

            <EnquiryForm
              defaultEvent={defaultEvent}
              defaultPackage={defaultPackage}
              defaultTheme={defaultTheme}
              defaultFlowerColor={defaultFlowerColor}
              defaultLighting={defaultLighting}
              defaultDecor={defaultDecor}
            />
          </Reveal>

          <Reveal delay={1} className="contact-sidebar">
            <div className="contact-card">
              <span className="eyebrow">Ateliers &amp; Salons</span>
              <h3 className="contact-card__title">Direct Concierge</h3>

              <ul className="contact-card__list">
                <li>
                  <MapPin size={16} strokeWidth={1.5} />
                  <div>
                    <strong>New York Salon</strong>
                    <span>{BRAND.address}</span>
                  </div>
                </li>
                <li>
                  <MapPin size={16} strokeWidth={1.5} />
                  <div>
                    <strong>Paris Salon</strong>
                    <span>{BRAND.europeAddress}</span>
                  </div>
                </li>
                <li>
                  <Phone size={16} strokeWidth={1.5} />
                  <div>
                    <strong>Telephone</strong>
                    <a href={`tel:${BRAND.phone}`}>{BRAND.phone}</a>
                    <a href={`tel:${BRAND.secondaryPhone}`}>{BRAND.secondaryPhone}</a>
                  </div>
                </li>
                <li>
                  <Mail size={16} strokeWidth={1.5} />
                  <div>
                    <strong>Electronic Mail</strong>
                    <a href={`mailto:${BRAND.email}`}>{BRAND.email}</a>
                  </div>
                </li>
                <li>
                  <Clock size={16} strokeWidth={1.5} />
                  <div>
                    <strong>Salon Hours</strong>
                    <span>{BRAND.hours}</span>
                  </div>
                </li>
              </ul>

              <hr className="contact-card__rule" />

              <div className="contact-card__socials">
                <span className="contact-card__social-label">Follow The Archive</span>
                <div className="contact-card__social-links">
                  {BRAND.socials.map((social) => (
                    <a
                      key={social.label}
                      href={social.href}
                      target="_blank"
                      rel="noreferrer"
                      className="contact-social-pill"
                    >
                      {social.label === 'Instagram' ? (
                        <Instagram size={14} strokeWidth={1.5} />
                      ) : (
                        <Globe size={14} strokeWidth={1.5} />
                      )}
                      <span>{social.label}</span>
                    </a>
                  ))}
                </div>
              </div>
            </div>
          </Reveal>
        </div>
      </section>
    </div>
  );
}
