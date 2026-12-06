import { Link } from 'react-router-dom';
import { ArrowUpRight, Instagram, Globe, Mail, Phone, MapPin } from 'lucide-react';
import { BRAND, NAV_LINKS } from '../data/siteData';
import './Footer.css';

export default function Footer() {
  const currentYear = new Date().getFullYear();

  return (
    <footer className="footer">
      <div className="container">
        <div className="footer__top">
          <div className="footer__intro">
            <span className="eyebrow">Private Commissions</span>
            <h2 className="footer__headline">
              Begin your celebration with <em>The Grand Affair</em>.
            </h2>
            <p className="footer__lead">
              We accept twelve bespoke productions annually across North America, Europe, and South
              Asia to ensure devoted architectural and creative attention.
            </p>
          </div>
          <div className="footer__cta-wrap">
            <Link to="/contact" className="btn btn--light">
              <span>Request a Private Consultation</span>
              <ArrowUpRight size={15} strokeWidth={1.6} />
            </Link>
          </div>
        </div>

        <hr className="footer__rule" />

        <div className="footer__grid">
          <div className="footer__col footer__col--brand">
            <Link to="/" className="footer__logo">
              {BRAND.name}
            </Link>
            <p className="footer__tagline">{BRAND.tagline}</p>
            <p className="footer__cities">{BRAND.cities.join(' · ')}</p>
          </div>

          <div className="footer__col">
            <h3 className="footer__col-title">Atelier</h3>
            <ul className="footer__links">
              {NAV_LINKS.map((link) => (
                <li key={link.path}>
                  <Link to={link.path} className="footer__link">
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="footer__col">
            <h3 className="footer__col-title">Salons</h3>
            <ul className="footer__details">
              <li>
                <MapPin size={14} strokeWidth={1.5} />
                <span>{BRAND.address}</span>
              </li>
              <li>
                <MapPin size={14} strokeWidth={1.5} />
                <span>{BRAND.europeAddress}</span>
              </li>
              <li>
                <Phone size={14} strokeWidth={1.5} />
                <a href={`tel:${BRAND.phone}`}>{BRAND.phone}</a>
              </li>
              <li>
                <Mail size={14} strokeWidth={1.5} />
                <a href={`mailto:${BRAND.email}`}>{BRAND.email}</a>
              </li>
            </ul>
          </div>

          <div className="footer__col">
            <h3 className="footer__col-title">Journal & Social</h3>
            <ul className="footer__links">
              {BRAND.socials.map((social) => (
                <li key={social.label}>
                  <a
                    href={social.href}
                    target="_blank"
                    rel="noreferrer"
                    className="footer__social-link"
                  >
                    {social.label === 'Instagram' ? (
                      <Instagram size={14} strokeWidth={1.5} />
                    ) : (
                      <Globe size={14} strokeWidth={1.5} />
                    )}
                    <span>{social.label}</span>
                  </a>
                </li>
              ))}
            </ul>
            <p className="footer__hours">{BRAND.hours}</p>
          </div>
        </div>

        <hr className="footer__rule" />

        <div className="footer__bottom">
          <p>© {currentYear} {BRAND.name}. All rights reserved.</p>
          <p className="footer__craft-note">
            Crafted for timeless celebrations · Stage 1 Editorial Foundation
          </p>
        </div>
      </div>
    </footer>
  );
}
