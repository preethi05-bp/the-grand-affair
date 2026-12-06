/**
 * THE GRAND AFFAIR — 360° Virtual Experience Architecture
 *
 * The existing venue panoramas power temporary 360° previews. Required capture paths identify
 * where genuine decorated event panoramas can replace them when supplied.
 */

export const PANORAMA_ENGINE_CONFIG = {
  renderer: 'Three.js / React Three Fiber',
  projection: 'Equirectangular Sphere (radius: 500, segments: 96x64)',
  defaultFov: 70,
  minFov: 32,
  maxFov: 90,
  dampingFactor: 0.075,
  rotateSpeed: -0.42,
  targetAssetResolution: '4096x2048 (2:1 Equirectangular)',
};

export const EXPERIENCE_HOTSPOT_TYPES = {
  STAGE: 'Stage',
  ENTRANCE: 'Entrance',
  SEATING: 'Seating',
  LIGHTING: 'Lighting',
  DINING: 'Dining',
  DECORATIONS: 'Decorations',
};

/**
 * Converts equirectangular image UV fractions (u: 0..1 left-to-right, v: 0..1 top-to-bottom)
 * into a 3D unit vector matching Three.js SphereGeometry with scale={[-1, 1, 1]}.
 */
function uvToCoordinates(u, v) {
  const phi = u * Math.PI * 2;
  const theta = v * Math.PI;
  const sinTheta = Math.sin(theta);

  return {
    x: Number((Math.cos(phi) * sinTheta).toFixed(4)),
    y: Number(Math.cos(theta).toFixed(4)),
    z: Number((Math.sin(phi) * sinTheta).toFixed(4)),
  };
}

function createHotspot({ id, type, label, u, v, summary }) {
  return {
    id,
    type,
    label,
    u,
    v,
    coordinates: uvToCoordinates(u, v),
    previewPercent: {
      x: Math.round(u * 100),
      y: Math.round(v * 100),
    },
    summary,
  };
}

