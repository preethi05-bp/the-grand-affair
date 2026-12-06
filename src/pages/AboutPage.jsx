import { Link } from 'react-router-dom';
import { ArrowRight, Compass } from 'lucide-react';
import { BRAND, PHILOSOPHY_PILLARS, PLANNING_APPROACH } from '../data/siteData';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import './AboutPage.css';

export default function AboutPage() {
  return (
    <div className="about-page">
      <section className="page-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow eyebrow--burgundy">About The Maison</span>
          <h1 className="display-title">
            Quietly monumental celebrations, crafted by <em>architects of atmosphere</em>.
          </h1>
          <p className="lead-copy">
            Since {BRAND.founded}, THE GRAND AFFAIR has partnered with discerning couples, families,
            and cultural houses across {BRAND.cities.join(', ')} to produce gatherings defined by
            clarity, emotion, and enduring beauty.
          </p>
        </div>
      </section>

      {/* Company Introduction */}
      <section className="section">
        <div className="container about-intro__grid">
          <Reveal className="about-intro__copy">
            <span className="eyebrow eyebrow--burgundy">Company Introduction</span>
            <h2 className="section-heading">
              An atelier born from <em>spatial design</em> and classic hospitality.
            </h2>
            <p className="lead-copy">
              THE GRAND AFFAIR was founded on a simple conviction: the finest celebrations do not
              feel staged—they feel inevitable, as though the architecture, florals, and music
              have always belonged together.
            </p>
            <p className="body-copy">
              Our multidisciplinary studio brings together creative directors, floral architects,
              lighting designers, and white-glove producers under one roof. Whether transforming a
              17th-century Italian villa or orchestrating a private gallery gala in Manhattan, we
              choreograph every sightline, scent, texture, and musical transition.
            </p>
            <div className="about-intro__metrics">
              <div>
                <strong>12</strong>
                <span>Annual Commissions Cap</span>
              </div>
              <div>
                <strong>180+</strong>
                <span>Bespoke Celebrations</span>
              </div>
              <div>
                <strong>4 Salons</strong>
                <span>Global Production Hubs</span>
              </div>
            </div>
          </Reveal>

          <Reveal delay={1} className="about-intro__media">
            <div className="editorial-frame about-intro__frame">
              <img
                src="/images/atelier-design.jpg"
                alt="The Grand Affair studio table with cotton stationery and architectural plans"
              />
            </div>
          </Reveal>
        </div>
      </section>

      {/* Philosophy */}
      <section className="section section--champagne">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Our Philosophy"
              title="Three principles that govern every commission"
              italicWord="every commission"
              description="Luxury is never loud. It lives in proportion, tactile materials, and the ease felt by every guest."
            />
          </Reveal>

          <div className="about-pillars">
            {PHILOSOPHY_PILLARS.map((pillar, idx) => (
              <Reveal key={pillar.number} delay={idx + 1} className="about-pillar-card">
                <span className="about-pillar-card__num">{pillar.number}</span>
                <h3>{pillar.title}</h3>
                <p>{pillar.description}</p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* Event Planning Approach */}
      <section className="section">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Our Approach"
              title="From first sketch to final encore"
              italicWord="final encore"
              description="Our four-phase methodology balances artistic discovery with disciplined engineering and calm on-site stewardship."
            />
          </Reveal>

          <div className="approach-timeline">
            {PLANNING_APPROACH.map((step, idx) => (
              <Reveal key={step.phase} delay={(idx % 3) + 1} className="approach-step">
                <span className="approach-step__phase">{step.phase}</span>
                <div className="approach-step__content">
                  <h3>{step.title}</h3>
                  <p>{step.detail}</p>
                </div>
              </Reveal>
            ))}
          </div>

          <Reveal className="about-footer-cta">
            <div className="about-footer-cta__box">
              <div>
                <span className="eyebrow">Next Step</span>
                <h3>Explore our signature worlds in 360° or schedule a private dialogue.</h3>
              </div>
              <div className="about-footer-cta__actions">
                <Link to="/experience" className="btn btn--outline-light">
                  <Compass size={15} strokeWidth={1.6} />
                  <span>Preview 360° Themes</span>
                </Link>
                <Link to="/contact" className="btn btn--light">
                  <span>Inquire With Us</span>
                  <ArrowRight size={14} strokeWidth={1.6} />
                </Link>
              </div>
            </div>
          </Reveal>
        </div>
      </section>
    </div>
  );
}
