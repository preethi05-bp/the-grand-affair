import { Component, Suspense, useEffect, useMemo, useRef, useState } from 'react';
import { Canvas, useFrame, useThree } from '@react-three/fiber';
import { OrbitControls, useTexture } from '@react-three/drei';
import * as THREE from 'three';
import { Link } from 'react-router-dom';
import {
  ArrowUpRight,
  Compass,
  Maximize2,
  Minimize2,
  Minus,
  Plus,
  RotateCcw,
} from 'lucide-react';
import { DESIGN_CUSTOMIZATION_OPTIONS } from '../data/siteData';
import './Panorama360Viewer.css';

const DEFAULT_FOV = 70;
const MIN_FOV = 32;
const MAX_FOV = 90;
const ORBIT_RADIUS = 0.05;
const MIN_PREVIEW_ZOOM = 1;
const MAX_PREVIEW_ZOOM = 1.6;

const LIGHTING_PREVIEW_FILTERS = {
  candlelit: 'brightness(0.94) sepia(0.18) saturate(1.05)',
  amber: 'brightness(0.92) sepia(0.06) saturate(0.92)',
  daylight: 'brightness(1.15) contrast(1.02) saturate(0.95)',
  twilight: 'brightness(0.84) contrast(1.04) hue-rotate(8deg)',
};

const DECOR_FOCUS_TYPES = {
  mandap: 'Stage',
  'floral-arch': 'Decorations',
  'floral-aisle': 'Entrance',
  seating: 'Seating',
  tablescape: 'Dining',
  chandelier: 'Lighting',
};

const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

function yawPitchToDirection(yawDeg = 180, pitchDeg = 0) {
  const phi = (yawDeg * Math.PI) / 180;
  const theta = clamp(((90 - pitchDeg) * Math.PI) / 180, 0.05, Math.PI - 0.05);
  const sinTheta = Math.sin(theta);

  return new THREE.Vector3(
    Math.cos(phi) * sinTheta,
    Math.cos(theta),
    Math.sin(phi) * sinTheta
  ).normalize();
}

function directionToCardinal(vec) {
  let deg = Math.round((Math.atan2(vec.z, vec.x) * 180) / Math.PI);
  if (deg < 0) deg += 360;
  const dirs = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
  const idx = Math.round(deg / 45) % 8;
  return `${dirs[idx]} · ${String(deg).padStart(3, '0')}°`;
}

export class PanoramaErrorBoundary extends Component {
  constructor(props) {
    super(props);
    this.state = { hasError: false, error: null };
  }

  static getDerivedStateFromError(error) {
    return { hasError: true, error };
  }

  componentDidCatch(error, info) {
    if (this.props.onError) {
      this.props.onError(error, info);
    }
  }

  componentDidUpdate(prevProps) {
    if (this.state.hasError && prevProps.resetKey !== this.props.resetKey) {
      this.setState({ hasError: false, error: null });
    }
  }

  render() {
    if (this.state.hasError) {
      if (typeof this.props.fallback === 'function') {
        return this.props.fallback({
          error: this.state.error,
          resetError: () => this.setState({ hasError: false, error: null }),
        });
      }
      return this.props.fallback || null;
    }

    return this.props.children;
  }
}

