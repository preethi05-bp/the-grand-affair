import { useEffect, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { Menu, X, ArrowUpRight } from 'lucide-react';
import { BRAND, NAV_LINKS } from '../data/siteData';
import './Navbar.css';

export default function Navbar() {
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const { pathname } = useLocation();
  const isHome = pathname === '/';

  useEffect(() => {
    const handleScroll = () => {
      setScrolled(window.scrollY > 40);
    };
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  useEffect(() => {
    setMobileOpen(false);
  }, [pathname]);

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? 'hidden' : '';
    return () => {
      document.body.style.overflow = '';
    };
  }, [mobileOpen]);

  const isTransparent = isHome && !scrolled && !mobileOpen;

  return (
    <header
      className={`navbar ${isTransparent ? 'navbar--transparent' : 'navbar--solid'} ${
        scrolled ? 'navbar--scrolled' : ''
      }`}
    >
      <div className="container navbar__inner">
        <Link to="/" className="navbar__brand" aria-label={BRAND.name}>
          <span className="navbar__crest" aria-hidden="true">
            GA
          </span>
          <span className="navbar__wordmark">{BRAND.name}</span>
        </Link>

        <nav className="navbar__nav" aria-label="Primary navigation">
          {NAV_LINKS.map((link) => (
            <NavLink
              key={link.path}
              to={link.path}
              end={link.path === '/'}
              className={({ isActive }) =>
                `navbar__link ${isActive ? 'navbar__link--active' : ''}`
              }
            >
              {link.label}
            </NavLink>
          ))}
        </nav>

        <div className="navbar__actions">
          <Link to="/contact" className="navbar__cta">
            <span>Inquire</span>
            <ArrowUpRight size={14} strokeWidth={1.6} />
          </Link>

          <button
            type="button"
            className="navbar__toggle"
            onClick={() => setMobileOpen((prev) => !prev)}
            aria-expanded={mobileOpen}
            aria-label={mobileOpen ? 'Close navigation menu' : 'Open navigation menu'}
          >
            {mobileOpen ? <X size={22} strokeWidth={1.5} /> : <Menu size={22} strokeWidth={1.5} />}
          </button>
        </div>
      </div>

      {/* Editorial Mobile Drawer */}
      <div className={`navbar__drawer ${mobileOpen ? 'is-open' : ''}`} aria-hidden={!mobileOpen}>
        <div className="container navbar__drawer-inner">
          <span className="eyebrow">Atelier Navigation</span>
          <ul className="navbar__drawer-list">
            {NAV_LINKS.map((link, idx) => (
              <li key={link.path}>
                <NavLink
                  to={link.path}
                  end={link.path === '/'}
                  className={({ isActive }) =>
                    `navbar__drawer-link ${isActive ? 'is-active' : ''}`
                  }
                >
                  <span className="navbar__drawer-num">0{idx + 1}</span>
                  <span>{link.label}</span>
                </NavLink>
              </li>
            ))}
          </ul>

          <div className="navbar__drawer-footer">
            <p className="navbar__drawer-tagline">{BRAND.tagline}</p>
            <div className="navbar__drawer-meta">
              <a href={`mailto:${BRAND.email}`}>{BRAND.email}</a>
              <span>{BRAND.cities.join(' · ')}</span>
            </div>
          </div>
        </div>
      </div>
    </header>
  );
}
