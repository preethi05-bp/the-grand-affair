/**
 * THE GRAND AFFAIR — Editorial Content & Structured Data
 */

export const BRAND = {
  name: 'THE GRAND AFFAIR',
  tagline: 'Every Celebration, A Masterpiece.',
  founded: '2016',
  cities: ['Paris', 'Lake Como', 'New York', 'Jaipur'],
  email: 'atelier@thegrandaffair.com',
  phone: '+1 (212) 555-0194',
  secondaryPhone: '+33 1 42 68 55 10',
  address: '428 Mercer Street, Suite 4B, SoHo, New York, NY 10013',
  europeAddress: '18 Place Vendôme, 75001 Paris, France',
  hours: 'Tuesday – Saturday · 10:00 AM – 6:30 PM (By Private Appointment)',
  socials: [
    { label: 'Instagram', handle: '@thegrandaffair.atelier', href: 'https://instagram.com' },
    { label: 'Pinterest', handle: 'The Grand Affair Archive', href: 'https://pinterest.com' },
    { label: 'LinkedIn', handle: 'The Grand Affair Studio', href: 'https://linkedin.com' },
  ],
};

export const NAV_LINKS = [
  { label: 'Home', path: '/' },
  { label: 'About', path: '/about' },
  { label: 'Events', path: '/events' },
  { label: 'Themes', path: '/themes' },
  { label: '360° Experience', path: '/experience' },
  { label: 'Packages', path: '/packages' },
  { label: 'Contact', path: '/contact' },
];

export const HERO_DATA = {
  eyebrow: 'Bespoke Weddings & Architectural Celebrations',
  title: 'THE GRAND AFFAIR',
  tagline: 'Every Celebration, A Masterpiece.',
  description:
    'An international wedding and event design house composing deeply personal, museum-caliber celebrations across historic estates, coastal villas, and private palaces.',
  image: `${import.meta.env.BASE_URL}images/hero-celebration.jpg`,
  imageAlt: 'Empty candlelit palace ballroom prepared for an elegant reception',
  stats: [
    { value: '180+', label: 'Bespoke Celebrations' },
    { value: '14', label: 'Countries Served' },
    { value: '10', label: 'Years of Craft' },
  ],
};

export const DESIGN_CUSTOMIZATION_OPTIONS = {
  flowerColors: [
    { value: 'ivory-champagne', label: 'Ivory and white' },
    { value: 'blush-ivory', label: 'Blush pink' },
    { value: 'burgundy-ivory', label: 'Maroon and red' },
    { value: 'yellow-orange', label: 'Yellow and orange' },
    { value: 'seasonal', label: 'Seasonal palette' },
  ],
  lighting: [
    { value: 'candlelit', label: 'Warm golden lighting' },
    { value: 'amber', label: 'Soft romantic lighting' },
    { value: 'daylight', label: 'Bright elegant lighting' },
    { value: 'twilight', label: 'Blue-hour twilight' },
  ],
  decor: [
    { value: 'mandap', label: 'Stage / Mandap' },
    { value: 'floral-arch', label: 'Floral arrangements' },
    { value: 'floral-aisle', label: 'Entrance' },
    { value: 'seating', label: 'Seating' },
    { value: 'tablescape', label: 'Dining' },
    { value: 'chandelier', label: 'Lighting' },
  ],
};

export const PHILOSOPHY_PILLARS = [
  {
    number: '01',
    title: 'Architectural Restraint',
    description:
      'We begin with the bone structure of a venue—light, proportion, and sightlines—allowing space to breathe rather than overwhelming it with excess.',
  },
  {
    number: '02',
    title: 'Sensory Choreography',
    description:
      'From the cadence of string quartets at twilight to bespoke linen weaves and botanical scenting, every hour unfolds as an intentional act.',
  },
  {
    number: '03',
    title: 'Uncompromising Stewardship',
    description:
      'We accept a strictly limited calendar each season so our founding directors personally oversee every sketch, tasting, and production cue.',
  },
];