function CameraController({ fov, focusDirection, focusNonce, controlsRef, headingRef, isUserDraggingRef }) {
  const camera = useThree((state) => state.camera);
  const flyTargetRef = useRef(null);
  const lastHeadingRef = useRef('');
  const forwardTmp = useMemo(() => new THREE.Vector3(), []);

  useEffect(() => {
    if (camera && 'fov' in camera && camera.fov !== fov) {
      camera.fov = fov;
      camera.updateProjectionMatrix();
    }
  }, [camera, fov]);

  // Snap to initial orientation on mount / scene change, or fly smoothly when focusNonce increments
  useEffect(() => {
    if (!focusDirection) return;
    const targetCamPos = focusDirection.clone().normalize().multiplyScalar(-ORBIT_RADIUS);

    if (focusNonce === 0) {
      camera.position.copy(targetCamPos);
      camera.lookAt(0, 0, 0);
      controlsRef.current?.update?.();
      flyTargetRef.current = null;
    } else {
      flyTargetRef.current = targetCamPos;
    }
  }, [camera, controlsRef, focusDirection, focusNonce]);

  useFrame((_, delta) => {
    if (isUserDraggingRef.current) {
      flyTargetRef.current = null;
    }

    if (flyTargetRef.current) {
      const alpha = Math.min(1, delta * 6);
      camera.position.lerp(flyTargetRef.current, alpha);
      camera.position.setLength(ORBIT_RADIUS);
      controlsRef.current?.update?.();

      if (camera.position.distanceTo(flyTargetRef.current) < 0.0005) {
        camera.position.copy(flyTargetRef.current);
        flyTargetRef.current = null;
      }
    }

    if (headingRef?.current) {
      forwardTmp.set(0, 0, 0).sub(camera.position).normalize();
      const label = directionToCardinal(forwardTmp);
      if (label !== lastHeadingRef.current) {
        lastHeadingRef.current = label;
        headingRef.current.textContent = label;
      }
    }
  });

  return null;
}

function PanoramaSphere({ imageSrc }) {
  const texture = useTexture(imageSrc);

  useEffect(() => {
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.mapping = THREE.UVMapping;
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.ClampToEdgeWrapping;
    texture.minFilter = THREE.LinearMipmapLinearFilter;
    texture.magFilter = THREE.LinearFilter;
    texture.generateMipmaps = true;
    texture.needsUpdate = true;
  }, [texture]);

  return (
    <mesh scale={[-1, 1, 1]}>
      <sphereGeometry args={[500, 96, 64]} />
      <meshBasicMaterial map={texture} side={THREE.DoubleSide} />
    </mesh>
  );
}

function HotspotProjector({ hotspots, hotspotButtonRefs }) {
  const size = useThree((state) => state.size);
  const worldPositions = useMemo(
    () =>
      hotspots.map((hotspot) => {
        const { x, y, z } = hotspot.coordinates || { x: 0, y: 0, z: -1 };
        return new THREE.Vector3(x, y, z).normalize().multiplyScalar(85);
      }),
    [hotspots]
  );
  const projectedPosition = useMemo(() => new THREE.Vector3(), []);

  useFrame(({ camera }) => {
    worldPositions.forEach((position, index) => {
      const button = hotspotButtonRefs.current[index];
      if (!button) return;

      projectedPosition.copy(position).project(camera);
      const isVisible =
        projectedPosition.z >= -1 &&
        projectedPosition.z <= 1 &&
        projectedPosition.x >= -1 &&
        projectedPosition.x <= 1 &&
        projectedPosition.y >= -1 &&
        projectedPosition.y <= 1;
      const visibility = isVisible ? 'visible' : 'hidden';

      if (button.style.visibility !== visibility) {
        button.style.visibility = visibility;
      }

      if (!isVisible) return;

      const x = ((projectedPosition.x + 1) / 2) * size.width;
      const y = ((1 - projectedPosition.y) / 2) * size.height;
      button.style.transform = `translate3d(${x}px, ${y}px, 0) translate(-50%, -50%)`;
      button.style.zIndex = String(Math.round((1 - projectedPosition.z) * 100));
    });
  });

  return null;
}

function PanoramaScene({
  scene,
  hotspotButtonRefs,
  fov,
  focusDirection,
  focusNonce,
  controlsRef,
  headingRef,
  isUserDraggingRef,
}) {
  const hotspots = scene.hotspots || [];

  return (
    <>
      <CameraController
        fov={fov}
        focusDirection={focusDirection}
        focusNonce={focusNonce}
        controlsRef={controlsRef}
        headingRef={headingRef}
        isUserDraggingRef={isUserDraggingRef}
      />
      <PanoramaSphere imageSrc={scene.equirectangularSrc} />
      <HotspotProjector hotspots={hotspots} hotspotButtonRefs={hotspotButtonRefs} />
      <OrbitControls
        ref={controlsRef}
        makeDefault
        target={[0, 0, 0]}
        enablePan={false}
        enableZoom={false}
        enableDamping
        dampingFactor={0.075}
        rotateSpeed={-0.42}
        minAzimuthAngle={-Infinity}
        maxAzimuthAngle={Infinity}
        minPolarAngle={0.001}
        maxPolarAngle={Math.PI - 0.001}
        onStart={() => {
          isUserDraggingRef.current = true;
        }}
        onEnd={() => {
          isUserDraggingRef.current = false;
        }}
      />
    </>
  );
}

