import re
import secrets

from django.db import models
from django.utils.text import slugify
from rest_framework import serializers

PHONE_PATTERN = re.compile(r'^[0-9+\-()\s.extEXT]{7,24}$')


def normalize_email(value: str) -> str:
    """Trim whitespace and normalize email casing consistently."""
    return value.strip().lower()


def validate_clean_text(value: str, field_name: str, *, allow_empty: bool = False) -> str:
    """Strip single-line text and reject control characters."""
    cleaned = value.strip()
    if any(ord(ch) < 32 or ord(ch) == 127 for ch in cleaned):
        raise serializers.ValidationError(f'{field_name} contains invalid control characters.')
    if not allow_empty and not cleaned:
        raise serializers.ValidationError(f'{field_name} cannot be blank.')
    return cleaned


def validate_multiline_text(value: str, field_name: str, *, allow_empty: bool = False) -> str:
    """Strip multiline text while preserving tabs/newlines and rejecting unsafe control chars."""
    cleaned = value.strip()
    if any((ord(ch) < 32 and ch not in ('\n', '\r', '\t')) or ord(ch) == 127 for ch in cleaned):
        raise serializers.ValidationError(f'{field_name} contains invalid control characters.')
    if not allow_empty and not cleaned:
        raise serializers.ValidationError(f'{field_name} cannot be blank.')
    return cleaned


def validate_phone_number(value: str) -> str:
    """Validate optional international phone number format without control chars."""
    cleaned = validate_clean_text(value, 'Phone number', allow_empty=True)
    if not cleaned:
        return ''
    digits = re.sub(r'\D', '', cleaned)
    if not PHONE_PATTERN.match(cleaned) or len(digits) < 7:
        raise serializers.ValidationError('Enter a valid phone number.')
    return cleaned


def generate_reference_code(model_cls, prefix: str) -> str:
    """Generate a unique public dossier reference code (e.g., TGA-ENQ-A1B2C3D4)."""
    for _ in range(10):
        candidate = f'{prefix}-{secrets.token_hex(4).upper()}'
        if not model_cls.objects.filter(reference_code=candidate).exists():
            return candidate
    raise RuntimeError(f'Unable to generate unique reference code for {model_cls.__name__}.')


class EventType(models.TextChoices):
    WEDDINGS = 'weddings', 'Weddings'
    ENGAGEMENTS = 'engagements', 'Engagements'
    RECEPTIONS = 'receptions', 'Receptions'
    BIRTHDAYS = 'birthdays', 'Birthdays'
    CORPORATE_EVENTS = 'corporate-events', 'Corporate Events'


class PackageChoice(models.TextChoices):
    ATELIER_CURATION = 'atelier-curation', 'Atelier Curation'
    GRAND_PRODUCTION = 'grand-production', 'The Grand Production'
    ROYAL_BESPOKE = 'royal-bespoke', 'Maison Bespoke'


class ThemeChoice(models.TextChoices):
    ROYAL_ELEGANCE = 'royal-elegance', 'Royal Elegance'
    GARDEN_ROMANCE = 'garden-romance', 'Garden Romance'
    MODERN_MINIMAL = 'modern-minimal', 'Modern Minimal'
    BEACH_PARADISE = 'beach-paradise', 'Beach Paradise'
    FAIRYTALE = 'fairytale', 'Fairytale'
    TRADITIONAL_GRANDEUR = 'traditional-grandeur', 'Traditional Grandeur'


class FlowerColorChoice(models.TextChoices):
    IVORY_CHAMPAGNE = 'ivory-champagne', 'Ivory & Champagne'
    BLUSH_IVORY = 'blush-ivory', 'Blush & Ivory'
    BURGUNDY_IVORY = 'burgundy-ivory', 'Burgundy & Ivory'
    YELLOW_ORANGE = 'yellow-orange', 'Yellow & Orange'
    SEASONAL = 'seasonal', 'Seasonal'


class LightingChoice(models.TextChoices):
    CANDLELIT = 'candlelit', 'Candlelit'
    AMBER = 'amber', 'Amber'
    DAYLIGHT = 'daylight', 'Daylight'
    TWILIGHT = 'twilight', 'Twilight'


class DecorChoice(models.TextChoices):
    MANDAP = 'mandap', 'Mandap'
    FLORAL_ARCH = 'floral-arch', 'Floral Arch'
    FLORAL_AISLE = 'floral-aisle', 'Floral Aisle'
    SEATING = 'seating', 'Seating'
    TABLESCAPE = 'tablescape', 'Tablescape'
    CHANDELIER = 'chandelier', 'Chandelier'


class NormalizedChoiceField(serializers.CharField):
    """Accept canonical choice slugs or frontend display names and normalize to canonical slug."""

    def __init__(self, choices_cls, *, aliases=None, **kwargs):
        self.choices_cls = choices_cls
        self.lookup = {}
        for value, label in choices_cls.choices:
            self.lookup[value.lower()] = value
            self.lookup[label.lower()] = value
            self.lookup[slugify(label)] = value
        if aliases:
            for alias_key, canonical_value in aliases.items():
                self.lookup[alias_key.lower()] = canonical_value
        kwargs.setdefault('max_length', 100)
        super().__init__(**kwargs)

    def to_internal_value(self, data):
        raw = super().to_internal_value(data)
        cleaned = validate_clean_text(raw, self.label or 'Selection', allow_empty=self.allow_blank)
        if not cleaned:
            if self.allow_blank:
                return ''
            self.fail('blank')

        lowered = cleaned.lower()
        canonical = self.lookup.get(lowered) or self.lookup.get(slugify(cleaned))
        if not canonical:
            valid_options = ', '.join(value for value, _ in self.choices_cls.choices)
            raise serializers.ValidationError(
                f'Invalid selection "{cleaned}". Valid options: {valid_options}.'
            )
        return canonical


def build_event_type_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(
        EventType,
        aliases={
            'wedding': EventType.WEDDINGS,
            'engagement': EventType.ENGAGEMENTS,
            'reception': EventType.RECEPTIONS,
            'birthday': EventType.BIRTHDAYS,
            'corporate': EventType.CORPORATE_EVENTS,
        },
        **kwargs,
    )


def build_package_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(
        PackageChoice,
        aliases={
            'the grand production': PackageChoice.GRAND_PRODUCTION,
            'grand production': PackageChoice.GRAND_PRODUCTION,
            'maison bespoke': PackageChoice.ROYAL_BESPOKE,
        },
        **kwargs,
    )


def build_theme_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(ThemeChoice, **kwargs)


def build_flower_color_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(FlowerColorChoice, **kwargs)


def build_lighting_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(LightingChoice, **kwargs)


def build_decor_field(**kwargs) -> NormalizedChoiceField:
    return NormalizedChoiceField(DecorChoice, **kwargs)
