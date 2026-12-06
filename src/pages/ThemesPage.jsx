import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Compass, Check } from 'lucide-react';
import { THEMES } from '../data/siteData';
import Reveal from '../components/Reveal';
import './ThemesPage.css';

const MOOD_FILTERS = ['All Worlds', 'Palatial & Heritage', 'Botanical & Coastal', 'Contemporary & Ethereal'];

function matchesFilter(theme, filter) {
  if (filter === 'All Worlds') return true;
  if (filter === 'Palatial & Heritage') {
    return theme.id === 'royal-elegance' || theme.id === 'traditional-grandeur';
  }
  if (filter === 'Botanical & Coastal') {
    return theme.id === 'garden-romance' || theme.id === 'beach-paradise';
  }
  if (filter === 'Contemporary & Ethereal') {
    return theme.id === 'modern-minimal' || theme.id === 'fairytale';
  }
  return true;
}

export default function ThemesPage() {
  const [activeFilter, setActiveFilter] = useState('All Worlds');
  const filteredThemes = THEMES.filter((theme) => matchesFilter(theme, activeFilter));

  return (
    <div className="themes-page">
      <section className="page-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow eyebrow--burgundy">Theme Gallery</span>
          <h1 className="display-title">
            Six curated worlds of <em>atmosphere and craft</em>.
          </h1>
          <p className="lead-copy">
            Each signature aesthetic serves as an architectural starting point—custom-calibrated to
            your venue, season, and personal narrative.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          {/* Editorial Filter Bar */}
          <div className="themes-filter" role="group" aria-label="Filter themes by aesthetic">
            {MOOD_FILTERS.map((filter) => (
              <button
                key={filter}
                type="button"
                className={`themes-filter__btn ${activeFilter === filter ? 'is-active' : ''}`}
                onClick={() => setActiveFilter(filter)}
              >
                {filter}
              </button>
            ))}
          </div>

          <div className="themes-archive">
            {filteredThemes.map((theme, index) => (
              <Reveal key={theme.id} className="theme-showcase">
                <article id={theme.id} className="theme-showcase__card">
                  <div className="editorial-frame theme-showcase__media">
                    {theme.galleryImage === null ? (
                      <div
                        className="theme-showcase__placeholder"
                        role="img"
                        aria-label="Traditional Grandeur image pending: human-free Indian mandap photography is required"
                      >
                        <span className="theme-showcase__placeholder-title">{theme.name}</span>
                        <span className="theme-showcase__placeholder-note">
                          Human-free mandap image pending
                        </span>
                      </div>
                    ) : (
                      <img
                        src={theme.galleryImage || theme.image}
                        alt={theme.galleryImage ? theme.galleryImageAlt : theme.imageAlt}
                      />
                    )}
                    <span className="theme-showcase__index">0{index + 1}</span>
                  </div>

                  <div className="theme-showcase__body">
                    <div className="theme-showcase__top">
                      <div>
                        <span className="theme-showcase__mood">{theme.mood}</span>
                        <h2 className="section-heading">{theme.name}</h2>
                      </div>
                      <div className="theme-showcase__palette">
                        <div className="theme-showcase__dots">
                          {theme.palette.map((hex) => (
                            <span
                              key={hex}
                              className="swatch swatch--lg"
                              style={{ backgroundColor: hex }}
                            />
                          ))}
                        </div>
                        <small>{theme.paletteNames}</small>
                      </div>
                    </div>

                    <p className="theme-showcase__venue">
                      Ideal Settings: <strong>{theme.venueFit}</strong>
                    </p>
                    <p className="body-copy">{theme.description}</p>

                    <ul className="theme-showcase__details">
                      {theme.details.map((detail) => (
                        <li key={detail}>
                          <Check size={14} strokeWidth={1.6} />
                          <span>{detail}</span>
                        </li>
                      ))}
                    </ul>

                    <div className="theme-showcase__actions">
                      <Link
                        to={`/contact?theme=${encodeURIComponent(theme.name)}`}
                        className="btn btn--primary"
                      >
                        <span>Enquire About {theme.name}</span>
                        <ArrowRight size={14} strokeWidth={1.6} />
                      </Link>
                      <Link
                        to={`/experience?theme=${encodeURIComponent(theme.id)}`}
                        className="btn btn--outline"
                      >
                        <Compass size={14} strokeWidth={1.6} />
                        <span>Preview in 360° Studio</span>
                      </Link>
                    </div>
                  </div>
                </article>
              </Reveal>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}
