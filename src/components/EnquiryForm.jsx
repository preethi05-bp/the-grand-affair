import { useEffect, useState } from 'react';
import { Check, Send } from 'lucide-react';
import {
  DESIGN_CUSTOMIZATION_OPTIONS,
  EVENT_CATEGORIES,
  PACKAGES,
  THEMES,
} from '../data/siteData';
import './EnquiryForm.css';

const getOptionValue = (value, options) =>
  options.find((option) => option.value === value)?.value || '';

const getOptionLabel = (value, options) =>
  options.find((option) => option.value === value)?.label || '';

const ENQUIRY_FIELD_LABELS = {
  full_name: 'Full Name',
  email: 'Email Address',
  phone: 'Telephone',
  event_type: 'Celebration Type',
  selected_package: 'Planning Tier',
  preferred_theme: 'Signature Theme Direction',
  flower_color: 'Flower Palette',
  lighting: 'Lighting Direction',
  decor: 'Decor Focus',
  event_date: 'Target Month & Year',
  location: 'Preferred Destination / Venue',
  guest_count: 'Estimated Guest Count',
  budget: 'Budget',
  vision: 'Your Vision & Atmosphere',
};

const getSubmissionError = (status, responseBody) => {
  if (status === 400) {
    const invalidFields =
      responseBody && typeof responseBody === 'object'
        ? Object.keys(responseBody)
            .filter((field) => Object.hasOwn(ENQUIRY_FIELD_LABELS, field))
            .map((field) => ENQUIRY_FIELD_LABELS[field])
        : [];

    return invalidFields.length
      ? `Please review these fields: ${invalidFields.join(', ')}.`
      : 'Please review your enquiry details and try again.';
  }

  if (status === 403) {
    return 'We could not verify this request. Please refresh the page and try again.';
  }

  return 'We could not submit your inquiry right now. Please try again.';
};