export const PLANNING_APPROACH = [
  {
    phase: 'Phase I · Discovery & Vision',
    title: 'Narrative & Aesthetic Direction',
    detail:
      'Intimate consultations to articulate your story, curate a bespoke visual monograph, and establish an unhurried production roadmap.',
  },
  {
    phase: 'Phase II · Venue & Spatial Design',
    title: 'Architectural & 360° Pre-Visualization',
    detail:
      'Private site scouting, scale floor plans, custom lighting plots, and interactive 360° theme previews before a single stem is ordered.',
  },
  {
    phase: 'Phase III · Artisanal Curation',
    title: 'Couture Florals, Gastronomy & Sound',
    detail:
      'Assembling Michelin-caliber culinary partners, master florists, calligraphers, and live orchestras unified under one creative director.',
  },
  {
    phase: 'Phase IV · White-Glove Production',
    title: 'Seamless Weekend Execution',
    detail:
      'Discreet on-site direction managing multi-day hospitality, concierge logistics, and every behind-the-scenes detail with calm precision.',
  },
];

export const EVENT_CATEGORIES = [
  {
    id: 'weddings',
    number: '01',
    title: 'Weddings',
    subtitle: 'Multi-Day Destination & Estate Ceremonies',
    description:
      'From historic châteaux in Provence to palatial courtyards in Udaipur, we orchestrate multi-day wedding weekends defined by emotional resonance and timeless beauty.',
    highlights: [
      'Full-weekend itinerary & guest concierge',
      'Architectural ceremony & tenting design',
      'Custom floral installations & tablescapes',
    ],
    image: '/images/event-wedding.jpg',
    imageAlt: 'Outdoor limestone villa wedding ceremony with ivory rose arch at golden hour',
    startingGuestCount: '60 – 450 Guests',
  },
  {
    id: 'engagements',
    number: '02',
    title: 'Engagements',
    subtitle: 'Intimate Soirées & Milestone Proposals',
    description:
      'Candlelit cocktail evenings, private rooftop terraces, and bespoke salon dinners designed to announce your union in effortless, understated style.',
    highlights: [
      'Private terrace & salon transformations',
      'Curated champagne & sommelier pairings',
      'Live acoustic ensembles & ambient lighting',
    ],
    image: '/images/event-engagement.jpg',
    imageAlt: 'Blush and ivory floral ring-ceremony backdrop with intimate seating and candlelit accents',
    startingGuestCount: '20 – 150 Guests',
  },
  {
    id: 'receptions',
    number: '03',
    title: 'Receptions',
    subtitle: 'Black-Tie Galas & Candlelit Banquets',
    description:
      'Dramatic evening reveals featuring towering floral sculptures, theatrical lighting transitions, and seated gastronomy orchestrated to perfection.',
    highlights: [
      'Grand ballroom & conservatory staging',
      'Bespoke linen, porcelain & crystal curation',
      'Choreographed entertainment & after-party transitions',
    ],
    image: '/images/event-reception.jpg',
    imageAlt: 'Opulent evening wedding reception banquet with white orchids and burgundy florals',
    startingGuestCount: '80 – 500 Guests',
  },
  {
    id: 'birthdays',
    number: '04',
    title: 'Birthdays',
    subtitle: 'Milestone Dinners & Private Estate Celebrations',
    description:
      'Elevated milestone gatherings—from 30th vineyard weekends to black-tie 50th conservatory dinners—tailored around art, cuisine, and spirited hospitality.',
    highlights: [
      'Bespoke theme styling & menu printing',
      'Private chef tables & wine cellar buyouts',
      'Curated musical talent & lounge vignettes',
    ],
    image: '/images/event-birthday.jpg',
    imageAlt: 'Milestone birthday dinner in a glass conservatory with golden candlelight',
    startingGuestCount: '18 – 180 Guests',
  },
  {
    id: 'corporate',
    number: '05',
    title: 'Corporate Events',
    subtitle: 'Brand Maisons, Executive Galas & Launches',
    description:
      'Museum-grade experiential environments for luxury fashion houses, private equity summits, and cultural foundations demanding poise and discretion.',
    highlights: [
      'VIP hospitality & protocol management',
      'Spatial branding & architectural lighting',
      'Press-ready staging & acoustic engineering',
    ],
    image: '/images/event-corporate.jpg',
    imageAlt: 'Refined black-tie corporate gala dinner inside a grand architectural hall',
    startingGuestCount: '40 – 600 Guests',
  },
];

