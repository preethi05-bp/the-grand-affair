import { useEffect, useMemo, useState } from 'react';
import { useSearchParams, Link } from 'react-router-dom';
import { Box, Compass, Cpu, Eye, ArrowRight } from 'lucide-react';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import Panorama360Viewer, { PanoramaErrorBoundary } from '../experience/Panorama360Viewer';
import { PANORAMA_ENGINE_CONFIG, THEME_360_SCENES } from '../experience/themeScenes';
import './ExperiencePage.css';
import './ExperiencePage.integration.css';

const EXPERIENCE_FEATURES = [
  { icon: Compass, title: 'Venue 360° Previews', description: 'Explore the six existing equirectangular venue environments while genuine decorated event captures are prepared.' },
  { icon: Eye, title: 'Interactive Venue Hotspots', description: 'Select stage, entrance, seating, dining, lighting, and decoration markers within each 360° venue preview.' },
  { icon: Box, title: 'Six Signature Themes', description: 'Switch between Royal Elegance, Garden Romance, Modern Minimal, Beach Paradise, Fairytale, and Traditional Grandeur.' },
  { icon: Cpu, title: 'Built with React Three Fiber', description: 'Three.js, React Three Fiber, and Drei render the existing venue panoramas; decorated captures can replace them when supplied.' },
];

export default function ExperiencePage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const requestedTheme = searchParams.get('theme') || THEME_360_SCENES[0].id;
  const initialScene = useMemo(
    () => THEME_360_SCENES.find((scene) => scene.id === requestedTheme) || THEME_360_SCENES[0],
    [requestedTheme]
  );
  const [activeSceneId, setActiveSceneId] = useState(initialScene.id);

  useEffect(() => {
    setActiveSceneId(initialScene.id);
  }, [initialScene.id]);

  const activeScene = THEME_360_SCENES.find((scene) => scene.id === activeSceneId) || THEME_360_SCENES[0];

  const handleSelectTheme = (sceneId) => {
    setActiveSceneId(sceneId);
    setSearchParams({ theme: sceneId }, { replace: true });
  };

  return (
    <div className="experience-page">
      <section className="page-banner experience-banner">
        <div className="container page-banner__inner">
          <span className="eyebrow">Signature 360° Venue Previews</span>
          <h1 className="display-title">Step inside the celebration, <em>before it begins</em>.</h1>
          <p className="lead-copy">
            Explore six existing venue environments in 360°. These are temporary venue previews,
            not finished decorated event scenes; genuine decorated panoramas remain a future upgrade.
          </p>
        </div>
      </section>

      <section className="section section--burgundy">
        <div className="container">
          <Reveal>
            <SectionHeader
              dark
              eyebrow="Interactive Venue Explorer"
              title="Find the atmosphere that feels like yours"
              italicWord="feels like yours"
              description="Choose a theme, drag to look around its venue in every direction, and select markers to inspect its layout and design details."
            />
          </Reveal>

          <div className="experience-viewer-wrap">
            <div className="experience-theme-picker" role="group" aria-label="Choose a venue theme">
              {THEME_360_SCENES.map((scene, index) => {
                const isActive = scene.id === activeScene.id;
                return (
                  <button
                    key={scene.id}
                    type="button"
                    className={`experience-theme-picker__button ${isActive ? 'is-active' : ''}`}
                    aria-pressed={isActive}
                    onClick={() => handleSelectTheme(scene.id)}
                  >
                    <span className="experience-theme-picker__number">{String(index + 1).padStart(2, '0')}</span>
                    <span>{scene.title}</span>
                  </button>
                );
              })}
            </div>

            <PanoramaErrorBoundary
              resetKey={activeScene.id}
              fallback={({ resetError }) => (
                <div className="panorama360-error">
                  <div>
                    <span className="panorama360-eyebrow">THE GRAND AFFAIR · VENUE PREVIEW</span>
                    <p>{activeScene.description}</p>
                    <button type="button" className="panorama360-close" onClick={resetError}>
                      Reload Theme Preview
                    </button>
                  </div>
                </div>
              )}
            >
              <Panorama360Viewer scene={activeScene} />
            </PanoramaErrorBoundary>
          </div>

          <p className="experience-asset-note">{activeScene.description}</p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <Reveal>
            <SectionHeader
              eyebrow="Designed to be explored"
              title="Every detail has a place"
              italicWord="a place"
              description={`${PANORAMA_ENGINE_CONFIG.renderer} renders the existing venue panoramas at ${PANORAMA_ENGINE_CONFIG.targetAssetResolution}. These are venue previews; decorated event captures remain a future upgrade.`}
              action={
                <Link to="/contact?event=Weddings" className="btn btn--primary">
                  <span>Plan Your Celebration</span>
                  <ArrowRight size={14} strokeWidth={1.6} />
                </Link>
              }
            />
          </Reveal>

          <div className="experience-pillars">
            {EXPERIENCE_FEATURES.map((feat, idx) => {
              const Icon = feat.icon;
              return (
                <Reveal key={feat.title} delay={(idx % 2) + 1} className="experience-pillar">
                  <div className="experience-pillar__icon"><Icon size={20} strokeWidth={1.5} /></div>
                  <h3>{feat.title}</h3>
                  <p>{feat.description}</p>
                </Reveal>
              );
            })}
          </div>
        </div>
      </section>
    </div>
  );
}
