import './SectionHeader.css';

export default function SectionHeader({
  eyebrow,
  title,
  italicWord,
  description,
  align = 'left',
  dark = false,
  action,
}) {
  const renderTitle = () => {
    if (!italicWord || !title.includes(italicWord)) {
      return title;
    }
    const parts = title.split(italicWord);
    return (
      <>
        {parts[0]}
        <em>{italicWord}</em>
        {parts.slice(1).join(italicWord)}
      </>
    );
  };

  return (
    <div
      className={`section-header section-header--${align} ${
        dark ? 'section-header--dark' : ''
      }`}
    >
      <div className="section-header__copy">
        {eyebrow && (
          <span className={`eyebrow ${dark ? '' : 'eyebrow--burgundy'}`}>{eyebrow}</span>
        )}
        <h2 className="section-heading">{renderTitle()}</h2>
        {description && <p className="lead-copy section-header__desc">{description}</p>}
      </div>
      {action && <div className="section-header__action">{action}</div>}
    </div>
  );
}