export const THEMES = [
  {
    id: 'royal-elegance',
    name: 'Royal Elegance',
    palette: ['#FAF7F2', '#4A1822', '#A68446'],
    paletteNames: 'Ivory · Deep Burgundy · Antique Gold',
    mood: 'Palatial, Candlelit, Regal',
    venueFit: 'Historic Ballrooms, Palaces & Heritage Mansions',
    description:
      'Gilded architectural moldings, velvet drapery in oxblood and champagne, crystal chandeliers, and cascading white garden roses anchored by tall antique tapers.',
    details: [
      'Hand-pressed cotton menus with burgundy wax seals',
      'Tiered crystal candelabra & brushed brass chargers',
      'String quartet prelude transitioning to full chamber ensemble',
    ],
    image: '/images/theme-royal-elegance.jpg',
    imageAlt: 'Royal Elegance theme with gilded ballroom, burgundy velvet and ivory roses',
  },
  {
    id: 'garden-romance',
    name: 'Garden Romance',
    palette: ['#F6F1E9', '#8A947B', '#C6A86E'],
    paletteNames: 'Soft Linen · Sage Botanical · Champagne',
    mood: 'Botanical, Sun-Drenched, Poetic',
    venueFit: 'Estate Orangeries, Vineyards & Botanical Pavilions',
    description:
      'Heirloom English roses, trailing jasmine, and delicate wisteria suspended above weathered stone and French oak tables dressed in raw silk runners.',
    details: [
      'Asymmetric meadow aisle & living botanical arches',
      'Hand-blown tinted coupe glassware & linen napkins',
      'Golden-hour aperitivo amid manicured topiaries',
    ],
    image: '/images/theme-garden-romance.jpg',
    imageAlt: 'Garden Romance theme in an estate pavilion draped in climbing roses and wisteria',
  },
  {
    id: 'modern-minimal',
    name: 'Modern Minimal',
    palette: ['#FAF7F2', '#D8CFC2', '#1C1716'],
    paletteNames: 'Alabaster · Travertine · Espresso Ink',
    mood: 'Sculptural, Gallery-Clean, Contemporary',
    venueFit: 'Art Museums, Glass Pavilions & Architectural Lofts',
    description:
      'Monochromatic floral gestures of phalaenopsis orchids and calla lilies rising from carved travertine plinths, framed by clean architectural lines and museum lighting.',
    details: [
      'Custom monolithic stone & brushed steel bar structures',
      'Minimalist blind-debossed stationery suite',
      'Precision architectural pin-spotting & ambient soundscapes',
    ],
    image: '/images/theme-modern-minimal.jpg',
    imageAlt: 'Modern Minimal theme with sculptural white orchids and travertine plinths',
  },
  {
    id: 'beach-paradise',
    name: 'Beach Paradise',
    palette: ['#FAF7F2', '#DFCCA8', '#7B8F99'],
    paletteNames: 'Sea Salt Ivory · Warm Sand · Coastal Slate',
    mood: 'Breezy, Horizon-Lit, Effortless',
    venueFit: 'Amalfi Cliffside Terraces, Private Coves & Riviera Villas',
    description:
      'Billowing Belgian linen canopies framing open ocean vistas, paired with driftwood textures, crisp white blooms, and lantern-lit sand pathways at dusk.',
    details: [
      'Open-air sunset ceremony overlooking the water',
      'Woven rattan & bleached teak dining seating',
      'Coastal seafood tasting bar & barefoot lounge terrace',
    ],
    image: '/images/theme-beach-paradise.jpg',
    imageAlt: 'Beach Paradise coastal cliffside reception at sunset with ivory linen canopy',
  },
  {
    id: 'fairytale',
    name: 'Fairytale',
    palette: ['#EFE7DA', '#C6A86E', '#5E3D45'],
    paletteNames: 'Moonlight Champagne · Warm Starlight · Plum Rose',
    mood: 'Ethereal, Enchanted, Luminous',
    venueFit: 'Glass Conservatories, Woodland Estates & Château Grounds',
    description:
      'Suspended clouds of baby’s breath and sweet peas beneath canopies of thousands of warm micro-lights, casting an otherworldly glow across mirrored tabletops.',
    details: [
      'Overhead floral canopy with cascading crystal droplets',
      'Custom misty twilight entrance & harpist serenade',
      'Soft pearlized calligraphy & tapered glass hurricanes',
    ],
    image: '/images/theme-fairytale.jpg',
    imageAlt: 'Fairytale glass conservatory reception glowing with warm fairy lights and floating florals',
  },
  {
    id: 'traditional-grandeur',
    name: 'Traditional Grandeur',
    palette: ['#FAF7F2', '#6C2E39', '#B3873E'],
    paletteNames: 'Warm Sandstone · Royal Crimson · Burnished Gold',
    mood: 'Ceremonial, Heritage, Majestic',
    venueFit: 'Heritage Palaces, Grand Courtyards & Historic Temples',
    description:
      'Honoring timeless cultural rituals through hand-carved mandaps, fragrant mogra and damask rose garlands, hammered brass urlis, and ceremonial processions.',
    details: [
      'Bespoke heritage architectural mandap or canopy',
      'Hand-loomed silk textiles & antique brass lanterns',
      'Traditional acoustic ensembles & royal feast service',
    ],
    image: '/images/theme-royal-elegance.jpg',
    imageAlt: 'Empty palace ballroom styled with chandeliers and floral ceremony decor',
    galleryImage: null,
  },
];

