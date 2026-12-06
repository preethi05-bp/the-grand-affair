import { useState } from 'react';
import { Link } from 'react-router-dom';
import { Compass, Layers, Sparkles, ArrowUpRight, Eye } from 'lucide-react';
import { PANORAMA_ENGINE_CONFIG, THEME_360_SCENES } from './themeScenes';
import './PanoramaViewerScaffold.css';

/**
 * PanoramaViewerScaffold
 *
 * Stage 1 Architectural Preview & Contract Boundary for the upcoming
 * Three.js / React Three Fiber 360° virtual venue explorer.
 *
 * Keeps the interactive theme switcher and spatial hotspot registry active
 * while deferring actual WebGL `<Canvas>` equirectangular rendering to Stage 2.
 */
export default function PanoramaViewerScaffold({ initialThemeId = 'royal-elegance', compact = false }) {
  const [activeSceneId, setActiveSceneId] = useState(initialThemeId);
  const activeScene =
    THEME_360_SCENES.find((scene) => scene.id === activeSceneId) || THEME_360_SCENES[0];

  const [selectedHotspotId, setSelectedHotspotId] = useState(
    activeScene.hotspots[0]?.id || null
  );

  const handleSelectScene = (scene) => {
    setActiveSceneId(scene.id);
    setSelectedHotspotId(scene.hotspots[0]?.id || null);
  };

  const selectedHotspot =
    activeScene.hotspots.find((h) => h.id === selectedHotspotId) || activeScene.hotspots[0];

  return (
    <div className={`panorama-scaffold ${compact ? 'panorama-scaffold--compact' : ''}`}>
      {/* Theme Selector Bar */}
      <div className="panorama-scaffold__tabs" role="tablist" aria-label="360° Theme Environments">
        {THEME_360_SCENES.map((scene, index) => {
          const isActive = scene.id === activeScene.id;
          return (
            <button
              key={scene.id}
              type="button"
              role="tab"
              aria-selected={isActive}
              className={`panorama-tab ${isActive ? 'is-active' : ''}`}
              onClick={() => handleSelectScene(scene)}
            >
              <span className="panorama-tab__num">0{index + 1}</span>
              <span className="panorama-tab__title">{scene.title}</span>
            </button>
          );
        })}
      </div>

      {/* Main Preview Stage + Architectural Inspector */}
      <div className="panorama-stage">
        <div className="panorama-viewport">
          <img
            src={activeScene.previewImage}
            alt={`${activeScene.title} — ${activeScene.venueName} architectural preview`}
            className="panorama-viewport__image"
          />
          <div className="panorama-viewport__scrim" />

          {/* Architectural Horizon & Reticle Overlay */}
          <div className="panorama-viewport__hud">
            <div className="panorama-viewport__top">
              <span className="panorama-pill">
                <Compass size={13} strokeWidth={1.6} />
                <span>Venue 360° Preview · Decorated Capture Pending</span>
              </span>
              <span className="panorama-coords">DECORATED EVENT ENVIRONMENT · DESIGN DIRECTION</span>
            </div>

            {/* Interactive Spatial Hotspot Pins Preview */}
            <div className="panorama-hotspots" aria-label="Proposed event design hotspots">
              {activeScene.hotspots.map((hotspot, i) => {
                const isSelected = selectedHotspot?.id === hotspot.id;
                return (
                  <button
                    key={hotspot.id}
                    type="button"
                    className={`panorama-pin ${isSelected ? 'is-selected' : ''}`}
                    style={{
                      left: `${hotspot.previewPercent.x}%`,
                      top: `${hotspot.previewPercent.y}%`,
                    }}
                    onClick={() => setSelectedHotspotId(hotspot.id)}
                    aria-label={`Preview proposed ${hotspot.label} design`}
                  >
                    <span className="panorama-pin__ring" />
                    <span className="panorama-pin__dot">{i + 1}</span>
                    <span className="panorama-pin__label">{hotspot.label}</span>
                  </button>
                );
              })}
            </div>

            <div className="panorama-viewport__bottom">
              <div>
                <p className="panorama-viewport__venue">{activeScene.venueName}</p>
                <h3 className="panorama-viewport__title">{activeScene.title}</h3>
              </div>
              <span className="panorama-viewport__badge">{activeScene.panoramaStatus}</span>
            </div>
          </div>
        </div>

        {/* Right Architectural Spec & Hotspot Inspector Panel */}
        <aside className="panorama-inspector">
          <div className="panorama-inspector__section">
            <span className="eyebrow">Environment Dossier</span>
            <h4 className="panorama-inspector__heading">{activeScene.title}</h4>
            <p className="panorama-inspector__desc">{activeScene.description}</p>
          </div>

          <hr className="panorama-inspector__rule" />

          <div className="panorama-inspector__section">
            <div className="panorama-inspector__label">
              <Sparkles size={14} strokeWidth={1.6} />
              <span>Interactive Hotspot Architecture ({activeScene.hotspots.length})</span>
            </div>

            <div className="panorama-hotspot-list">
              {activeScene.hotspots.map((hotspot, idx) => {
                const isSelected = selectedHotspot?.id === hotspot.id;
                return (
                  <button
                    key={hotspot.id}
                    type="button"
                    className={`panorama-hotspot-item ${isSelected ? 'is-selected' : ''}`}
                    onClick={() => setSelectedHotspotId(hotspot.id)}
                  >
                    <span className="panorama-hotspot-item__idx">0{idx + 1}</span>
                    <span className="panorama-hotspot-item__body">
                      <small>{hotspot.type}</small>
                      <strong>{hotspot.label}</strong>
                    </span>
                  </button>
                );
              })}
            </div>

            {selectedHotspot && (
              <div className="panorama-hotspot-detail">
                <div className="panorama-hotspot-detail__meta">
                  <span>{selectedHotspot.type}</span>
                  <code>
                    ({selectedHotspot.coordinates.x}, {selectedHotspot.coordinates.y},{' '}
                    {selectedHotspot.coordinates.z})
                  </code>
                </div>
                <p>{selectedHotspot.summary}</p>
              </div>
            )}
          </div>

          {!compact && (
            <>
              <hr className="panorama-inspector__rule" />
              <div className="panorama-inspector__tech">
                <div className="panorama-inspector__label">
                  <Layers size={14} strokeWidth={1.6} />
                  <span>Stage 2 Three.js / R3F Blueprint</span>
                </div>
                <dl className="panorama-spec-list">
                  <div>
                    <dt>Engine</dt>
                    <dd>{PANORAMA_ENGINE_CONFIG.renderer}</dd>
                  </div>
                  <div>
                    <dt>Projection</dt>
                    <dd>{PANORAMA_ENGINE_CONFIG.projection}</dd>
                  </div>
                  <div>
                    <dt>Current Venue Preview</dt>
                    <dd>{activeScene.equirectangularSrc}</dd>
                  </div>
                  <div>
                    <dt>Decorated Asset Target</dt>
                    <dd>{`${activeScene.requiredPanoramaSrc} · ${PANORAMA_ENGINE_CONFIG.targetAssetResolution}`}</dd>
                  </div>
                </dl>
              </div>
            </>
          )}

          <div className="panorama-inspector__actions">
            <Link
              to={`/contact?theme=${encodeURIComponent(activeScene.title)}`}
              className="btn btn--light"
            >
              <span>Commission This Atmosphere</span>
              <ArrowUpRight size={14} strokeWidth={1.6} />
            </Link>
            {compact && (
              <Link to="/experience" className="btn btn--outline-light">
                <Eye size={14} strokeWidth={1.6} />
                <span>Explore Event Experience</span>
              </Link>
            )}
          </div>
        </aside>
      </div>
    </div>
  );
}
