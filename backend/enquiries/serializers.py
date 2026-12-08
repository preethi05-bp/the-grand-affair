from rest_framework import serializers

from config.domain import (
    EventType,
    build_decor_field,
    build_event_type_field,
    build_flower_color_field,
    build_lighting_field,
    build_package_field,
    build_theme_field,
    normalize_email,
    validate_clean_text,
    validate_multiline_text,
    validate_phone_number,
)

from .models import Enquiry, EnquiryStatus


class EnquiryCreateSerializer(serializers.ModelSerializer):
    """Public and authenticated enquiry submission serializer."""

    event_type = build_event_type_field(default=EventType.WEDDINGS, required=False)
    selected_package = build_package_field(required=False, allow_blank=True, default='')
    preferred_theme = build_theme_field(required=False, allow_blank=True, default='')
    flower_color = build_flower_color_field(required=False, allow_blank=True, default='')
    lighting = build_lighting_field(required=False, allow_blank=True, default='')
    decor = build_decor_field(required=False, allow_blank=True, default='')

    class Meta:
        model = Enquiry
        fields = (
            'id',
            'reference_code',
            'full_name',
            'email',
            'phone',
            'event_type',
            'selected_package',
            'preferred_theme',
            'flower_color',
            'lighting',
            'decor',
            'event_date',
            'location',
            'guest_count',
            'budget',
            'vision',
            'status',
            'created_at',
        )
        read_only_fields = ('id', 'reference_code', 'status', 'created_at')

    def validate_full_name(self, value: str) -> str:
        return validate_clean_text(value, 'Full name', allow_empty=False)

    def validate_email(self, value: str) -> str:
        return normalize_email(value)

    def validate_phone(self, value: str) -> str:
        return validate_phone_number(value)

    def validate_event_date(self, value: str) -> str:
        return validate_clean_text(value, 'Event date', allow_empty=True)

    def validate_location(self, value: str) -> str:
        return validate_clean_text(value, 'Location', allow_empty=True)

    def validate_guest_count(self, value: str) -> str:
        return validate_clean_text(value, 'Guest count', allow_empty=True)

    def validate_budget(self, value: str) -> str:
        return validate_clean_text(value, 'Budget', allow_empty=True)

    def validate_vision(self, value: str) -> str:
        return validate_multiline_text(value, 'Vision', allow_empty=False)

    def create(self, validated_data):
        request = self.context.get('request')
        user = request.user if request and request.user.is_authenticated else None
        return Enquiry.objects.create(
            user=user,
            status=EnquiryStatus.NEW,
            **validated_data,
        )


class EnquiryCustomerSerializer(serializers.ModelSerializer):
    """Customer-facing read-only enquiry dossier view (excludes internal admin notes)."""

    class Meta:
        model = Enquiry
        fields = (
            'id',
            'reference_code',
            'full_name',
            'email',
            'phone',
            'event_type',
            'selected_package',
            'preferred_theme',
            'flower_color',
            'lighting',
            'decor',
            'event_date',
            'location',
            'guest_count',
            'budget',
            'vision',
            'status',
            'created_at',
            'updated_at',
        )
        read_only_fields = fields


class EnquiryAdminSerializer(serializers.ModelSerializer):
    """Admin-facing enquiry management serializer allowing status and internal note updates."""

    class Meta:
        model = Enquiry
        fields = (
            'id',
            'reference_code',
            'user',
            'full_name',
            'email',
            'phone',
            'event_type',
            'selected_package',
            'preferred_theme',
            'flower_color',
            'lighting',
            'decor',
            'event_date',
            'location',
            'guest_count',
            'budget',
            'vision',
            'status',
            'admin_notes',
            'created_at',
            'updated_at',
        )
        read_only_fields = (
            'id',
            'reference_code',
            'full_name',
            'email',
            'phone',
            'event_type',
            'selected_package',
            'preferred_theme',
            'flower_color',
            'lighting',
            'decor',
            'event_date',
            'location',
            'guest_count',
            'budget',
            'vision',
            'created_at',
            'updated_at',
        )

    def validate_admin_notes(self, value: str) -> str:
        return validate_multiline_text(value, 'Admin notes', allow_empty=True)