function LoadingView({ venueName }) {
  return (
    <div className="panorama360-loading" role="status" aria-live="polite">
      <div className="panorama360-loading__inner">
        <span className="panorama360-loading__spinner" aria-hidden="true" />
        <span className="panorama360-eyebrow">PREPARING 360° VENUE</span>
        <p>{venueName || 'Loading panoramic environment…'}</p>
      </div>
    </div>
  );
}

function EditorialFallbackStage({
  scene,
  lighting,
  hotspots,
  selectedHotspot,
  onSelectHotspot,
  previewZoom,
  panOffset,
  isDragging,
  onPointerDown,
  onPointerMove,
  onPointerUp,
  loadFailed,
  onRetry,
  previewImgFailed,
  onPreviewImgError,
}) {
  const hasPreviewImage = Boolean(scene.previewImage) && !previewImgFailed;
  const effectiveScale = 1.06 * previewZoom;

  return (
    <>
      <div
        className={`panorama360-fallback ${isDragging ? 'is-dragging' : ''}`}
        onPointerDown={onPointerDown}
        onPointerMove={onPointerMove}
        onPointerUp={onPointerUp}
        onPointerCancel={onPointerUp}
        role="region"
        aria-label={`${scene.title} editorial venue preview`}
      >
        <div
          className="panorama360-fallback__canvas"
          style={{
            transform: `translate3d(${panOffset.x}px, ${panOffset.y}px, 0) scale(${effectiveScale})`,
          }}
        >
          {hasPreviewImage ? (
            <img
              src={scene.previewImage}
              alt={`${scene.title} — ${scene.venueName} editorial preview`}
              className="panorama360-fallback__image"
              style={{
                filter: LIGHTING_PREVIEW_FILTERS[lighting] || LIGHTING_PREVIEW_FILTERS.candlelit,
              }}
              draggable={false}
              onError={onPreviewImgError}
            />
          ) : (
            <div
              className="panorama360-fallback__backdrop"
              style={{
                '--scene-primary': scene.ambientPalette?.primary || '#4A1822',
                '--scene-accent': scene.ambientPalette?.accent || '#C6A86E',
              }}
            />
          )}
        </div>

        <div className="panorama360-fallback__scrim" aria-hidden="true" />
      </div>

      {/* Interactive Hotspot Markers as a dedicated top-level stage overlay */}
      <div className="panorama360-fallback__pins">
        {hotspots.map((hotspot, index) => {
          const isSelected = selectedHotspot?.id === hotspot.id;
          const x = hotspot.previewPercent?.x ?? 25 + index * 14;
          const y = hotspot.previewPercent?.y ?? 45;
          return (
            <button
              key={hotspot.id}
              type="button"
              className={`panorama360-pin panorama360-pin--stage ${isSelected ? 'is-selected' : ''}`}
              style={{ left: `${x}%`, top: `${y}%` }}
              onClick={() => onSelectHotspot(hotspot)}
              aria-label={`Explore ${hotspot.label}`}
              title={`${hotspot.type}: ${hotspot.label}`}
            >
              <span className="panorama360-pin__number">{index + 1}</span>
              <span className="panorama360-pin__label">{hotspot.label}</span>
            </button>
          );
        })}
      </div>

      {/* Honest Editorial Fallback Notice */}
      <div className="panorama360-fallback__notice">
        <span className="panorama360-fallback__pill">
          <Compass size={13} strokeWidth={1.6} />
          <span>
            {loadFailed
              ? 'Venue 360° Unavailable · Editorial Venue Preview'
              : 'Venue 360° Capture Pending · Editorial Preview'}
          </span>
        </span>
        {loadFailed && onRetry && (
          <button type="button" className="panorama360-fallback__retry" onClick={onRetry}>
            Retry 360° View
          </button>
        )}
      </div>
    </>
  );
}