export const PACKAGES = [
  {
    id: 'atelier-curation',
    tier: 'Tier I',
    name: 'Atelier Curation',
    subtitle: 'Design Direction & Event Styling',
    idealFor: 'Intimate Soirées, Engagements & Milestone Dinners',
    investment: 'From $18,000',
    description:
      'Created for hosts who have secured their venue and wish to entrust the complete visual narrative, floral architecture, and tabletop styling to our creative studio.',
    inclusions: [
      'Dedicated Creative Director & Styling Lead',
      'Bespoke Aesthetic Monograph & Color Architecture',
      'Interactive 360° Theme Preview Consultation',
      'Custom Floral, Linen & Tabletop Procurement',
      'Curated Stationery & Print Direction',
      'On-Site Styling & Design Installation Team',
    ],
    featured: false,
  },
  {
    id: 'grand-production',
    tier: 'Tier II',
    name: 'The Grand Production',
    subtitle: 'Full-Service Planning & Creative Direction',
    idealFor: 'Signature Weddings, Black-Tie Receptions & Executive Galas',
    investment: 'From $42,000',
    description:
      'Our cornerstone engagement. End-to-end stewardship encompassing venue scouting, bespoke design architecture, artisan curation, budget stewardship, and white-glove production.',
    inclusions: [
      'Everything in Atelier Curation',
      'Global Venue Scouting & Contract Negotiation',
      'Unlimited Planning Sessions & Private Tastings',
      'Full Lighting, Sound & Spatial CAD Floor Plans',
      'Complete Vendor Assembly & Production Scheduling',
      'Senior Producer + 4 On-Site Coordinators on Event Day',
    ],
    featured: true,
  },
  {
    id: 'royal-bespoke',
    tier: 'Tier III',
    name: 'Maison Bespoke',
    subtitle: 'Multi-Day Destination & Palace Stewardship',
    idealFor: 'Destination Wedding Weekends & Royal Heritage Celebrations',
    investment: 'Custom Private Quote',
    description:
      'An all-encompassing multi-day production reserved for complex international estates and multi-event celebrations requiring private concierge logistics and custom architectural builds.',
    inclusions: [
      'Direct Oversight by Founding Partners',
      '3–5 Day Multi-Event Creative & Operational Direction',
      'VIP Guest Concierge, Aviation & Villa Buyouts',
      'Custom Structural Builds, Tenting & Stage Engineering',
      'Private Security, Protocol & Press Discretion',
      'Dedicated 10+ Member On-Site Production Maison',
    ],
    featured: false,
  },
];

export const TESTIMONIALS = [
  {
    quote:
      'Walking into the Villa Balbiano conservatory felt like stepping inside a painting we had only whispered about. Every candle, every note of the quartet, felt effortless and deeply ours.',
    author: 'Camille & Julian Vance',
    event: 'Three-Day Estate Wedding · Lake Como',
  },
  {
    quote:
      'The Grand Affair possesses a rare gift: monumental scale executed with quiet intimacy. Our guests are still speaking of the evening as the finest gathering they have ever attended.',
    author: 'Rohan & Devika Kapoor',
    event: 'Palace Courtyard Celebration · Jaipur',
  },
];
