/**
 * THE GRAND AFFAIR — Vanilla ES Module 360° Equirectangular Panorama Engine.
 *
 * Uses local Three.js core module (no CDN dependency, no build step required)
 * rendering SphereGeometry(500, 96, 64) with scale(-1, 1, 1), projected interactive
 * spatial hotspots, damped drag orbit, smooth flyTo focusing, wheel/pinch zoom,
 * live compass heading, lighting/flower/decor controls, and an editorial fallback.
 */

const DEFAULT_FOV = 70;
const MIN_FOV = 32;
const MAX_FOV = 90;
const MIN_PREVIEW_ZOOM = 1;
const MAX_PREVIEW_ZOOM = 1.6;

const LIGHTING_FILTERS = {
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

function clamp(value, min, max) {
  return Math.min(max, Math.max(min, value));
}

function directionToCardinal(vec) {
  let deg = Math.round((Math.atan2(vec.z, vec.x) * 180) / Math.PI);
  if (deg < 0) deg += 360;
  const dirs = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
  const idx = Math.round(deg / 45) % 8;
  return `${dirs[idx]} · ${String(deg).padStart(3, '0')}°`;
}

function normalizeAngleDiff(target, current) {
  let diff = target - current;
  while (diff > Math.PI) diff -= Math.PI * 2;
  while (diff < -Math.PI) diff += Math.PI * 2;
  return diff;
}

class TgaPanoramaInstance {
  constructor(wrapper, cfg, THREE) {
    this.wrapper = wrapper;
    this.cfg = cfg;
    this.THREE = THREE;
    this.scenes = Array.isArray(cfg.scenes) ? cfg.scenes : [];
    if (!this.scenes.length) return;

    const initialSlug = wrapper.getAttribute('data-initial-theme') || this.scenes[0].slug;
    this.activeScene =
      this.scenes.find((s) => s.slug === initialSlug) || this.scenes[0];

    this.viewer = wrapper.querySelector('[data-tga-viewer]');
    this.stage = wrapper.querySelector('[data-tga-stage]');
    this.webglHost = wrapper.querySelector('[data-tga-webgl-host]');
    this.overlay = wrapper.querySelector('[data-tga-hotspot-overlay]');
    this.loadingEl = wrapper.querySelector('[data-tga-loading]');
    this.loadingVenueEl = wrapper.querySelector('[data-tga-loading-venue]');
    this.fallbackEl = wrapper.querySelector('[data-tga-fallback]');
    this.fallbackCanvasEl = wrapper.querySelector('[data-tga-fallback-canvas]');
    this.fallbackImgEl = wrapper.querySelector('[data-tga-fallback-img]');
    this.fallbackBackdropEl = wrapper.querySelector('[data-tga-fallback-backdrop]');
    this.fallbackPinsEl = wrapper.querySelector('[data-tga-fallback-pins]');
    this.venueTitleEl = wrapper.querySelector('[data-tga-venue-title]');
    this.headingEl = wrapper.querySelector('[data-tga-heading]');
    this.zoomReadoutEl = wrapper.querySelector('[data-tga-zoom-readout]');
    this.zoomOutBtn = wrapper.querySelector('[data-tga-zoom-out]');
    this.zoomInBtn = wrapper.querySelector('[data-tga-zoom-in]');
    this.resetBtn = wrapper.querySelector('[data-tga-reset]');
    this.fullscreenBtn = wrapper.querySelector('[data-tga-fullscreen]');
    this.hintEl = wrapper.querySelector('[data-tga-hint]');
    this.hsTypeEl = wrapper.querySelector('[data-tga-hs-type]');
    this.hsLabelEl = wrapper.querySelector('[data-tga-hs-label]');
    this.hsSummaryEl = wrapper.querySelector('[data-tga-hs-summary]');
    this.markerChipsEl = wrapper.querySelector('[data-tga-marker-chips]');
    this.sceneNoteEl = wrapper.querySelector('[data-tga-scene-note]');
    this.flowerSelect = wrapper.querySelector('[data-tga-flower-select]');
    this.lightingSelect = wrapper.querySelector('[data-tga-lighting-select]');
    this.decorSelect = wrapper.querySelector('[data-tga-decor-select]');
    this.shareLinkEl = wrapper.querySelector('[data-tga-share-brief]');
    this.themeTabs = wrapper.querySelectorAll('[data-tga-theme-select]');

    this.fov = DEFAULT_FOV;
    this.previewZoom = MIN_PREVIEW_ZOOM;
    this.panOffset = { x: 0, y: 0 };
    this.isPanoramaAvailable = Boolean(THREE && this.activeScene.panorama_src);
    this.selectedHotspot = null;
    this.hotspotPins = [];
    this.hotspotWorldPositions = [];
    this.currentYaw = Math.PI;
    this.currentPitch = 0;
    this.targetYaw = Math.PI;
    this.targetPitch = 0;
    this.isDragging = false;
    this.dragOrigin = { x: 0, y: 0, yaw: 0, pitch: 0, panX: 0, panY: 0 };
    this.pinchDistance = null;
    this.rafId = 0;

    if (THREE && this.webglHost) {
      this.initWebGL();
    }

    this.bindEvents();
    this.loadScene(this.activeScene, false);
    this.startLoop();
  }

  initWebGL() {
    const { THREE, webglHost } = this;
    try {
      const width = webglHost.clientWidth || 960;
      const height = webglHost.clientHeight || 540;

      this.renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
      this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
      this.renderer.setSize(width, height, false);
      webglHost.innerHTML = '';
      webglHost.appendChild(this.renderer.domElement);

      this.scene = new THREE.Scene();
      this.scene.background = new THREE.Color('#171311');

      this.camera = new THREE.PerspectiveCamera(DEFAULT_FOV, width / height, 0.1, 1200);
      this.camera.position.set(0, 0, 0);

      this.sphereGeo = new THREE.SphereGeometry(500, 96, 64);
      this.sphereMat = new THREE.MeshBasicMaterial({ side: THREE.DoubleSide, color: '#ffffff' });
      this.sphereMesh = new THREE.Mesh(this.sphereGeo, this.sphereMat);
      this.sphereMesh.scale.set(-1, 1, 1);
      this.scene.add(this.sphereMesh);

      this.textureLoader = new THREE.TextureLoader();
      this.lookTarget = new THREE.Vector3();
      this.projVec = new THREE.Vector3();

      if (typeof ResizeObserver !== 'undefined') {
        this.resizeObserver = new ResizeObserver(() => this.handleResize());
        this.resizeObserver.observe(this.stage);
      } else {
        window.addEventListener('resize', () => this.handleResize());
      }
    } catch (err) {
      this.renderer = null;
      this.isPanoramaAvailable = false;
    }
  }

  handleResize() {
    if (!this.renderer || !this.camera || !this.stage) return;
    const width = this.stage.clientWidth || 960;
    const height = this.stage.clientHeight || 540;
    this.camera.aspect = width / height;
    this.camera.updateProjectionMatrix();
    this.renderer.setSize(width, height, false);
  }

  bindEvents() {
    // Theme picker buttons
    this.themeTabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const slug = btn.getAttribute('data-tga-theme-select');
        const next = this.scenes.find((s) => s.slug === slug);
        if (!next || next.slug === this.activeScene.slug) return;
        this.loadScene(next, true);
      });
    });

    // Zoom / Reset / Fullscreen buttons
    this.zoomOutBtn?.addEventListener('click', () => this.adjustZoom(7, -0.15));
    this.zoomInBtn?.addEventListener('click', () => this.adjustZoom(-7, 0.15));
    this.resetBtn?.addEventListener('click', () => this.resetView());
    this.fullscreenBtn?.addEventListener('click', () => this.toggleFullscreen());

    // Design customization controls
    this.flowerSelect?.addEventListener('change', () => this.updateShareLink());
    this.lightingSelect?.addEventListener('change', () => {
      const val = this.lightingSelect.value;
      if (this.stage) {
        this.stage.style.setProperty('--lighting-preview-filter', LIGHTING_FILTERS[val] || LIGHTING_FILTERS.candlelit);
      }
      this.updateShareLink();
    });
    this.decorSelect?.addEventListener('change', () => {
      const val = this.decorSelect.value;
      const targetType = DECOR_FOCUS_TYPES[val];
      const hotspots = this.activeScene.hotspots || [];
      const found = hotspots.find((h) => h.type === targetType);
      if (found) {
        this.selectHotspot(found, true);
      }
      this.updateShareLink();
    });

    // Mouse / Touch drag orbit on WebGL canvas & Fallback surface
    const onPointerDown = (event) => {
      if (event.button !== undefined && event.button !== 0) return;
      if (event.target.closest('button, select, a')) return;
      this.isDragging = true;
      this.dragOrigin = {
        x: event.clientX,
        y: event.clientY,
        yaw: this.targetYaw,
        pitch: this.targetPitch,
        panX: this.panOffset.x,
        panY: this.panOffset.y,
      };
      this.webglHost?.classList.add('is-dragging');
      event.currentTarget.setPointerCapture?.(event.pointerId);
    };

    const onPointerMove = (event) => {
      if (!this.isDragging) return;
      const dx = event.clientX - this.dragOrigin.x;
      const dy = event.clientY - this.dragOrigin.y;
      if (this.isPanoramaAvailable && this.renderer) {
        const w = this.stage.clientWidth || 960;
        const speed = (this.fov / DEFAULT_FOV) * (2.2 / w);
        this.targetYaw = this.dragOrigin.yaw - dx * speed;
        this.targetPitch = clamp(this.dragOrigin.pitch + dy * speed, -1.45, 1.45);
      } else {
        const maxX = Math.max(24, ((this.stage.clientWidth || 960) * (1.06 * this.previewZoom - 1)) / 2);
        const maxY = Math.max(18, ((this.stage.clientHeight || 540) * (1.06 * this.previewZoom - 1)) / 2);
        this.panOffset = {
          x: clamp(this.dragOrigin.panX + dx, -maxX, maxX),
          y: clamp(this.dragOrigin.panY + dy, -maxY, maxY),
        };
        this.applyFallbackTransform();
      }
    };

    const onPointerUp = (event) => {
      if (!this.isDragging) return;
      this.isDragging = false;
      this.webglHost?.classList.remove('is-dragging');
      if (event.currentTarget.hasPointerCapture?.(event.pointerId)) {
        event.currentTarget.releasePointerCapture?.(event.pointerId);
      }
    };

    this.stage?.addEventListener('pointerdown', onPointerDown);
    this.stage?.addEventListener('pointermove', onPointerMove);
    this.stage?.addEventListener('pointerup', onPointerUp);
    this.stage?.addEventListener('pointercancel', onPointerUp);

    // Wheel zoom
    this.stage?.addEventListener(
      'wheel',
      (event) => {
        if (!this.isPanoramaAvailable || !this.renderer) return;
        event.preventDefault();
        const delta = event.deltaY > 0 ? 4 : -4;
        this.fov = clamp(this.fov + delta, MIN_FOV, MAX_FOV);
        if (this.camera) {
          this.camera.fov = this.fov;
          this.camera.updateProjectionMatrix();
        }
        this.syncZoomUi();
      },
      { passive: false }
    );

    // Two-finger pinch zoom
    this.stage?.addEventListener('touchstart', (e) => {
      if (e.touches.length === 2 && this.isPanoramaAvailable) {
        const dx = e.touches[0].clientX - e.touches[1].clientX;
        const dy = e.touches[0].clientY - e.touches[1].clientY;
        this.pinchDistance = Math.hypot(dx, dy);
      }
    });
    this.stage?.addEventListener('touchmove', (e) => {
      if (e.touches.length === 2 && this.pinchDistance && this.isPanoramaAvailable) {
        const dx = e.touches[0].clientX - e.touches[1].clientX;
        const dy = e.touches[0].clientY - e.touches[1].clientY;
        const nextDist = Math.hypot(dx, dy);
        const diff = this.pinchDistance - nextDist;
        this.pinchDistance = nextDist;
        this.fov = clamp(this.fov + diff * 0.12, MIN_FOV, MAX_FOV);
        if (this.camera) {
          this.camera.fov = this.fov;
          this.camera.updateProjectionMatrix();
        }
        this.syncZoomUi();
      }
    });
    this.stage?.addEventListener('touchend', () => {
      this.pinchDistance = null;
    });

    document.addEventListener('fullscreenchange', () => {
      const active = document.fullscreenElement === this.viewer;
      this.viewer?.classList.toggle('is-fullscreen', active);
      this.handleResize();
    });
  }

  loadScene(scene, updateUrl) {
    this.activeScene = scene;
    this.themeTabs.forEach((btn) => {
      const isMatch = btn.getAttribute('data-tga-theme-select') === scene.slug;
      btn.classList.toggle('is-active', isMatch);
      btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
    });

    if (updateUrl && window.location.search.includes('theme=')) {
      const nextUrl = new URL(window.location.href);
      nextUrl.searchParams.set('theme', scene.slug);
      window.history.replaceState({}, '', nextUrl.toString());
    }

    if (this.venueTitleEl) this.venueTitleEl.textContent = scene.venue_name || scene.title;
    if (this.sceneNoteEl) this.sceneNoteEl.textContent = scene.experience_desc || scene.description || '';
    if (this.loadingVenueEl) this.loadingVenueEl.textContent = scene.venue_name || scene.title;

    this.fov = DEFAULT_FOV;
    this.previewZoom = MIN_PREVIEW_ZOOM;
    this.panOffset = { x: 0, y: 0 };

    const yawRad = ((scene.initial_yaw ?? 180) * Math.PI) / 180;
    const pitchRad = ((scene.initial_pitch ?? 2) * Math.PI) / 180;
    this.currentYaw = yawRad;
    this.targetYaw = yawRad;
    this.currentPitch = pitchRad;
    this.targetPitch = pitchRad;

    if (this.camera) {
      this.camera.fov = this.fov;
      this.camera.updateProjectionMatrix();
    }

    this.renderMarkers();
    const firstHotspot = (scene.hotspots && scene.hotspots[0]) || null;
    this.selectHotspot(firstHotspot, false);
    this.updateShareLink();

    if (this.renderer && this.textureLoader && scene.panorama_src) {
      this.showLoading(true);
      this.showFallback(false);

      this.textureLoader.load(
        scene.panorama_src,
        (texture) => {
          if (this.activeScene.slug !== scene.slug) return;
          texture.colorSpace = this.THREE.SRGBColorSpace;
          texture.mapping = this.THREE.UVMapping;
          texture.wrapS = this.THREE.RepeatWrapping;
          texture.wrapT = this.THREE.ClampToEdgeWrapping;
          texture.needsUpdate = true;

          if (this.sphereMat.map) {
            this.sphereMat.map.dispose();
          }
          this.sphereMat.map = texture;
          this.sphereMat.needsUpdate = true;
          this.isPanoramaAvailable = true;
          this.showLoading(false);
          if (this.hintEl) {
            this.hintEl.textContent =
              'Drag to look 360° around · Scroll or pinch to zoom · Select a marker to explore';
          }
          this.syncZoomUi();
        },
        undefined,
        () => {
          if (this.activeScene.slug !== scene.slug) return;
          this.activateEditorialFallback(scene);
        }
      );
    } else {
      this.activateEditorialFallback(scene);
    }
  }

  activateEditorialFallback(scene) {
    this.isPanoramaAvailable = false;
    this.showLoading(false);
    this.showFallback(true);

    const hasPreview = Boolean(scene.preview_image) && !scene.use_placeholder;
    if (this.fallbackImgEl && this.fallbackBackdropEl) {
      if (hasPreview) {
        this.fallbackImgEl.src = scene.preview_image;
        this.fallbackImgEl.alt = `${scene.title} preview`;
        this.fallbackImgEl.style.display = 'block';
        this.fallbackBackdropEl.style.display = 'none';
      } else {
        const pal = scene.palette || ['#FAF7F2', '#4A1822', '#A68446'];
        this.fallbackBackdropEl.style.setProperty('--scene-primary', pal[1] || '#4A1822');
        this.fallbackBackdropEl.style.setProperty('--scene-accent', pal[2] || '#C6A86E');
        this.fallbackImgEl.style.display = 'none';
        this.fallbackBackdropEl.style.display = 'block';
      }
    }

    if (this.hintEl) {
      this.hintEl.textContent = 'Drag to pan preview · Select a marker to explore';
    }
    this.applyFallbackTransform();
    this.syncZoomUi();
  }

  showLoading(visible) {
    if (!this.loadingEl) return;
    this.loadingEl.classList.toggle('is-hidden', !visible);
  }

  showFallback(visible) {
    if (!this.fallbackEl) return;
    this.fallbackEl.style.display = visible ? 'block' : 'none';
    if (this.overlay) {
      this.overlay.style.display = visible ? 'none' : 'block';
    }
  }

  renderMarkers() {
    const hotspots = this.activeScene.hotspots || [];
    this.hotspotPins = [];
    this.hotspotWorldPositions = [];

    if (this.overlay) this.overlay.innerHTML = '';
    if (this.fallbackPinsEl) this.fallbackPinsEl.innerHTML = '';
    if (this.markerChipsEl) this.markerChipsEl.innerHTML = '';

    hotspots.forEach((hs, idx) => {
      // 3D Stage overlay pin
      if (this.overlay) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'panorama360-pin panorama360-pin--stage';
        btn.setAttribute('aria-label', `Explore ${hs.label}`);
        btn.title = `${hs.type}: ${hs.label}`;

        const numSpan = document.createElement('span');
        numSpan.className = 'panorama360-pin__number';
        numSpan.textContent = String(idx + 1);
        const labelSpan = document.createElement('span');
        labelSpan.className = 'panorama360-pin__label';
        labelSpan.textContent = hs.label;
        btn.appendChild(numSpan);
        btn.appendChild(labelSpan);

        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          this.selectHotspot(hs, true);
        });
        this.overlay.appendChild(btn);
        this.hotspotPins.push({ id: hs.id, stageBtn: btn });
      }

      if (this.THREE) {
        const c = hs.coordinates || { x: 0, y: 0, z: -1 };
        this.hotspotWorldPositions.push(new this.THREE.Vector3(c.x, c.y, c.z).normalize().multiplyScalar(85));
      }

      // Fallback percentage pin
      if (this.fallbackPinsEl) {
        const pct = hs.previewPercent || { x: 25 + idx * 14, y: 45 };
        const fBtn = document.createElement('button');
        fBtn.type = 'button';
        fBtn.className = 'panorama360-pin panorama360-pin--stage';
        fBtn.style.visibility = 'visible';
        fBtn.style.left = `${pct.x}%`;
        fBtn.style.top = `${pct.y}%`;
        fBtn.setAttribute('aria-label', `Explore ${hs.label}`);

        const fNum = document.createElement('span');
        fNum.className = 'panorama360-pin__number';
        fNum.textContent = String(idx + 1);
        const fLabel = document.createElement('span');
        fLabel.className = 'panorama360-pin__label';
        fLabel.textContent = hs.label;
        fBtn.appendChild(fNum);
        fBtn.appendChild(fLabel);

        fBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          this.selectHotspot(hs, false);
        });
        this.fallbackPinsEl.appendChild(fBtn);
      }

      // Inspector marker chip
      if (this.markerChipsEl) {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'panorama360-marker-chip';
        chip.setAttribute('data-hotspot-id', hs.id);

        const num = document.createElement('span');
        num.className = 'panorama360-marker-chip__num';
        num.textContent = String(idx + 1).padStart(2, '0');

        const textWrap = document.createElement('span');
        textWrap.className = 'panorama360-marker-chip__text';
        const small = document.createElement('small');
        small.textContent = hs.type || 'Detail';
        const strong = document.createElement('strong');
        strong.textContent = hs.label;
        textWrap.appendChild(small);
        textWrap.appendChild(strong);

        chip.appendChild(num);
        chip.appendChild(textWrap);
        chip.addEventListener('click', () => this.selectHotspot(hs, true));
        this.markerChipsEl.appendChild(chip);
      }
    });
  }

  selectHotspot(hs, flyTo) {
    this.selectedHotspot = hs;
    if (hs) {
      if (this.hsTypeEl) this.hsTypeEl.textContent = hs.type || 'VENUE DETAIL';
      if (this.hsLabelEl) this.hsLabelEl.textContent = hs.label;
      if (this.hsSummaryEl) this.hsSummaryEl.textContent = hs.summary || '';
    } else {
      if (this.hsTypeEl) this.hsTypeEl.textContent = 'EXPLORE THE VENUE';
      if (this.hsLabelEl) this.hsLabelEl.textContent = this.activeScene.title;
      if (this.hsSummaryEl) this.hsSummaryEl.textContent = this.activeScene.experience_desc || '';
    }

    const activeId = hs ? hs.id : '';
    this.overlay?.querySelectorAll('.panorama360-pin').forEach((el, i) => {
      const h = (this.activeScene.hotspots || [])[i];
      el.classList.toggle('is-selected', Boolean(h && h.id === activeId));
    });
    this.fallbackPinsEl?.querySelectorAll('.panorama360-pin').forEach((el, i) => {
      const h = (this.activeScene.hotspots || [])[i];
      el.classList.toggle('is-selected', Boolean(h && h.id === activeId));
    });
    this.markerChipsEl?.querySelectorAll('.panorama360-marker-chip').forEach((el) => {
      el.classList.toggle('is-selected', el.getAttribute('data-hotspot-id') === activeId);
    });

    if (flyTo && this.isPanoramaAvailable && hs && hs.coordinates) {
      const { x, y, z } = hs.coordinates;
      const desiredYaw = Math.atan2(z, x);
      const desiredPitch = clamp(Math.asin(clamp(y, -0.95, 0.95)), -1.4, 1.4);
      this.targetYaw = this.currentYaw + normalizeAngleDiff(desiredYaw, this.currentYaw);
      this.targetPitch = desiredPitch;
    }
  }

  adjustZoom(fovDelta, fallbackDelta) {
    if (this.isPanoramaAvailable && this.renderer) {
      this.fov = clamp(this.fov + fovDelta, MIN_FOV, MAX_FOV);
      if (this.camera) {
        this.camera.fov = this.fov;
        this.camera.updateProjectionMatrix();
      }
    } else {
      this.previewZoom = clamp(Number((this.previewZoom + fallbackDelta).toFixed(2)), MIN_PREVIEW_ZOOM, MAX_PREVIEW_ZOOM);
      this.applyFallbackTransform();
    }
    this.syncZoomUi();
  }

  resetView() {
    this.fov = DEFAULT_FOV;
    this.previewZoom = MIN_PREVIEW_ZOOM;
    this.panOffset = { x: 0, y: 0 };
    if (this.camera) {
      this.camera.fov = this.fov;
      this.camera.updateProjectionMatrix();
    }
    const yawRad = ((this.activeScene.initial_yaw ?? 180) * Math.PI) / 180;
    const pitchRad = ((this.activeScene.initial_pitch ?? 2) * Math.PI) / 180;
    this.targetYaw = this.currentYaw + normalizeAngleDiff(yawRad, this.currentYaw);
    this.targetPitch = pitchRad;
    this.selectHotspot((this.activeScene.hotspots || [])[0] || null, false);
    this.applyFallbackTransform();
    this.syncZoomUi();
  }

  applyFallbackTransform() {
    if (!this.fallbackCanvasEl) return;
    const effectiveScale = 1.06 * this.previewZoom;
    this.fallbackCanvasEl.style.transform = `translate3d(${this.panOffset.x}px, ${this.panOffset.y}px, 0) scale(${effectiveScale})`;
  }

  syncZoomUi() {
    const percent = this.isPanoramaAvailable
      ? Math.round(((MAX_FOV - this.fov) / (MAX_FOV - MIN_FOV)) * 100 + 100)
      : Math.round(this.previewZoom * 100);
    if (this.zoomReadoutEl) this.zoomReadoutEl.textContent = `${percent}%`;
    if (this.zoomOutBtn) {
      this.zoomOutBtn.disabled = this.isPanoramaAvailable ? this.fov >= MAX_FOV : this.previewZoom <= MIN_PREVIEW_ZOOM;
    }
    if (this.zoomInBtn) {
      this.zoomInBtn.disabled = this.isPanoramaAvailable ? this.fov <= MIN_FOV : this.previewZoom >= MAX_PREVIEW_ZOOM;
    }
  }

  toggleFullscreen() {
    if (!this.viewer) return;
    if (!document.fullscreenElement) {
      this.viewer.requestFullscreen?.().catch(() => {});
    } else {
      document.exitFullscreen?.().catch(() => {});
    }
  }

  updateShareLink() {
    if (!this.shareLinkEl) return;
    try {
      const url = new URL(this.cfg.contactUrl || '/contact/', window.location.origin);
      url.searchParams.set('theme', this.activeScene.title);
      if (this.flowerSelect?.value) url.searchParams.set('flowers', this.flowerSelect.value);
      if (this.lightingSelect?.value) url.searchParams.set('lighting', this.lightingSelect.value);
      if (this.decorSelect?.value) url.searchParams.set('decor', this.decorSelect.value);
      this.shareLinkEl.setAttribute('href', url.toString());
    } catch {
      // Keep default href safely
    }
  }

  startLoop() {
    const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const renderFrame = () => {
      if (this.renderer && this.camera && this.scene && this.isPanoramaAvailable) {
        const ease = prefersReducedMotion ? 1 : 0.085;
        this.currentYaw += (this.targetYaw - this.currentYaw) * ease;
        this.currentPitch += (this.targetPitch - this.currentPitch) * ease;

        const cosP = Math.cos(this.currentPitch);
        this.lookTarget.set(
          Math.cos(this.currentYaw) * cosP,
          Math.sin(this.currentPitch),
          Math.sin(this.currentYaw) * cosP
        );
        this.camera.lookAt(this.lookTarget);
        this.camera.updateMatrixWorld();

        if (this.headingEl) {
          this.headingEl.textContent = directionToCardinal(this.lookTarget);
        }

        // Project 3D spherical hotspots accurately onto screen coordinates
        const width = this.stage.clientWidth || 960;
        const height = this.stage.clientHeight || 540;
        this.hotspotWorldPositions.forEach((worldPos, idx) => {
          const pin = this.hotspotPins[idx]?.stageBtn;
          if (!pin) return;
          this.projVec.copy(worldPos).project(this.camera);
          const visible =
            this.projVec.z >= -1 &&
            this.projVec.z <= 1 &&
            this.projVec.x >= -1 &&
            this.projVec.x <= 1 &&
            this.projVec.y >= -1 &&
            this.projVec.y <= 1;

          pin.style.visibility = visible ? 'visible' : 'hidden';
          if (visible) {
            const sx = ((this.projVec.x + 1) / 2) * width;
            const sy = ((1 - this.projVec.y) / 2) * height;
            pin.style.transform = `translate3d(${sx.toFixed(1)}px, ${sy.toFixed(1)}px, 0) translate(-50%, -50%)`;
            pin.style.zIndex = String(Math.round((1 - this.projVec.z) * 100));
          }
        });

        this.renderer.render(this.scene, this.camera);
      }

      this.rafId = window.requestAnimationFrame(renderFrame);
    };

    this.rafId = window.requestAnimationFrame(renderFrame);
  }
}

async function bootViewers() {
  const cfg = window.tgaViewerConfig;
  const containers = document.querySelectorAll('[data-tga-experience-wrapper]');
  if (!cfg || !containers.length) return;

  let THREE = null;
  if (cfg.threeModuleUrl) {
    try {
      THREE = await import(cfg.threeModuleUrl);
    } catch (err) {
      THREE = null;
    }
  }

  containers.forEach((container) => {
    new TgaPanoramaInstance(container, cfg, THREE);
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootViewers);
} else {
  bootViewers();
}