export default function Panorama360Viewer({ scene, onClose, compact = false }) {
  const viewerRef = useRef(null);
  const stageRef = useRef(null);
  const controlsRef = useRef(null);
  const headingRef = useRef(null);
  const hotspotButtonRefs = useRef([]);
  const isUserDraggingRef = useRef(false);
  const dragStateRef = useRef({ active: false, startX: 0, startY: 0, originX: 0, originY: 0 });
  const pinchDistanceRef = useRef(null);

  const initialDirection = useMemo(
    () => yawPitchToDirection(scene?.initialYaw ?? 180, scene?.initialPitch ?? 0),
    [scene?.id, scene?.initialYaw, scene?.initialPitch]
  );

  const [selectedHotspot, setSelectedHotspot] = useState(scene?.hotspots?.[0] || null);
  const [fov, setFov] = useState(DEFAULT_FOV);
  const [focusDirection, setFocusDirection] = useState(initialDirection);
  const [focusNonce, setFocusNonce] = useState(0);
  const [previewZoom, setPreviewZoom] = useState(MIN_PREVIEW_ZOOM);
  const [panOffset, setPanOffset] = useState({ x: 0, y: 0 });
  const [isDragging, setIsDragging] = useState(false);
  const [isFullscreen, setIsFullscreen] = useState(false);
  const [previewImgFailed, setPreviewImgFailed] = useState(false);
  const [panoramaLoadFailed, setPanoramaLoadFailed] = useState(false);
  const [fullscreenError, setFullscreenError] = useState('');
  const [retryCount, setRetryCount] = useState(0);
  const [flowerColor, setFlowerColor] = useState(DESIGN_CUSTOMIZATION_OPTIONS.flowerColors[0].value);
  const [lighting, setLighting] = useState(DESIGN_CUSTOMIZATION_OPTIONS.lighting[0].value);
  const [decor, setDecor] = useState(DESIGN_CUSTOMIZATION_OPTIONS.decor[0].value);

  // Reset all viewer state cleanly whenever the active theme changes
  useEffect(() => {
    setSelectedHotspot(scene?.hotspots?.[0] || null);
    setFov(DEFAULT_FOV);
    setFocusDirection(initialDirection);
    setFocusNonce(0);
    setPreviewZoom(MIN_PREVIEW_ZOOM);
    setPanOffset({ x: 0, y: 0 });
    setIsDragging(false);
    setPreviewImgFailed(false);
    setPanoramaLoadFailed(false);
    setFullscreenError('');
    setRetryCount(0);
    setDecor(DESIGN_CUSTOMIZATION_OPTIONS.decor[0].value);
    isUserDraggingRef.current = false;
    dragStateRef.current.active = false;
    pinchDistanceRef.current = null;
  }, [scene?.id, initialDirection]);

  // Keep fullscreen state synchronized with native browser fullscreen changes (e.g., Esc key)
  useEffect(() => {
    const handleFullscreenChange = () => {
      setIsFullscreen(document.fullscreenElement === viewerRef.current);
      setFullscreenError('');
    };
    document.addEventListener('fullscreenchange', handleFullscreenChange);
    return () => document.removeEventListener('fullscreenchange', handleFullscreenChange);
  }, []);

  const hotspots = scene?.hotspots || [];
  const panoramaSrc =
    typeof scene?.equirectangularSrc === 'string' && scene.equirectangularSrc.trim().length > 0
      ? scene.equirectangularSrc.trim()
      : null;
  const hasPanoramaAsset = Boolean(panoramaSrc);
  const isPanoramaAvailable = hasPanoramaAsset && !panoramaLoadFailed;

  const retryPanorama = (resetError) => {
    if (panoramaSrc) {
      useTexture.clear(panoramaSrc);
    }
    setPanoramaLoadFailed(false);
    setRetryCount((count) => count + 1);
    resetError?.();
  };

  // Smooth mouse-wheel zoom inside the 360° stage (adjusts camera FOV without leaving sphere center)
  useEffect(() => {
    const stageEl = stageRef.current;
    if (!stageEl || !isPanoramaAvailable) return;

    const handleWheel = (event) => {
      event.preventDefault();
      const delta = event.deltaY > 0 ? 4 : -4;
      setFov((current) => clamp(current + delta, MIN_FOV, MAX_FOV));
    };

    stageEl.addEventListener('wheel', handleWheel, { passive: false });
    return () => stageEl.removeEventListener('wheel', handleWheel);
  }, [isPanoramaAvailable]);

  if (!scene) {
    return <div className="panorama360-error">Choose a theme to explore its venue.</div>;
  }

  const fallbackScene =
    scene.experiencePreviewImage !== undefined
      ? { ...scene, previewImage: scene.experiencePreviewImage }
      : scene;

  const getMaxPan = (zoomValue) => {
    const stageWidth = viewerRef.current?.clientWidth || 960;
    const stageHeight = viewerRef.current?.clientHeight || 540;
    const extraScale = 1.06 * zoomValue - 1;
    return {
      x: Math.max(24, Math.round((stageWidth * extraScale) / 2)),
      y: Math.max(18, Math.round((stageHeight * extraScale) / 2)),
    };
  };

  const handleSelectHotspotAndFocus = (hotspot, flyTo = true) => {
    setSelectedHotspot(hotspot);
    if (flyTo && isPanoramaAvailable && hotspot?.coordinates) {
      const { x, y, z } = hotspot.coordinates;
      isUserDraggingRef.current = false;
      setFocusDirection(new THREE.Vector3(x, y, z).normalize());
      setFocusNonce((n) => n + 1);
    }
  };

  const handleDecorFocusChange = (event) => {
    const value = event.target.value;
    setDecor(value);
    const hotspotType = DECOR_FOCUS_TYPES[value];
    const focusHotspot = hotspots.find((hotspot) => hotspot.type === hotspotType);
    if (focusHotspot) {
      handleSelectHotspotAndFocus(focusHotspot);
    }
  };

  const handleZoomIn = () => {
    if (isPanoramaAvailable) {
      setFov((current) => clamp(current - 7, MIN_FOV, MAX_FOV));
    } else {
      setPreviewZoom((current) =>
        clamp(Number((current + 0.15).toFixed(2)), MIN_PREVIEW_ZOOM, MAX_PREVIEW_ZOOM)
      );
    }
  };

  const handleZoomOut = () => {
    if (isPanoramaAvailable) {
      setFov((current) => clamp(current + 7, MIN_FOV, MAX_FOV));
    } else {
      setPreviewZoom((current) => {
        const nextZoom = clamp(
          Number((current - 0.15).toFixed(2)),
          MIN_PREVIEW_ZOOM,
          MAX_PREVIEW_ZOOM
        );
        const bounds = getMaxPan(nextZoom);
        setPanOffset((prev) => ({
          x: clamp(prev.x, -bounds.x, bounds.x),
          y: clamp(prev.y, -bounds.y, bounds.y),
        }));
        return nextZoom;
      });
    }
  };

  const resetView = () => {
    setFov(DEFAULT_FOV);
    setPreviewZoom(MIN_PREVIEW_ZOOM);
    setPanOffset({ x: 0, y: 0 });
    setSelectedHotspot(hotspots[0] || null);
    isUserDraggingRef.current = false;
    setFocusDirection(initialDirection);
    setFocusNonce((n) => n + 1);
  };

  const toggleFullscreen = async () => {
    const container = viewerRef.current;
    if (!container) return;

    try {
      if (!document.fullscreenElement) {
        if (!container.requestFullscreen) {
          setFullscreenError('Fullscreen is unavailable in this browser.');
          return;
        }
        await container.requestFullscreen();
      } else {
        if (!document.exitFullscreen) {
          setFullscreenError('Fullscreen is unavailable in this browser.');
          return;
        }
        await document.exitFullscreen();
      }
      setFullscreenError('');
    } catch (error) {
      console.error('Unable to toggle panorama fullscreen.', error);
      setFullscreenError('Fullscreen is unavailable in this browser or context.');
    }
  };

  // Two-finger mobile pinch-to-zoom support in 360° mode
  const handleTouchStart = (event) => {
    if (event.touches.length === 2 && isPanoramaAvailable) {
      const dx = event.touches[0].clientX - event.touches[1].clientX;
      const dy = event.touches[0].clientY - event.touches[1].clientY;
      pinchDistanceRef.current = Math.hypot(dx, dy);
    }
  };

  const handleTouchMove = (event) => {
    if (event.touches.length === 2 && pinchDistanceRef.current && isPanoramaAvailable) {
      const dx = event.touches[0].clientX - event.touches[1].clientX;
      const dy = event.touches[0].clientY - event.touches[1].clientY;
      const nextDist = Math.hypot(dx, dy);
      const diff = pinchDistanceRef.current - nextDist;
      pinchDistanceRef.current = nextDist;
      setFov((current) => clamp(current + diff * 0.12, MIN_FOV, MAX_FOV));
    }
  };

  const handleTouchEnd = () => {
    pinchDistanceRef.current = null;
  };

  // Pointer drag handlers for fallback editorial stage
  const handlePointerDown = (event) => {
    if (event.button !== 0) return;
    event.currentTarget.setPointerCapture?.(event.pointerId);
    dragStateRef.current = {
      active: true,
      startX: event.clientX,
      startY: event.clientY,
      originX: panOffset.x,
      originY: panOffset.y,
    };
    setIsDragging(true);
  };

  const handlePointerMove = (event) => {
    if (!dragStateRef.current.active) return;
    const dx = event.clientX - dragStateRef.current.startX;
    const dy = event.clientY - dragStateRef.current.startY;
    const bounds = getMaxPan(previewZoom);
    setPanOffset({
      x: clamp(dragStateRef.current.originX + dx, -bounds.x, bounds.x),
      y: clamp(dragStateRef.current.originY + dy, -bounds.y, bounds.y),
    });
  };

  const handlePointerUp = (event) => {
    if (!dragStateRef.current.active) return;
    dragStateRef.current.active = false;
    setIsDragging(false);
    if (event.currentTarget.hasPointerCapture?.(event.pointerId)) {
      event.currentTarget.releasePointerCapture?.(event.pointerId);
    }
  };

  const isZoomedOutMax = isPanoramaAvailable ? fov >= MAX_FOV : previewZoom <= MIN_PREVIEW_ZOOM;
  const isZoomedInMax = isPanoramaAvailable ? fov <= MIN_FOV : previewZoom >= MAX_PREVIEW_ZOOM;
  const enquiryParams = new URLSearchParams({
    theme: scene.title,
    flowers: flowerColor,
    lighting,
    decor,
  });
  const zoomPercent = isPanoramaAvailable
    ? Math.round(((MAX_FOV - fov) / (MAX_FOV - MIN_FOV)) * 100 + 100)
    : Math.round(previewZoom * 100);

  return (
    <section
      ref={viewerRef}
      className={`panorama360-viewer ${compact ? 'panorama360-viewer--compact' : ''} ${
        isFullscreen ? 'is-fullscreen' : ''
      }`}
      aria-label={`${scene.title} ${
        isPanoramaAvailable ? '360 degree venue preview' : 'editorial venue preview'
      }`}
    >
      <div
        ref={stageRef}
        className="panorama360-stage"
        style={{
          '--lighting-preview-filter':
            LIGHTING_PREVIEW_FILTERS[lighting] || LIGHTING_PREVIEW_FILTERS.candlelit,
        }}
        onTouchStart={handleTouchStart}
        onTouchMove={handleTouchMove}
        onTouchEnd={handleTouchEnd}
      >
        {isPanoramaAvailable ? (
          <>
              <PanoramaErrorBoundary
                resetKey={`${scene.id}:${panoramaSrc}:${retryCount}`}
                onError={(error) => {
                  console.error('Unable to render the panorama viewer.', error);
                  setPanoramaLoadFailed(true);
                }}
                fallback={({ resetError }) => (
                  <EditorialFallbackStage
                    scene={fallbackScene}
                    lighting={lighting}
                    hotspots={hotspots}
                    selectedHotspot={selectedHotspot}
                    onSelectHotspot={(h) => handleSelectHotspotAndFocus(h, false)}
                    previewZoom={previewZoom}
                    panOffset={panOffset}
                    isDragging={isDragging}
                    onPointerDown={handlePointerDown}
                    onPointerMove={handlePointerMove}
                    onPointerUp={handlePointerUp}
                    loadFailed
                    onRetry={() => retryPanorama(resetError)}
                    previewImgFailed={previewImgFailed}
                    onPreviewImgError={() => setPreviewImgFailed(true)}
                  />
                )}
              >
                <Suspense fallback={<LoadingView venueName={scene.venueName} />}>
                  <Canvas
                    key={`${scene.id}-${retryCount}`}
                    camera={{ position: [0, 0, ORBIT_RADIUS], fov }}
                    dpr={[1, 1.75]}
                    gl={{ antialias: true, powerPreference: 'high-performance' }}
                  >
                    <color attach="background" args={['#171311']} />
                    <PanoramaErrorBoundary
                      fallback={null}
                      onError={(error) => {
                        console.error('Unable to load or render the panorama scene.', error);
                        setPanoramaLoadFailed(true);
                      }}
                    >
                      <PanoramaScene
                        scene={scene}
                        hotspotButtonRefs={hotspotButtonRefs}
                        fov={fov}
                        focusDirection={focusDirection}
                        focusNonce={focusNonce}
                        controlsRef={controlsRef}
                        headingRef={headingRef}
                        isUserDraggingRef={isUserDraggingRef}
                      />
                    </PanoramaErrorBoundary>
                  </Canvas>
                </Suspense>
              </PanoramaErrorBoundary>
              <div
                className="panorama360-hotspot-overlay"
                role="group"
                aria-label={`${scene.title} panorama hotspots`}
              >
                {hotspots.map((hotspot, index) => (
                  <button
                    key={hotspot.id}
                    ref={(element) => {
                      hotspotButtonRefs.current[index] = element;
                    }}
                    type="button"
                    className={`panorama360-pin panorama360-pin--stage ${
                      selectedHotspot?.id === hotspot.id ? 'is-selected' : ''
                    }`}
                    onClick={(event) => {
                      event.stopPropagation();
                      handleSelectHotspotAndFocus(hotspot, true);
                    }}
                    onPointerDown={(event) => event.stopPropagation()}
                    onTouchStart={(event) => event.stopPropagation()}
                    onTouchMove={(event) => event.stopPropagation()}
                    onTouchEnd={(event) => event.stopPropagation()}
                    aria-label={`Explore ${hotspot.label}`}
                    title={`${hotspot.type}: ${hotspot.label}`}
                  >
                    <span className="panorama360-pin__number">{index + 1}</span>
                    <span className="panorama360-pin__label">{hotspot.label}</span>
                  </button>
                ))}
              </div>
          </>
        ) : (
          <EditorialFallbackStage
            scene={fallbackScene}
            lighting={lighting}
            hotspots={hotspots}
            selectedHotspot={selectedHotspot}
            onSelectHotspot={(h) => handleSelectHotspotAndFocus(h, false)}
            previewZoom={previewZoom}
            panOffset={panOffset}
            isDragging={isDragging}
            onPointerDown={handlePointerDown}
            onPointerMove={handlePointerMove}
            onPointerUp={handlePointerUp}
            loadFailed={panoramaLoadFailed}
            onRetry={panoramaLoadFailed ? () => retryPanorama() : undefined}
            previewImgFailed={previewImgFailed}
            onPreviewImgError={() => setPreviewImgFailed(true)}
          />
        )}

        <div className="panorama360-topbar">
          <div>
            <span className="panorama360-eyebrow">
              {isPanoramaAvailable
                ? 'THE GRAND AFFAIR · VENUE 360° PREVIEW'
                : 'THE GRAND AFFAIR · VENUE PREVIEW'}
            </span>
            <h3>{scene.venueName || scene.title}</h3>
          </div>

          <div className="panorama360-topbar__right">
            {isPanoramaAvailable && (
              <div className="panorama360-compass" aria-label="Compass heading">
                <Compass size={13} strokeWidth={1.6} />
                <span ref={headingRef} />
              </div>
            )}
            {onClose && (
              <button type="button" className="panorama360-close" onClick={onClose}>
                Close preview
              </button>
            )}
          </div>
        </div>

        <div className="panorama360-controls" aria-label="Panorama controls">
          <span className="panorama360-zoom-readout" aria-hidden="true">
            {zoomPercent}%
          </span>
          <button
            type="button"
            onClick={handleZoomOut}
            disabled={isZoomedOutMax}
            aria-label="Zoom out"
            title="Zoom out"
          >
            <Minus size={16} />
          </button>
          <button
            type="button"
            onClick={handleZoomIn}
            disabled={isZoomedInMax}
            aria-label="Zoom in"
            title="Zoom in"
          >
            <Plus size={16} />
          </button>
          <button
            type="button"
            onClick={resetView}
            aria-label="Reset view"
            title="Reset view"
          >
            <RotateCcw size={16} />
          </button>
          <button
            type="button"
            onClick={toggleFullscreen}
            aria-label={isFullscreen ? 'Exit fullscreen' : 'Toggle fullscreen'}
            title={isFullscreen ? 'Exit fullscreen' : 'Fullscreen'}
          >
            {isFullscreen ? <Minimize2 size={16} /> : <Maximize2 size={16} />}
          </button>
        </div>

        {fullscreenError && (
          <div className="panorama360-control-error" role="status">
            {fullscreenError}
          </div>
        )}

        <div className="panorama360-hint">
          {isPanoramaAvailable
            ? 'Drag to look 360° around · Scroll or pinch to zoom · Select a marker to explore'
            : 'Drag to pan preview · Select a marker to explore'}
        </div>
      </div>

      <aside className="panorama360-inspector">
        <div className="panorama360-inspector__top">
          <div className="panorama360-inspector__detail">
            {selectedHotspot ? (
              <>
                <span className="panorama360-inspector__eyebrow">
                  {selectedHotspot.type || 'VENUE DETAIL'}
                </span>
                <h4>{selectedHotspot.label}</h4>
                <p>{selectedHotspot.summary}</p>
              </>
            ) : (
              <>
                <span className="panorama360-inspector__eyebrow">EXPLORE THE VENUE</span>
                <h4>Discover every detail</h4>
                <p>Choose a marker inside the venue to turn toward its architectural feature.</p>
              </>
            )}
          </div>

          {hotspots.length > 0 && (
            <div className="panorama360-inspector__markers" aria-label="Venue detail markers">
              {hotspots.map((hotspot, index) => {
                const isSelected = selectedHotspot?.id === hotspot.id;
                return (
                  <button
                    key={hotspot.id}
                    type="button"
                    className={`panorama360-marker-chip ${isSelected ? 'is-selected' : ''}`}
                    onClick={() => handleSelectHotspotAndFocus(hotspot, true)}
                  >
                    <span className="panorama360-marker-chip__num">
                      {String(index + 1).padStart(2, '0')}
                    </span>
                    <span className="panorama360-marker-chip__text">
                      <small>{hotspot.type}</small>
                      <strong>{hotspot.label}</strong>
                    </span>
                  </button>
                );
              })}
            </div>
          )}
        </div>
        <div className="panorama360-design">
          <div className="panorama360-design__heading">
            <span className="panorama360-inspector__eyebrow">PERSONALISE THE DESIGN BRIEF</span>
            <p>
              Lighting applies a subtle overall image grade and decor focus turns to its matching
              venue marker. Flower choices are saved to your brief; current venue captures have no
              editable floral layer.
            </p>
          </div>
          <div className="panorama360-design__fields">
            <label>
              Flower palette
              <select value={flowerColor} onChange={(event) => setFlowerColor(event.target.value)}>
                {DESIGN_CUSTOMIZATION_OPTIONS.flowerColors.map((option) => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
            </label>
            <label>
              Lighting mood
              <select value={lighting} onChange={(event) => setLighting(event.target.value)}>
                {DESIGN_CUSTOMIZATION_OPTIONS.lighting.map((option) => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
            </label>
            <label>
              Decor focus
              <select value={decor} onChange={handleDecorFocusChange}>
                {DESIGN_CUSTOMIZATION_OPTIONS.decor.map((option) => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
            </label>
          </div>
          <Link to={`/contact?${enquiryParams.toString()}`} className="panorama360-design__link">
            <span>Share this design brief</span>
            <ArrowUpRight size={14} strokeWidth={1.6} />
          </Link>
        </div>
      </aside>
    </section>
  );
}
