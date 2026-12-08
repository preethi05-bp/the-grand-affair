from django.contrib import admin

from .models import Booking


@admin.register(Booking)
class BookingAdmin(admin.ModelAdmin):
    """Django admin configuration for managing customer celebration bookings."""

    list_display = (
        'reference_code',
        'customer',
        'event_type',
        'selected_package',
        'preferred_theme',
        'event_date',
        'status',
        'created_at',
    )
    list_filter = (
        'status',
        'event_type',
        'selected_package',
        'preferred_theme',
        'created_at',
    )
    search_fields = (
        'reference_code',
        'customer__email',
        'customer__first_name',
        'customer__last_name',
        'location',
        'notes',
    )
    readonly_fields = ('reference_code', 'created_at', 'updated_at')
    raw_id_fields = ('customer', 'enquiry')
    ordering = ('-created_at',)
