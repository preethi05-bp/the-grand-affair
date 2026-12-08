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


class EnquiryStatus(models.TextChoices):
    NEW = 'new', 'New'
    IN_REVIEW = 'in_review', 'In Review'
    CONSULTATION_SCHEDULED = 'consultation_scheduled', 'Consultation Scheduled'
    QUOTED = 'quoted', 'Quoted'
    ARCHIVED = 'archived', 'Archived'


class Enquiry(models.Model):
    """Private consultation enquiry capturing celebration vision and customization preferences."""

    reference_code = models.CharField(max_length=24, unique=True, editable=False)
    user = models.ForeignKey(
        settings.AUTH_USER_MODEL,
        on_delete=models.SET_NULL,
        null=True,
        blank=True,
        related_name='enquiries',
    )
    full_name = models.CharField(max_length=150)
    email = models.EmailField(max_length=254, db_index=True)
    phone = models.CharField(max_length=24, blank=True)
    event_type = models.CharField(
        max_length=60,
        choices=EventType.choices,
        default=EventType.WEDDINGS,
    )
    selected_package = models.CharField(
        max_length=100,
        choices=PackageChoice.choices,
        blank=True,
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
    event_date = models.CharField(max_length=120, blank=True)
    location = models.CharField(max_length=200, blank=True)
    guest_count = models.CharField(max_length=120, blank=True)
    budget = models.CharField(max_length=120, blank=True)
    vision = models.TextField(max_length=4000)
    status = models.CharField(
        max_length=32,
        choices=EnquiryStatus.choices,
        default=EnquiryStatus.NEW,
        db_index=True,
    )
    admin_notes = models.TextField(blank=True)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        verbose_name = 'enquiry'
        verbose_name_plural = 'enquiries'
        ordering = ['-created_at']

    def save(self, *args, **kwargs):
        if not self.reference_code:
            self.reference_code = generate_reference_code(Enquiry, 'TGA-ENQ')
        super().save(*args, **kwargs)

    def __str__(self) -> str:
        return f'{self.reference_code} — {self.full_name} ({self.get_status_display()})'
