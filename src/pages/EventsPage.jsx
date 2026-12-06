import { Link } from 'react-router-dom';
import { ArrowRight, Check } from 'lucide-react';
import { EVENT_CATEGORIES } from '../data/siteData';
import Reveal from '../components/Reveal';
import './EventsPage.css';

export default function EventsPage() {
  return (
    <div className="events-page">
      <section className="page-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow eyebrow--burgundy">Celebration Portfolio</span>
          <h1 className="display-title">
            Every gathering composed with <em>editorial poise</em>.
          </h1>
          <p className="lead-copy">
            From multi-day destination weddings to black-tie receptions and private maison galas,
            explore the five pillars of our celebration practice.
          </p>
        </div>
      </section>

      <section className="section events-showcase">
        <div className="container events-showcase__list">
          {EVENT_CATEGORIES.map((event, idx) => (
            <Reveal
              key={event.id}
              className={`event-detail ${idx % 2 === 1 ? 'event-detail--reversed' : ''}`}
            >
              <article id={event.id} className="event-detail__inner">
                <div className="editorial-frame event-detail__media">
                  <img src={event.image} alt={event.imageAlt} />
                </div>

                <div className="event-detail__body">
                  <div className="event-detail__meta">
                    <span>{event.number}</span>
                    <span>{event.startingGuestCount}</span>
                  </div>

                  <h2 className="section-heading">{event.title}</h2>
                  <p className="event-detail__subtitle">{event.subtitle}</p>
                  <p className="body-copy">{event.description}</p>

                  <ul className="event-detail__highlights">
                    {event.highlights.map((item) => (
                      <li key={item}>
                        <Check size={14} strokeWidth={1.6} />
                        <span>{item}</span>
                      </li>
                    ))}
                  </ul>

                  <div className="event-detail__actions">
                    <Link
                      to={`/contact?event=${encodeURIComponent(event.title)}`}
                      className="btn btn--primary"
                    >
                      <span>Plan Your {event.title === 'Corporate Events' ? 'Event' : event.title.slice(0, -1)}</span>
                      <ArrowRight size={14} strokeWidth={1.6} />
                    </Link>
                    <Link to="/themes" className="btn btn--outline">
                      <span>Explore Matching Themes</span>
                    </Link>
                  </div>
                </div>
              </article>
            </Reveal>
          ))}
        </div>
      </section>
    </div>
  );
}
