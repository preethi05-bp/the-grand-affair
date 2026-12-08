from rest_framework import serializers

from config.domain import (
    EventType,
    build_decor_field,
    build_event_type_field,
    build_flower_color_field,
    build_lighting_field,
    build_package_field,
    build_theme_field,
    validate_clean_text,
    validate_multiline_text,
)
from enquiries.models import Enquiry

from .models import Booking, BookingStatus


class BookingCreateSerializer(serializers.ModelSerializer):
    """Customer booking request serializer enforcing user ownership and pending initial status."""

    event_type = build_event_type_field(default=EventType.WEDDINGS, required=False)
    selected_package = build_package_field(required=True, allow_blank=False)
    preferred_theme = build_theme_field(required=False, allow_blank=True, default='')
    flower_color = build_flower_color_field(required=False, allow_blank=True, default='')
    lighting = build_lighting_field(required=False, allow_blank=True, default='')
    decor = build_decor_field(required=False, allow_blank=True, default='')
    enquiry = serializers.PrimaryKeyRelatedField(
        queryset=Enquiry.objects.all(),
        required=False,
        allow_null=True,
    )

    class Meta:
        model = Booking
        fields = (
            'id',
            'reference_code',
            'enquiry',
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
            'notes',
            'status',
            'created_at',
        )
        read_only_fields = ('id', 'reference_code', 'status', 'created_at')

    def validate_enquiry(self, enquiry):
        if enquiry is None:
            return None
        request = self.context.get('request')
        user = request.user if request else None
        if user and not user.is_staff and enquiry.user_id != user.id:
            raise serializers.ValidationError(
                'You can only create a booking from your own enquiry.'
            )
        return enquiry

    def validate_event_date(self, value: str) -> str:
        return validate_clean_text(value, 'Event date', allow_empty=False)

    def validate_location(self, value: str) -> str:
        return validate_clean_text(value, 'Location', allow_empty=False)

    def validate_guest_count(self, value: str) -> str:
        return validate_clean_text(value, 'Guest count', allow_empty=True)

    def validate_budget(self, value: str) -> str:
        return validate_clean_text(value, 'Budget', allow_empty=True)

    def validate_notes(self, value: str) -> str:
        return validate_multiline_text(value, 'Notes', allow_empty=True)

    def create(self, validated_data):
        request = self.context['request']
        enquiry = validated_data.get('enquiry')

        # Hydrate omitted design selections from the linked enquiry if supplied.
        if enquiry is not None:
            for field in (
                'preferred_theme',
                'flower_color',
                'lighting',
                'decor',
                'guest_count',
                'budget',
            ):
                if not validated_data.get(field) and getattr(enquiry, field):
                    validated_data[field] = getattr(enquiry, field)

        return Booking.objects.create(
            customer=request.user,
            status=BookingStatus.PENDING,
            **validated_data,
        )


class BookingCustomerSerializer(serializers.ModelSerializer):
    """Customer read-only view of their own celebration bookings."""

    customer_email = serializers.EmailField(source='customer.email', read_only=True)

    class Meta:
        model = Booking
        fields = (
            'id',
            'reference_code',
            'customer_email',
            'enquiry',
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
            'notes',
            'status',
            'created_at',
            'updated_at',
        )
        read_only_fields = fields


class BookingAdminSerializer(serializers.ModelSerializer):
    """Admin booking view and status management serializer."""

    customer_email = serializers.EmailField(source='customer.email', read_only=True)
    event_type = build_event_type_field(required=False)
    selected_package = build_package_field(required=False)
    preferred_theme = build_theme_field(required=False, allow_blank=True)
    flower_color = build_flower_color_field(required=False, allow_blank=True)
    lighting = build_lighting_field(required=False, allow_blank=True)
    decor = build_decor_field(required=False, allow_blank=True)

    class Meta:
        model = Booking
        fields = (
            'id',
            'reference_code',
            'customer',
            'customer_email',
            'enquiry',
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
            'notes',
            'status',
            'admin_notes',
            'created_at',
            'updated_at',
        )
        read_only_fields = (
            'id',
            'reference_code',
            'customer',
            'customer_email',
            'created_at',
            'updated_at',
        )

    def validate_event_date(self, value: str) -> str:
        return validate_clean_text(value, 'Event date', allow_empty=False)

    def validate_location(self, value: str) -> str:
        return validate_clean_text(value, 'Location', allow_empty=False)

    def validate_guest_count(self, value: str) -> str:
        return validate_clean_text(value, 'Guest count', allow_empty=True)

    def validate_budget(self, value: str) -> str:
        return validate_clean_text(value, 'Budget', allow_empty=True)

    def validate_notes(self, value: str) -> str:
        return validate_multiline_text(value, 'Notes', allow_empty=True)

    def validate_admin_notes(self, value: str) -> str:
        return validate_multiline_text(value, 'Admin notes', allow_empty=True)


class BookingStatusUpdateSerializer(serializers.ModelSerializer):
    """Admin-only serializer dedicated to booking status transitions."""

    class Meta:
        model = Booking
        fields = ('status', 'admin_notes')

    def validate_admin_notes(self, value: str) -> str:
        return validate_multiline_text(value, 'Admin notes', allow_empty=True)
