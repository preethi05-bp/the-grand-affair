from django.contrib.auth import get_user_model
from django.core.cache import cache
from django.urls import reverse
from enquiries.models import Enquiry
from rest_framework import status
from rest_framework.test import APITestCase

from .models import Booking, BookingStatus

User = get_user_model()


class BookingsAPITests(APITestCase):
    """Tests covering booking creation, enquiry linking, strict ownership, and status protections."""

    def setUp(self):
        cache.clear()
        self.list_create_url = reverse('bookings:booking-list')
        self.customer_a = User.objects.create_user(
            email='bookera@example.com',
            password='GrandAffair!2027Luxury',
            first_name='Nadia',
            last_name='Alvarez',
        )
        self.customer_b = User.objects.create_user(
            email='bookerb@example.com',
            password='GrandAffair!2027Luxury',
            first_name='Liam',
            last_name='Chen',
        )
        self.admin_user = User.objects.create_superuser(
            email='atelier@thegrandaffair.com',
            password='GrandAffair!2027Director',
            first_name='Atelier',
            last_name='Admin',
        )
        self.enquiry_a = Enquiry.objects.create(
            user=self.customer_a,
            full_name='Nadia Alvarez',
            email='bookera@example.com',
            event_type='weddings',
            selected_package='royal-bespoke',
            preferred_theme='fairytale',
            flower_color='blush-ivory',
            lighting='twilight',
            decor='chandelier',
            event_date='November 2027',
            location='Chateau de Vaux-le-Vicomte',
            guest_count='200 guests',
            vision='Candlelit chateau weekend.',
        )

    def test_booking_endpoints_require_authentication(self):
        self.assertEqual(self.client.get(self.list_create_url).status_code, status.HTTP_403_FORBIDDEN)
        self.assertEqual(
            self.client.post(
                self.list_create_url,
                {
                    'selected_package': 'Atelier Curation',
                    'event_date': 'December 2027',
                    'location': 'New York Salon',
                },
                format='json',
            ).status_code,
            status.HTTP_403_FORBIDDEN,
        )

    def test_create_booking_hydrates_own_enquiry_and_forces_pending_status(self):
        self.client.force_authenticate(user=self.customer_a)
        resp = self.client.post(
            self.list_create_url,
            {
                'enquiry': self.enquiry_a.id,
                'event_type': 'Weddings',
                'selected_package': 'Maison Bespoke',
                'event_date': 'November 2027',
                'location': 'Chateau de Vaux-le-Vicomte',
                'status': 'confirmed',
                'customer': self.customer_b.id,
            },
            format='json',
        )
        self.assertEqual(resp.status_code, status.HTTP_201_CREATED)
        booking_data = resp.data['booking']
        self.assertTrue(booking_data['reference_code'].startswith('TGA-BK-'))
        self.assertEqual(booking_data['status'], BookingStatus.PENDING)
        self.assertEqual(booking_data['selected_package'], 'royal-bespoke')
        self.assertEqual(booking_data['preferred_theme'], 'fairytale')
        self.assertEqual(booking_data['flower_color'], 'blush-ivory')
        self.assertEqual(booking_data['lighting'], 'twilight')
        self.assertEqual(booking_data['decor'], 'chandelier')

        booking = Booking.objects.get(pk=booking_data['id'])
        self.assertEqual(booking.customer_id, self.customer_a.id)
        self.assertEqual(booking.status, BookingStatus.PENDING)

    def test_customer_cannot_link_another_customers_enquiry(self):
        self.client.force_authenticate(user=self.customer_b)
        resp = self.client.post(
            self.list_create_url,
            {
                'enquiry': self.enquiry_a.id,
                'selected_package': 'Atelier Curation',
                'event_date': 'December 2027',
                'location': 'Lake Como',
            },
            format='json',
        )
        self.assertEqual(resp.status_code, status.HTTP_400_BAD_REQUEST)

    def test_ownership_isolation_and_unauthorized_modification_protection(self):
        booking = Booking.objects.create(
            customer=self.customer_a,
            event_type='receptions',
            selected_package='atelier-curation',
            preferred_theme='modern-minimal',
            event_date='October 2027',
            location='Paris Rooftop Salon',
        )
        detail_url = reverse('bookings:booking-detail', args=[booking.id])
        cancel_url = reverse('bookings:booking-cancel', args=[booking.id])

        # Owner cannot directly edit booking fields, elevate status, or delete
        self.client.force_authenticate(user=self.customer_a)
        self.assertEqual(
            self.client.patch(detail_url, {'status': 'confirmed'}, format='json').status_code,
            status.HTTP_403_FORBIDDEN,
        )
        self.assertEqual(
            self.client.patch(detail_url, {'location': 'Tampered Venue'}, format='json').status_code,
            status.HTTP_403_FORBIDDEN,
        )
        self.assertEqual(self.client.delete(detail_url).status_code, status.HTTP_403_FORBIDDEN)

        # Other user cannot list, view, modify, or cancel owner's booking
        self.client.force_authenticate(user=self.customer_b)
        self.assertEqual(len(self.client.get(self.list_create_url).data), 0)
        self.assertEqual(self.client.get(detail_url).status_code, status.HTTP_404_NOT_FOUND)
        self.assertEqual(self.client.post(cancel_url).status_code, status.HTTP_404_NOT_FOUND)

    def test_pending_booking_can_be_cancelled_but_confirmed_cannot(self):
        booking = Booking.objects.create(
            customer=self.customer_a,
            event_type='weddings',
            selected_package='grand-production',
            event_date='August 2027',
            location='Udaipur City Palace',
        )
        cancel_url = reverse('bookings:booking-cancel', args=[booking.id])
        status_url = reverse('bookings:booking-update-status', args=[booking.id])

        # Owner can cancel pending booking
        self.client.force_authenticate(user=self.customer_a)
        cancel_resp = self.client.post(cancel_url)
        self.assertEqual(cancel_resp.status_code, status.HTTP_200_OK)
        booking.refresh_from_db()
        self.assertEqual(booking.status, BookingStatus.CANCELLED)

        # Customer cannot access admin status endpoint
        self.assertEqual(
            self.client.patch(status_url, {'status': BookingStatus.CONFIRMED}, format='json').status_code,
            status.HTTP_403_FORBIDDEN,
        )

        # Admin confirms booking, after which direct customer cancel is blocked
        self.client.force_authenticate(user=self.admin_user)
        admin_resp = self.client.patch(
            status_url,
            {'status': BookingStatus.CONFIRMED, 'admin_notes': 'Deposit cleared.'},
            format='json',
        )
        self.assertEqual(admin_resp.status_code, status.HTTP_200_OK)

        self.client.force_authenticate(user=self.customer_a)
        blocked_cancel = self.client.post(cancel_url)
        self.assertEqual(blocked_cancel.status_code, status.HTTP_400_BAD_REQUEST)