export const THEME_360_SCENES = [
  {
    id: 'royal-elegance',
    title: 'Royal Elegance',
    venueName: 'Grand Galerie Ballroom',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-royal-elegance.jpg',
    requiredPanoramaSrc: '/panoramas/decorated/royal-elegance.jpg',
    equirectangularSrc: '/panoramas/royal-elegance.jpg',
    initialYaw: 165,
    initialPitch: 2,
    ambientPalette: {
      primary: '#4A1822',
      accent: '#C6A86E',
      surface: '#FAF7F2',
    },
    description:
      'Design direction: an ivory-and-gold ceremonial stage with abundant garden roses, crystal chandeliers, formal seating, and a flower-lined aisle in a gilded ballroom.',
    hotspots: [
      createHotspot({
        id: 're-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Grand Gallery Stage',
        u: 0.45,
        v: 0.5,
        summary:
          'Framed neoclassical gallery archway dressed as the ceremonial altar and chamber orchestra focal stage.',
      }),
      createHotspot({
        id: 're-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'Grand Salon Entrance',
        u: 0.94,
        v: 0.5,
        summary:
          'Double-height paneled entrance portal opening from the champagne reception gallery into the main ballroom.',
      }),
      createHotspot({
        id: 're-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'Recital Lounge & Seating',
        u: 0.08,
        v: 0.62,
        summary:
          'Intimate prelude seating encircling the white concert grand piano for aperitif recitals.',
      }),
      createHotspot({
        id: 're-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Gilded Crystal Chandelier',
        u: 0.46,
        v: 0.28,
        summary:
          'Central hand-gilded ceiling medallion and tiered crystal chandelier paired with warm 2,700K uplighting.',
      }),
      createHotspot({
        id: 're-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Imperial Banquet Floor',
        u: 0.52,
        v: 0.68,
        summary:
          'Inlaid parquetry banquet floor arranged for long ivory-linen tables, crystal stemware, and gold flatware.',
      }),
      createHotspot({
        id: 're-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Draped Arches & Pilasters',
        u: 0.69,
        v: 0.48,
        summary:
          'Sculpted caryatid pilasters, champagne silk window drapery, and ivory garden rose urns lining the hall.',
      }),
    ],
  },
  {
    id: 'garden-romance',
    title: 'Garden Romance',
    venueName: 'Limestone Fountain Gardens',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-garden-romance.jpg',
    requiredPanoramaSrc: '/panoramas/decorated/garden-romance.jpg',
    equirectangularSrc: '/panoramas/garden-romance.jpg',
    initialYaw: 180,
    initialPitch: 0,
    ambientPalette: {
      primary: '#8A947B',
      accent: '#C6A86E',
      surface: '#F6F1E9',
    },
    description:
      'Design direction: a floral ceremony arch, layered garden arrangements, warm festoon lighting, candlelit dining, and oak-chair seating across an estate lawn.',
    hotspots: [
      createHotspot({
        id: 'gr-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Fountain Ceremony Lawn',
        u: 0.5,
        v: 0.51,
        summary:
          'Central circular limestone fountain forming the poetic backdrop for an open-air meadow ceremony arch.',
      }),
      createHotspot({
        id: 'gr-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'West Flagstone Steps',
        u: 0.18,
        v: 0.58,
        summary:
          'Tiered flagstone arrival staircase bordered by manicured boxwood hedges and aromatic rose parterres.',
      }),
      createHotspot({
        id: 'gr-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'East Terrace Seating',
        u: 0.8,
        v: 0.58,
        summary:
          'Sun-dappled limestone steps and lawn rows dressed with French oak cross-back chairs and linen cushions.',
      }),
      createHotspot({
        id: 'gr-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Festoon & Twilight Canopy',
        u: 0.22,
        v: 0.24,
        summary:
          'Overhead warm amber string-light rigging and discreet architectural tree uplighting for twilight dining.',
      }),
      createHotspot({
        id: 'gr-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Reflecting Pool Dining',
        u: 0.94,
        v: 0.54,
        summary:
          'Waterside promenade along the reflecting basin styled for al fresco banquet tables with raw silk runners.',
      }),
      createHotspot({
        id: 'gr-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Rose Parterres & Topiary',
        u: 0.37,
        v: 0.58,
        summary:
          'Heirloom English roses, trailing jasmine, and sculptural specimen foliage framing every garden sightline.',
      }),
    ],
  },
  {
    id: 'modern-minimal',
    title: 'Modern Minimal',
    venueName: 'Glass Vault Sculpture Atrium',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-modern-minimal.jpg',
    requiredPanoramaSrc: '/panoramas/decorated/modern-minimal.jpg',
    equirectangularSrc: '/panoramas/modern-minimal.jpg',
    initialYaw: 180,
    initialPitch: 4,
    ambientPalette: {
      primary: '#1C1716',
      accent: '#A68446',
      surface: '#FAF7F2',
    },
    description:
      'Design direction: a restrained modern stage, sculptural white florals, considered ambient lighting, and elegant lounge and dining furniture in a glass pavilion.',
    hotspots: [
      createHotspot({
        id: 'mm-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Architectural Vista Stage',
        u: 0.5,
        v: 0.5,
        summary:
          'Clean open horizon framed by twin monumental columns and low travertine plinths for contemporary vows.',
      }),
      createHotspot({
        id: 'mm-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'Glass Pavilion Portal',
        u: 0.95,
        v: 0.56,
        summary:
          'Floor-to-ceiling architectural glass doors welcoming guests from the private valet forecourt.',
      }),
      createHotspot({
        id: 'mm-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'West Colonnade Lounge',
        u: 0.09,
        v: 0.58,
        summary:
          'Sculptural stone seating vignettes and bouclé lounges aligned along the minimalist glass facade.',
      }),
      createHotspot({
        id: 'mm-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Vaulted Skylight Grid',
        u: 0.5,
        v: 0.16,
        summary:
          'Sweeping curved steel-and-glass skylight truss engineered for precision architectural pin-spotting at dusk.',
      }),
      createHotspot({
        id: 'mm-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Slate Plaza Banquet',
        u: 0.5,
        v: 0.72,
        summary:
          'Radial honed-slate terrace accommodating monolithic matte-black and alabaster dining tables.',
      }),
      createHotspot({
        id: 'mm-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Monolithic Floral Plinths',
        u: 0.74,
        v: 0.52,
        summary:
          'Single-variety white phalaenopsis orchids and sculptural greenery anchored directly in architectural stone.',
      }),
    ],
  },
  {
    id: 'beach-paradise',
    title: 'Beach Paradise',
    venueName: 'Golden Horizon Shoreline',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-beach-paradise.jpg',
    requiredPanoramaSrc: '/panoramas/decorated/beach-paradise.jpg',
    equirectangularSrc: '/panoramas/beach-paradise.jpg',
    initialYaw: 215,
    initialPitch: 2,
    ambientPalette: {
      primary: '#7B8F99',
      accent: '#DFCCA8',
      surface: '#FAF7F2',
    },
    description:
      'Design direction: a natural timber ceremony arch, ivory florals, a petal-lined aisle, discreet guest seating, and warm sunset light beside the water.',
    hotspots: [
      createHotspot({
        id: 'bp-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Ocean Horizon Altar',
        u: 0.6,
        v: 0.5,
        summary:
          'Breezy Belgian-linen pergola oriented directly toward the glowing horizon and breaking surf.',
      }),
      createHotspot({
        id: 'bp-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'Coastal Dune Arrival',
        u: 0.12,
        v: 0.53,
        summary:
          'Woven sisal aisle descending from the vegetated coastal dunes onto the private beachfront cove.',
      }),
      createHotspot({
        id: 'bp-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'Sand Terrace Seating',
        u: 0.34,
        v: 0.62,
        summary:
          'Bleached teak chairs with ivory linen cushions arranged in curved rows facing the tide.',
      }),
      createHotspot({
        id: 'bp-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Golden Sky & Lanterns',
        u: 0.6,
        v: 0.26,
        summary:
          'Luminous twilight sky complemented by wind-shielded glass hurricanes and shoreline fire bowls.',
      }),
      createHotspot({
        id: 'bp-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Shoreline Banquet Deck',
        u: 0.85,
        v: 0.63,
        summary:
          'Elevated coastal hardwood dining deck featuring raw-bar stations and ceramic vessel place settings.',
      }),
      createHotspot({
        id: 'bp-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Fringed Parasols & Florals',
        u: 0.48,
        v: 0.55,
        summary:
          'Lace coastal parasols, sculptural driftwood accents, and airy white garden roses.',
      }),
    ],
  },
  {
    id: 'fairytale',
    title: 'Fairytale',
    venueName: 'Candlelit Conservatory Hall',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-fairytale.jpg',
    requiredPanoramaSrc: '/panoramas/decorated/fairytale.jpg',
    equirectangularSrc: '/panoramas/fairytale.jpg',
    initialYaw: 330,
    initialPitch: 2,
    ambientPalette: {
      primary: '#5E3D45',
      accent: '#C6A86E',
      surface: '#EFE7DA',
    },
    description:
      'Design direction: an illuminated floral stage, layered garden roses, candlelit tables, and refined seating beneath a softly lit glasshouse canopy.',
    hotspots: [
      createHotspot({
        id: 'ft-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Illuminated Sweetheart Stage',
        u: 0.92,
        v: 0.54,
        summary:
          'Warm fairy-lit curtain backdrop framing the elevated sweetheart head table and lush floral runner.',
      }),
      createHotspot({
        id: 'ft-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'Grand Timber Doors',
        u: 0.34,
        v: 0.55,
        summary:
          'Twin bespoke timber double doors flanked by stone arches for a dramatic candlelit grand entrance.',
      }),
      createHotspot({
        id: 'ft-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'Draped Guest Seating',
        u: 0.14,
        v: 0.58,
        summary:
          'Ivory-draped timber banquet chairs and cozy fireside vignettes encouraging intimate conversation.',
      }),
      createHotspot({
        id: 'ft-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Starburst Crystal Chandeliers',
        u: 0.6,
        v: 0.34,
        summary:
          'Series of warm-glowing crystal chandeliers casting delicate radial light patterns across the vaulted ceiling.',
      }),
      createHotspot({
        id: 'ft-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Candlelit Banquet Tables',
        u: 0.65,
        v: 0.58,
        summary:
          'Long communal tables dressed with flowing chiffon runners, floral centerpieces, and timber service bar.',
      }),
      createHotspot({
        id: 'ft-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Stone Hearth & Florals',
        u: 0.44,
        v: 0.55,
        summary:
          'Artisan stone hearth fireplace, antique mirrors, and warm botanical garlands encircling the hall.',
      }),
    ],
  },
  {
    id: 'traditional-grandeur',
    title: 'Traditional Grandeur',
    venueName: 'Royal Baroque Courtyard',
    panoramaStatus: 'Venue 360° preview · decorated capture pending',
    previewImage: '/images/theme-royal-elegance.jpg',
    experiencePreviewImage: null,
    requiredPanoramaSrc: '/panoramas/decorated/traditional-grandeur.jpg',
    equirectangularSrc: '/panoramas/traditional-grandeur.jpg',
    initialYaw: 215,
    initialPitch: 4,
    ambientPalette: {
      primary: '#6C2E39',
      accent: '#B3873E',
      surface: '#FAF7F2',
    },
    description:
      'Design direction: a richly flowered mandap, traditional textiles, ornate seating, and warm layered lighting in a palatial Indo-European hall.',
    hotspots: [
      createHotspot({
        id: 'tg-stage',
        type: EXPERIENCE_HOTSPOT_TYPES.STAGE,
        label: 'Crown Gate Heritage Stage',
        u: 0.6,
        v: 0.46,
        summary:
          'Ornate crowned palace gateway serving as the monumental ceremonial mandap and royal stage focal point.',
      }),
      createHotspot({
        id: 'tg-entrance',
        type: EXPERIENCE_HOTSPOT_TYPES.ENTRANCE,
        label: 'West Arcade Processional',
        u: 0.11,
        v: 0.51,
        summary:
          'Grand arched palace portal welcoming royal processions, brass bands, and candlelit guest arrivals.',
      }),
      createHotspot({
        id: 'tg-seating',
        type: EXPERIENCE_HOTSPOT_TYPES.SEATING,
        label: 'Balustrade Amphitheater',
        u: 0.37,
        v: 0.56,
        summary:
          'Ceremonial courtyard seating flanking the central processional aisle beside carved stone balustrades.',
      }),
      createHotspot({
        id: 'tg-lighting',
        type: EXPERIENCE_HOTSPOT_TYPES.LIGHTING,
        label: 'Golden Lantern Colonnade',
        u: 0.68,
        v: 0.52,
        summary:
          'Warm perimeter balustrade lanterns and architectural facade uplighting illuminating the entire courtyard.',
      }),
      createHotspot({
        id: 'tg-dining',
        type: EXPERIENCE_HOTSPOT_TYPES.DINING,
        label: 'Royal Courtyard Banquet',
        u: 0.5,
        v: 0.72,
        summary:
          'Open-air imperial banquet quadrangle dressed in crimson silk, burnished brass chargers, and candelabra.',
      }),
      createHotspot({
        id: 'tg-decorations',
        type: EXPERIENCE_HOTSPOT_TYPES.DECORATIONS,
        label: 'Sandstone Pavilions & Pools',
        u: 0.88,
        v: 0.48,
        summary:
          'Twin carved sandstone pavilions, reflecting water basins, and fragrant rose and jasmine floral garlands.',
      }),
    ],
  },
];
