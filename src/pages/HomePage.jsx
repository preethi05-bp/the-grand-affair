import { useEffect, useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowDown, ArrowRight, ArrowUpRight, Check, Compass, Sparkles } from 'lucide-react';
import {
  EVENT_CATEGORIES,
  HERO_DATA,
  PACKAGES,
  PHILOSOPHY_PILLARS,
  TESTIMONIALS,
  THEMES,
} from '../data/siteData';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import PanoramaViewerScaffold from '../experience/PanoramaViewerScaffold';
import './HomePage.css';

export default function HomePage() {
  const heroRef = useRef(null);

  useEffect(() => {
    const hero = heroRef.current;
    if (!hero) return undefined;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) return undefined;

    const state = {
      targetX: 0,
      targetY: 0,
      currentX: 0,
      currentY: 0,
      targetCursorX: 50,
      targetCursorY: 46,
      currentCursorX: 50,
      currentCursorY: 46,
      scrollProgress: 0,
      rafId: 0,
    };

    const applyStyles = () => {
      hero.style.setProperty('--hero-parallax-x', `${(state.currentX * -14).toFixed(2)}px`);
      hero.style.setProperty('--hero-parallax-y', `${(state.currentY * -9).toFixed(2)}px`);
      hero.style.setProperty('--hero-content-x', `${(state.currentX * 4.5).toFixed(2)}px`);
      hero.style.setProperty('--hero-content-y', `${(state.currentY * 3).toFixed(2)}px`);
      hero.style.setProperty('--hero-cursor-x', `${state.currentCursorX.toFixed(2)}%`);
      hero.style.setProperty('--hero-cursor-y', `${state.currentCursorY.toFixed(2)}%`);
      hero.style.setProperty('--hero-scroll', state.scrollProgress.toFixed(4));
    };

    const tick = () => {
      const ease = 0.085;
      state.currentX += (state.targetX - state.currentX) * ease;
      state.currentY += (state.targetY - state.currentY) * ease;
      state.currentCursorX += (state.targetCursorX - state.currentCursorX) * ease;
      state.currentCursorY += (state.targetCursorY - state.currentCursorY) * ease;

      applyStyles();

      const settled =
        Math.abs(state.targetX - state.currentX) < 0.0008 &&
        Math.abs(state.targetY - state.currentY) < 0.0008 &&
        Math.abs(state.targetCursorX - state.currentCursorX) < 0.02 &&
        Math.abs(state.targetCursorY - state.currentCursorY) < 0.02;

      if (!settled) {
        state.rafId = window.requestAnimationFrame(tick);
      } else {
        state.rafId = 0;
      }
    };

    const scheduleTick = () => {
      if (!state.rafId) {
        state.rafId = window.requestAnimationFrame(tick);
      }
    };

    const handlePointerMove = (event) => {
      if (event.pointerType === 'touch') return;
      const bounds = hero.getBoundingClientRect();
      if (!bounds.width || !bounds.height) return;
      const nx = (event.clientX - bounds.left) / bounds.width - 0.5;
      const ny = (event.clientY - bounds.top) / bounds.height - 0.5;
      state.targetX = Math.max(-0.5, Math.min(0.5, nx));
      state.targetY = Math.max(-0.5, Math.min(0.5, ny));
      state.targetCursorX = (state.targetX + 0.5) * 100;
      state.targetCursorY = (state.targetY + 0.5) * 100;
      scheduleTick();
    };

    const resetParallax = () => {
      state.targetX = 0;
      state.targetY = 0;
      state.targetCursorX = 50;
      state.targetCursorY = 46;
      scheduleTick();
    };

    const handleScroll = () => {
      const height = hero.offsetHeight || window.innerHeight || 1;
      const nextProgress = Math.max(0, Math.min(1, window.scrollY / (height * 0.85)));
      if (nextProgress !== state.scrollProgress) {
        state.scrollProgress = nextProgress;
        applyStyles();
      }
    };

    handleScroll();
    hero.addEventListener('pointermove', handlePointerMove, { passive: true });
    hero.addEventListener('pointerleave', resetParallax);
    window.addEventListener('scroll', handleScroll, { passive: true });

    return () => {
      if (state.rafId) window.cancelAnimationFrame(state.rafId);
      hero.removeEventListener('pointermove', handlePointerMove);
      hero.removeEventListener('pointerleave', resetParallax);
      window.removeEventListener('scroll', handleScroll);
    };
  }, []);

  return (
    <div className="home-page">
      {/* 1. HERO SECTION */}
      <section className="hero hero--cinematic" ref={heroRef}>
        <div className="hero__media">
          <img
            src={HERO_DATA.image}
            alt={HERO_DATA.imageAlt}
            className="hero__img"
            loading="eager"
            fetchPriority="high"
            decoding="async"
          />
          <div className="hero__overlay" />
          <div className="hero__ambient-light" aria-hidden="true" />
          <div className="hero__reveal-veil" aria-hidden="true" />
        </div>

        <div className="hero__frame" aria-hidden="true" />

        <div className="container hero__content">
          <div className="hero__top-meta">
            <span className="hero__brand-rule" aria-hidden="true" />
            <span className="hero__brand">THE GRAND AFFAIR</span>
            <span className="hero__brand-rule" aria-hidden="true" />
          </div>

          <div className="hero__center">
            <span className="hero__chapter">Bespoke celebrations · Since 2016</span>
            <h1 className="hero__title">
              <span className="hero__title-line">
                <span className="hero__title-inner">Every Celebration,</span>
              </span>
              <span className="hero__title-line">
                <em className="hero__title-inner hero__title-inner--em">A Masterpiece.</em>
              </span>
            </h1>
            <p className="hero__description">
              Thoughtfully designed celebrations. Unforgettable experiences.
            </p>
            <div className="hero__actions">
              <Link to="/themes" className="btn btn--light hero__btn">
                <span>Explore Our Themes</span>
                <ArrowRight size={15} strokeWidth={1.6} />
              </Link>
              <Link to="/contact?event=Weddings" className="btn btn--outline-light hero__btn">
                <span>Plan Your Event</span>
                <ArrowUpRight size={15} strokeWidth={1.6} />
              </Link>
            </div>
          </div>

          <div className="hero__bottom">
            <a href="#atelier-story" className="hero__scroll-cue">
              <span>Scroll to Explore</span>
              <span className="hero__scroll-mark" aria-hidden="true">
                <ArrowDown size={14} strokeWidth={1.4} />
              </span>
            </a>
          </div>
        </div>
      </section>

      {/* 2. ABOUT US — ATELIER INTRODUCTION & PHILOSOPHY */}
      <section id="atelier-story" className="section home-about">
        <div className="container home-about__grid">
          <Reveal className="home-about__media-col">
            <div className="editorial-frame home-about__frame">
              <img
                src="/images/atelier-design.jpg"
                alt="The Grand Affair design atelier table with stationery, wax seals, and floor plans"
              />
            </div>
            <p className="home-about__caption">
              Atelier Desk · Custom cotton stationery, floor plan drafting & seasonal florals
            </p>
          </Reveal>

          <Reveal className="home-about__content-col" delay={1}>
            <span className="eyebrow eyebrow--burgundy">The Atelier</span>
            <h2 className="section-heading">
              Architecture, florals, and <em>unhurried hospitality</em>.
            </h2>
            <p className="lead-copy">
              Founded in 2016, THE GRAND AFFAIR is an international wedding and celebration house
              dedicated to composing deeply personal environments that feel both monumental and
              effortlessly intimate.
            </p>
            <p className="body-copy">
              Every commission begins with light, proportion, and narrative. Rather than applying
              templates, our directors orchestrate bespoke florals, custom table architecture, and
              sensory pacing tailored to historic estates, private villas, and cultural landmarks.
            </p>

            <div className="home-about__pillars">
              {PHILOSOPHY_PILLARS.map((pillar) => (
                <div key={pillar.number} className="home-pillar">
                  <span className="home-pillar__num">{pillar.number}</span>
                  <div>
                    <h3>{pillar.title}</h3>
                    <p>{pillar.description}</p>
                  </div>
                </div>
              ))}
            </div>

            <div className="home-about__cta">
              <Link to="/about" className="btn btn--outline">
                <span>Our Philosophy & Approach</span>
                <ArrowRight size={14} strokeWidth={1.6} />
              </Link>
            </div>
          </Reveal>
        </div>
      </section>

      {/* 3. EVENTS PORTFOLIO */}
      <section className="section section--champagne home-events">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Curated Celebrations"
              title="Occasions shaped with poise"
              italicWord="poise"
              description="From multi-day destination weddings to discreet executive galas, each gathering is produced with editorial clarity and bespoke warmth."
              action={
                <Link to="/events" className="btn btn--outline">
                  <span>View All Celebrations</span>
                  <ArrowRight size={14} strokeWidth={1.6} />
                </Link>
              }
            />
          </Reveal>

          <div className="home-events__layout">
            {/* Featured Lead Event — Weddings */}
            <Reveal className="event-feature">
              <Link to={`/events#${EVENT_CATEGORIES[0].id}`} className="event-feature__link">
                <div className="editorial-frame event-feature__img">
                  <img
                    src={EVENT_CATEGORIES[0].image}
                    alt={EVENT_CATEGORIES[0].imageAlt}
                  />
                </div>
                <div className="event-feature__body">
                  <div className="event-feature__meta">
                    <span>{EVENT_CATEGORIES[0].number}</span>
                    <span>{EVENT_CATEGORIES[0].startingGuestCount}</span>
                  </div>
                  <h3>{EVENT_CATEGORIES[0].title}</h3>
                  <p className="event-feature__sub">{EVENT_CATEGORIES[0].subtitle}</p>
                  <p className="body-copy">{EVENT_CATEGORIES[0].description}</p>
                  <span className="btn--ghost-gold event-feature__more">
                    <span>Explore Weddings</span>
                    <ArrowRight size={14} strokeWidth={1.6} />
                  </span>
                </div>
              </Link>
            </Reveal>

            {/* Remaining 4 Event Categories */}
            <div className="home-events__list">
              {EVENT_CATEGORIES.slice(1).map((event, index) => (
                <Reveal key={event.id} delay={(index % 3) + 1}>
                  <Link to={`/events#${event.id}`} className="event-row">
                    <div className="editorial-frame event-row__thumb">
                      <img src={event.image} alt={event.imageAlt} />
                    </div>
                    <div className="event-row__content">
                      <div className="event-row__top">
                        <span className="event-row__num">{event.number}</span>
                        <span className="event-row__guests">{event.startingGuestCount}</span>
                      </div>
                      <h3>{event.title}</h3>
                      <p>{event.subtitle}</p>
                    </div>
                    <ArrowUpRight className="event-row__arrow" size={18} strokeWidth={1.5} />
                  </Link>
                </Reveal>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 4. THEME GALLERY */}
      <section className="section home-themes">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Aesthetic Worlds"
              title="The Signature Theme Gallery"
              italicWord="Theme Gallery"
              description="Six distinct atmospheric worlds—each composed through material palettes, architectural florals, and candlelit staging."
              action={
                <Link to="/themes" className="btn btn--outline">
                  <span>Explore All 6 Themes</span>
                  <ArrowRight size={14} strokeWidth={1.6} />
                </Link>
              }
            />
          </Reveal>

          <div className="themes-grid">
            {THEMES.map((theme, idx) => (
              <Reveal key={theme.id} delay={(idx % 3) + 1} className="theme-card">
                <Link to={`/themes#${theme.id}`} className="theme-card__link">
                  <div className="editorial-frame theme-card__media">
                    <img src={theme.image} alt={theme.imageAlt} />
                    <span className="theme-card__mood">{theme.mood}</span>
                  </div>
                  <div className="theme-card__body">
                    <div className="theme-card__header">
                      <h3>{theme.name}</h3>
                      <div className="theme-card__swatches" aria-label={theme.paletteNames}>
                        {theme.palette.map((hex) => (
                          <span
                            key={hex}
                            className="swatch"
                            style={{ backgroundColor: hex }}
                          />
                        ))}
                      </div>
                    </div>
                    <p className="theme-card__venue">{theme.venueFit}</p>
                    <p className="theme-card__desc">{theme.description}</p>
                  </div>
                </Link>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* 5. SIGNATURE 360° EXPERIENCE */}
      <section className="section section--burgundy home-experience">
        <div className="container">
          <Reveal>
            <SectionHeader
              dark
              eyebrow="Signature 360° Experience"
              title="Step inside your celebration before it is built"
              italicWord="before it is built"
              description="Explore our signature themes through our upcoming Three.js & React Three Fiber spatial architecture—previewing lighting plots, floral installations, and tabletop sightlines."
              action={
                <Link to="/experience" className="btn btn--outline-light">
                  <Compass size={15} strokeWidth={1.6} />
                  <span>Open 360° Studio Architecture</span>
                </Link>
              }
            />
          </Reveal>

          <Reveal delay={1}>
            <PanoramaViewerScaffold compact />
          </Reveal>
        </div>
      </section>

      {/* 6. PACKAGES */}
      <section className="section section--ivory-soft home-packages">
        <div className="container">
          <Reveal>
            <SectionHeader
              align="center"
              eyebrow="Commission Tiers"
              title="Bespoke Planning Packages"
              italicWord="Planning Packages"
              description="Three tailored levels of partnership designed around the scale, geography, and creative ambition of your celebration."
            />
          </Reveal>

          <div className="packages-grid">
            {PACKAGES.map((pkg, idx) => (
              <Reveal
                key={pkg.id}
                delay={idx + 1}
                className={`package-card ${pkg.featured ? 'package-card--featured' : ''}`}
              >
                <div className="package-card__top">
                  <div className="package-card__tier-row">
                    <span className="package-card__tier">{pkg.tier}</span>
                    {pkg.featured && (
                      <span className="package-card__badge">
                        <Sparkles size={11} strokeWidth={1.6} />
                        <span>Signature Choice</span>
                      </span>
                    )}
                  </div>
                  <h3 className="package-card__name">{pkg.name}</h3>
                  <p className="package-card__subtitle">{pkg.subtitle}</p>
                  <p className="package-card__investment">{pkg.investment}</p>
                </div>

                <hr className="editorial-rule" />

                <p className="package-card__desc">{pkg.description}</p>

                <ul className="package-card__list">
                  {pkg.inclusions.slice(0, 4).map((item) => (
                    <li key={item}>
                      <Check size={14} strokeWidth={1.6} />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>

                <div className="package-card__actions">
                  <Link
                    to={`/contact?package=${encodeURIComponent(pkg.name)}`}
                    className={`btn ${pkg.featured ? 'btn--primary' : 'btn--outline'}`}
                  >
                    <span>Enquire About {pkg.tier}</span>
                    <ArrowRight size={14} strokeWidth={1.6} />
                  </Link>
                  <Link to="/packages" className="package-card__details-link">
                    View Full Dossier
                  </Link>
                </div>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* 7. EDITORIAL TESTIMONIALS & CONTACT INVITATION */}
      <section className="section home-testimonials">
        <div className="container">
          <div className="testimonials-grid">
            {TESTIMONIALS.map((item, idx) => (
              <Reveal key={item.author} delay={idx + 1} className="testimonial-block">
                <span className="testimonial-block__mark" aria-hidden="true">
                  “
                </span>
                <blockquote>{item.quote}</blockquote>
                <footer>
                  <strong>{item.author}</strong>
                  <span>{item.event}</span>
                </footer>
              </Reveal>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}
