from django.contrib import admin

from .models import Enquiry


@admin.register(Enquiry)
class EnquiryAdmin(admin.ModelAdmin):
    """Django admin configuration for managing consultation enquiries."""

    list_display = (
        'reference_code',
        'full_name',
        'email',
        'event_type',
        'selected_package',
        'preferred_theme',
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
        'full_name',
        'email',
        'phone',
        'location',
        'vision',
    )
    readonly_fields = ('reference_code', 'created_at', 'updated_at')
    raw_id_fields = ('user',)
    ordering = ('-created_at',)
