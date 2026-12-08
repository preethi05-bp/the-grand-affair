from django.conf import settings
from django.db import models

from config.domain import (
    DecorChoice,
    EventType,
    FlowerColorChoice,
    LightingChoice,
    PackageChoice,
    ThemeChoice,
    generate_reference_code,
)


class BookingStatus(models.TextChoices):
    PENDING = 'pending', 'Pending Review'
    CONFIRMED = 'confirmed', 'Confirmed'
    IN_PLANNING = 'in_planning', 'In Planning'
    COMPLETED = 'completed', 'Completed'
    CANCELLED = 'cancelled', 'Cancelled'


class Booking(models.Model):
    """Confirmed or requested celebration booking linked to an authenticated customer."""

    reference_code = models.CharField(max_length=24, unique=True, editable=False)
    customer = models.ForeignKey(
        settings.AUTH_USER_MODEL,
        on_delete=models.CASCADE,
        related_name='bookings',
    )
    enquiry = models.ForeignKey(
        'enquiries.Enquiry',
        on_delete=models.SET_NULL,
        null=True,
        blank=True,
        related_name='bookings',
    )
    event_type = models.CharField(
        max_length=60,
        choices=EventType.choices,
        default=EventType.WEDDINGS,
    )
    selected_package = models.CharField(
        max_length=100,
        choices=PackageChoice.choices,
    )
    preferred_theme = models.CharField(
        max_length=100,
        choices=ThemeChoice.choices,
        blank=True,
    )
    flower_color = models.CharField(
        max_length=80,
        choices=FlowerColorChoice.choices,
        blank=True,
    )
    lighting = models.CharField(
        max_length=80,
        choices=LightingChoice.choices,
        blank=True,
    )
    decor = models.CharField(
        max_length=80,
        choices=DecorChoice.choices,
        blank=True,
    )
    event_date = models.CharField(max_length=120)
    location = models.CharField(max_length=200)
    guest_count = models.CharField(max_length=120, blank=True)
    budget = models.CharField(max_length=120, blank=True)
    notes = models.TextField(max_length=4000, blank=True)
    status = models.CharField(
        max_length=32,
        choices=BookingStatus.choices,
        default=BookingStatus.PENDING,
        db_index=True,
    )
    admin_notes = models.TextField(blank=True)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        verbose_name = 'booking'
        verbose_name_plural = 'bookings'
        ordering = ['-created_at']

    def save(self, *args, **kwargs):
        if not self.reference_code:
            self.reference_code = generate_reference_code(Booking, 'TGA-BK')
        super().save(*args, **kwargs)

    def __str__(self) -> str:
        return f'{self.reference_code} — {self.customer.email} ({self.get_status_display()})'