export default function EnquiryForm({
  defaultEvent = '',
  defaultPackage = '',
  defaultTheme = '',
  defaultFlowerColor = '',
  defaultLighting = '',
  defaultDecor = '',
}) {
  const [formState, setFormState] = useState({
    fullName: '',
    email: '',
    phone: '',
    eventType: defaultEvent || 'Weddings',
    selectedPackage: defaultPackage || '',
    preferredTheme: defaultTheme || '',
    flowerColor: getOptionValue(defaultFlowerColor, DESIGN_CUSTOMIZATION_OPTIONS.flowerColors),
    lighting: getOptionValue(defaultLighting, DESIGN_CUSTOMIZATION_OPTIONS.lighting),
    decor: getOptionValue(defaultDecor, DESIGN_CUSTOMIZATION_OPTIONS.decor),
    eventDate: '',
    location: '',
    guestCount: '',
    vision: '',
  });

  const [submitted, setSubmitted] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submissionError, setSubmissionError] = useState('');

  useEffect(() => {
    setFormState((prev) => ({
      ...prev,
      eventType: defaultEvent || prev.eventType,
      selectedPackage: defaultPackage || prev.selectedPackage,
      preferredTheme: defaultTheme || prev.preferredTheme,
      flowerColor:
        getOptionValue(defaultFlowerColor, DESIGN_CUSTOMIZATION_OPTIONS.flowerColors) ||
        prev.flowerColor,
      lighting:
        getOptionValue(defaultLighting, DESIGN_CUSTOMIZATION_OPTIONS.lighting) || prev.lighting,
      decor: getOptionValue(defaultDecor, DESIGN_CUSTOMIZATION_OPTIONS.decor) || prev.decor,
    }));
  }, [
    defaultDecor,
    defaultEvent,
    defaultFlowerColor,
    defaultLighting,
    defaultPackage,
    defaultTheme,
  ]);

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormState((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (isSubmitting) return;

    setIsSubmitting(true);
    setSubmissionError('');

    try {
      const csrfResponse = await fetch('/api/accounts/csrf/', {
        credentials: 'same-origin',
      });
      const csrfBody = await csrfResponse.json().catch(() => null);

      if (
        !csrfResponse.ok ||
        !csrfBody ||
        typeof csrfBody.csrf_token !== 'string' ||
        !csrfBody.csrf_token
      ) {
        setSubmissionError(getSubmissionError(csrfResponse.status, csrfBody));
        return;
      }

      const response = await fetch('/api/enquiries/', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRFToken': csrfBody.csrf_token,
        },
        body: JSON.stringify({
          full_name: formState.fullName,
          email: formState.email,
          phone: formState.phone,
          event_type: formState.eventType,
          selected_package: formState.selectedPackage,
          preferred_theme: formState.preferredTheme,
          flower_color: formState.flowerColor,
          lighting: formState.lighting,
          decor: formState.decor,
          event_date: formState.eventDate,
          location: formState.location,
          guest_count: formState.guestCount,
          budget: '',
          vision: formState.vision,
        }),
      });

      if (!response.ok) {
        const responseBody = await response.json().catch(() => null);
        setSubmissionError(getSubmissionError(response.status, responseBody));
        return;
      }

      setSubmitted(true);
    } catch {
      setSubmissionError('A network error prevented us from submitting your inquiry. Please try again.');
    } finally {
      setIsSubmitting(false);
    }
  };

  if (submitted) {
    return (
      <div className="enquiry-confirmation" role="status" aria-live="polite">
        <div className="enquiry-confirmation__badge">
          <Check size={22} strokeWidth={1.6} />
        </div>
        <span className="eyebrow eyebrow--burgundy">Dossier Received</span>
        <h3 className="enquiry-confirmation__title">
          Thank you, <em>{formState.fullName || 'dear guest'}</em>.
        </h3>
        <p className="body-copy">
          Your private inquiry for a{' '}
          <strong>{formState.eventType.toLowerCase()}</strong>
          {formState.location ? ` in ${formState.location}` : ''} has been logged with our Senior
          Concierge Desk. One of our founding directors will respond within 24 hours to arrange a
          private salon or virtual consultation.
        </p>
        <div className="enquiry-confirmation__summary">
          {formState.selectedPackage && (
            <div>
              <span>Package Interest</span>
              <strong>{formState.selectedPackage}</strong>
            </div>
          )}
          {formState.preferredTheme && (
            <div>
              <span>Preferred Aesthetic</span>
              <strong>{formState.preferredTheme}</strong>
            </div>
          )}
          {formState.flowerColor && (
            <div>
              <span>Flower Palette</span>
              <strong>
                {getOptionLabel(formState.flowerColor, DESIGN_CUSTOMIZATION_OPTIONS.flowerColors)}
              </strong>
            </div>
          )}
          {formState.lighting && (
            <div>
              <span>Lighting Direction</span>
              <strong>{getOptionLabel(formState.lighting, DESIGN_CUSTOMIZATION_OPTIONS.lighting)}</strong>
            </div>
          )}
          {formState.decor && (
            <div>
              <span>Decor Focus</span>
              <strong>{getOptionLabel(formState.decor, DESIGN_CUSTOMIZATION_OPTIONS.decor)}</strong>
            </div>
          )}
          {formState.eventDate && (
            <div>
              <span>Target Date</span>
              <strong>{formState.eventDate}</strong>
            </div>
          )}
        </div>
        <button
          type="button"
          className="btn btn--outline"
          onClick={() => setSubmitted(false)}
        >
          Submit Another Inquiry
        </button>
      </div>
    );
  }

  return (
    <form className="enquiry-form" onSubmit={handleSubmit} aria-busy={isSubmitting}>
      <div className="enquiry-form__grid">
        <div className="enquiry-field">
          <label htmlFor="fullName">Full Name *</label>
          <input
            id="fullName"
            name="fullName"
            type="text"
            required
            placeholder="e.g., Eleanor & Henri Laurent"
            value={formState.fullName}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field">
          <label htmlFor="email">Email Address *</label>
          <input
            id="email"
            name="email"
            type="email"
            required
            placeholder="eleanor@maisonlaurent.com"
            value={formState.email}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field">
          <label htmlFor="phone">Telephone</label>
          <input
            id="phone"
            name="phone"
            type="tel"
            placeholder="+1 (212) 555-0148"
            value={formState.phone}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field">
          <label htmlFor="eventType">Celebration Type *</label>
          <select
            id="eventType"
            name="eventType"
            required
            value={formState.eventType}
            onChange={handleChange}
          >
            {EVENT_CATEGORIES.map((ev) => (
              <option key={ev.id} value={ev.title}>
                {ev.title}
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field">
          <label htmlFor="selectedPackage">Planning Tier</label>
          <select
            id="selectedPackage"
            name="selectedPackage"
            value={formState.selectedPackage}
            onChange={handleChange}
          >
            <option value="">Advise Me During Consultation</option>
            {PACKAGES.map((pkg) => (
              <option key={pkg.id} value={pkg.name}>
                {pkg.name} ({pkg.investment})
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field">
          <label htmlFor="preferredTheme">Signature Theme Direction</label>
          <select
            id="preferredTheme"
            name="preferredTheme"
            value={formState.preferredTheme}
            onChange={handleChange}
          >
            <option value="">Open to Bespoke Direction</option>
            {THEMES.map((theme) => (
              <option key={theme.id} value={theme.name}>
                {theme.name}
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field">
          <label htmlFor="flowerColor">Flower Palette</label>
          <select
            id="flowerColor"
            name="flowerColor"
            value={formState.flowerColor}
            onChange={handleChange}
          >
            <option value="">Open to Planner's Direction</option>
            {DESIGN_CUSTOMIZATION_OPTIONS.flowerColors.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field">
          <label htmlFor="lighting">Lighting Direction</label>
          <select
            id="lighting"
            name="lighting"
            value={formState.lighting}
            onChange={handleChange}
          >
            <option value="">Open to Planner's Direction</option>
            {DESIGN_CUSTOMIZATION_OPTIONS.lighting.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field enquiry-field--full">
          <label htmlFor="decor">Decor Focus</label>
          <select id="decor" name="decor" value={formState.decor} onChange={handleChange}>
            <option value="">Open to Planner's Direction</option>
            {DESIGN_CUSTOMIZATION_OPTIONS.decor.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
        </div>

        <div className="enquiry-field">
          <label htmlFor="eventDate">Target Month & Year</label>
          <input
            id="eventDate"
            name="eventDate"
            type="text"
            placeholder="e.g., September 2027"
            value={formState.eventDate}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field">
          <label htmlFor="location">Preferred Destination / Venue</label>
          <input
            id="location"
            name="location"
            type="text"
            placeholder="e.g., Lake Como, Paris, or New York"
            value={formState.location}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field enquiry-field--full">
          <label htmlFor="guestCount">Estimated Guest Count</label>
          <input
            id="guestCount"
            name="guestCount"
            type="text"
            placeholder="e.g., 140 seated guests"
            value={formState.guestCount}
            onChange={handleChange}
          />
        </div>

        <div className="enquiry-field enquiry-field--full">
          <label htmlFor="vision">Your Vision & Atmosphere *</label>
          <textarea
            id="vision"
            name="vision"
            rows={4}
            required
            placeholder="Share the atmosphere, architectural setting, multi-day rhythm, or inspirations you envision for your celebration..."
            value={formState.vision}
            onChange={handleChange}
          />
        </div>
      </div>

      {submissionError && (
        <p className="enquiry-form__error" role="alert" aria-live="assertive">
          {submissionError}
        </p>
      )}

      <div className="enquiry-form__footer">
        <p className="enquiry-form__note">
          All inquiries are held in strict confidence by our private client directors.
        </p>
        <button type="submit" className="btn btn--primary" disabled={isSubmitting}>
          <span>{isSubmitting ? 'Submitting...' : 'Submit Private Inquiry'}</span>
          {!isSubmitting && <Send size={14} strokeWidth={1.6} />}
        </button>
      </div>
    </form>
  );
}
