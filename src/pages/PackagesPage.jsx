import { Link } from 'react-router-dom';
import { ArrowRight, Check, Sparkles } from 'lucide-react';
import { PACKAGES } from '../data/siteData';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import './PackagesPage.css';

const BESPOKE_ADDONS = [
  {
    title: '360° Custom Venue Digital Twin',
    description:
      'Bespoke equirectangular 3D pre-visualization of your actual chosen estate with custom floral and lighting plots.',
  },
  {
    title: 'Multi-Day Hospitality Concierge',
    description:
      'Dedicated bilingual concierge desk managing private aviation, villa buyouts, yacht charters, and curated guest excursions.',
  },
  {
    title: 'Editorial Print & Stationery Atelier',
    description:
      'Custom crest illustration, letterpress cotton suites, hand-dyed silk ribbons, and wax-sealed welcome folios.',
  },
  {
    title: 'Architectural Tenting & Pavilions',
    description:
      'Custom glass or clear-span structures engineered with hardwood flooring, draped ceilings, and integrated climate control.',
  },
];

export default function PackagesPage() {
  return (
    <div className="packages-page">
      <section className="page-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow eyebrow--burgundy">Commission Structure</span>
          <h1 className="display-title">
            Three tiers of <em>devoted stewardship</em>.
          </h1>
          <p className="lead-copy">
            Every celebration receives senior creative direction. Select the scope of partnership
            suited to your destination, timeline, and production complexity.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="packages-detail-grid">
            {PACKAGES.map((pkg, idx) => (
              <Reveal
                key={pkg.id}
                delay={idx + 1}
                className={`pkg-dossier ${pkg.featured ? 'pkg-dossier--featured' : ''}`}
              >
                <div className="pkg-dossier__head">
                  <div className="pkg-dossier__tier-row">
                    <span>{pkg.tier}</span>
                    {pkg.featured && (
                      <span className="pkg-dossier__badge">
                        <Sparkles size={11} strokeWidth={1.6} />
                        <span>Most Requested</span>
                      </span>
                    )}
                  </div>
                  <h2>{pkg.name}</h2>
                  <p className="pkg-dossier__subtitle">{pkg.subtitle}</p>
                  <p className="pkg-dossier__investment">{pkg.investment}</p>
                  <p className="pkg-dossier__ideal">Ideal for: {pkg.idealFor}</p>
                </div>

                <hr className="editorial-rule" />

                <p className="body-copy">{pkg.description}</p>

                <ul className="pkg-dossier__list">
                  {pkg.inclusions.map((item) => (
                    <li key={item}>
                      <Check size={14} strokeWidth={1.6} />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>

                <div className="pkg-dossier__cta">
                  <Link
                    to={`/contact?package=${encodeURIComponent(pkg.name)}`}
                    className={`btn ${pkg.featured ? 'btn--primary' : 'btn--outline'}`}
                  >
                    <span>Enquire About {pkg.name}</span>
                    <ArrowRight size={14} strokeWidth={1.6} />
                  </Link>
                </div>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      <section className="section section--champagne">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Bespoke Commissions"
              title="Tailored atelier extensions"
              italicWord="atelier extensions"
              description="Available alongside any planning tier to deepen spatial personalization and guest hospitality."
            />
          </Reveal>

          <div className="addons-grid">
            {BESPOKE_ADDONS.map((addon, idx) => (
              <Reveal key={addon.title} delay={(idx % 2) + 1} className="addon-card">
                <h3>{addon.title}</h3>
                <p>{addon.description}</p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}
