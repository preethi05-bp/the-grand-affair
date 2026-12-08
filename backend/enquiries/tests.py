from django.contrib.auth import get_user_model
from django.core.cache import cache
from django.urls import reverse
from rest_framework import status
from rest_framework.test import APITestCase

from .models import Enquiry, EnquiryStatus

User = get_user_model()


class EnquiriesAPITests(APITestCase):
    """Tests covering public enquiry intake, frontend choice normalization, scoping, and admin control."""

    def setUp(self):
        cache.clear()
        self.list_create_url = reverse('enquiries:enquiry-list')
        self.customer_a = User.objects.create_user(
            email='customera@example.com',
            password='GrandAffair!2027Luxury',
            first_name='Ananya',
            last_name='Rao',
        )
        self.customer_b = User.objects.create_user(
            email='customerb@example.com',
            password='GrandAffair!2027Luxury',
            first_name='Julian',
            last_name='Mercer',
        )
        self.admin_user = User.objects.create_superuser(
            email='director@thegrandaffair.com',
            password='GrandAffair!2027Director',
            first_name='Atelier',
            last_name='Director',
        )

    def test_public_enquiry_submission_matches_frontend_fields(self):
        payload = {
            'full_name': 'Meera Kapoor',
            'email': '  Meera@Example.COM ',
            'phone': '+91 98201 12345',
            'event_type': 'Weddings',
            'selected_package': 'The Grand Production',
            'preferred_theme': 'Royal Elegance',
            'flower_color': 'ivory-champagne',
            'lighting': 'candlelit',
            'decor': 'mandap',
            'event_date': 'September 2027',
            'location': 'Villa Balbiano, Lake Como',
            'guest_count': '140 seated guests',
            'budget': '$95,000',
            'vision': 'Three-day lakeside architectural celebration.',
            'status': 'quoted',
        }
        response = self.client.post(self.list_create_url, payload, format='json')
        self.assertEqual(response.status_code, status.HTTP_201_CREATED)

        data = response.data['enquiry']
        self.assertTrue(data['reference_code'].startswith('TGA-ENQ-'))
        self.assertEqual(data['email'], 'meera@example.com')
        self.assertEqual(data['event_type'], 'weddings')
        self.assertEqual(data['selected_package'], 'grand-production')
        self.assertEqual(data['preferred_theme'], 'royal-elegance')
        self.assertEqual(data['flower_color'], 'ivory-champagne')
        self.assertEqual(data['lighting'], 'candlelit')
        self.assertEqual(data['decor'], 'mandap')
        self.assertEqual(data['status'], EnquiryStatus.NEW)
        self.assertNotIn('admin_notes', data)

        enquiry = Enquiry.objects.get(pk=data['id'])
        self.assertIsNone(enquiry.user)
        self.assertEqual(enquiry.status, EnquiryStatus.NEW)

    def test_authenticated_enquiry_scoping_and_isolation(self):
        # Anonymous enquiry sharing customer_a email must NOT leak to customer_a reads
        Enquiry.objects.create(
            full_name='Unverified Guest',
            email='customera@example.com',
            vision='Unverified public submission.',
        )

        self.client.force_authenticate(user=self.customer_a)
        create_resp = self.client.post(
            self.list_create_url,
            {
                'full_name': 'Ananya Rao',
                'email': 'customera@example.com',
                'event_type': 'Engagements',
                'selected_package': 'Atelier Curation',
                'preferred_theme': 'Garden Romance',
                'vision': 'Private conservatory dinner.',
            },
            format='json',
        )
        self.assertEqual(create_resp.status_code, status.HTTP_201_CREATED)
        enquiry_id = create_resp.data['enquiry']['id']

        enquiry = Enquiry.objects.get(pk=enquiry_id)
        self.assertEqual(enquiry.user_id, self.customer_a.id)

        # Customer A sees only their authenticated enquiry
        list_a = self.client.get(self.list_create_url)
        self.assertEqual(list_a.status_code, status.HTTP_200_OK)
        self.assertEqual(len(list_a.data), 1)
        self.assertEqual(list_a.data[0]['id'], enquiry_id)

        # Customer A cannot mutate or delete their submitted enquiry directly
        detail_url = reverse('enquiries:enquiry-detail', args=[enquiry_id])
        self.assertEqual(
            self.client.patch(detail_url, {'status': 'quoted'}, format='json').status_code,
            status.HTTP_403_FORBIDDEN,
        )
        self.assertEqual(self.client.delete(detail_url).status_code, status.HTTP_403_FORBIDDEN)

        # Customer B sees zero enquiries and receives 404 on Customer A's detail URL
        self.client.force_authenticate(user=self.customer_b)
        list_b = self.client.get(self.list_create_url)
        self.assertEqual(list_b.status_code, status.HTTP_200_OK)
        self.assertEqual(len(list_b.data), 0)
        self.assertEqual(self.client.get(detail_url).status_code, status.HTTP_404_NOT_FOUND)

    def test_admin_can_filter_and_manage_enquiry_status(self):
        enquiry = Enquiry.objects.create(
            user=self.customer_a,
            full_name='Ananya Rao',
            email='customera@example.com',
            vision='Candlelit garden ceremony.',
        )
        self.client.force_authenticate(user=self.admin_user)

        detail_url = reverse('enquiries:enquiry-detail', args=[enquiry.id])
        patch_resp = self.client.patch(
            detail_url,
            {
                'status': EnquiryStatus.CONSULTATION_SCHEDULED,
                'admin_notes': 'Salon consultation confirmed for Friday.',
            },
            format='json',
        )
        self.assertEqual(patch_resp.status_code, status.HTTP_200_OK)
        self.assertEqual(patch_resp.data['status'], EnquiryStatus.CONSULTATION_SCHEDULED)

        # Customer view omits internal admin_notes
        self.client.force_authenticate(user=self.customer_a)
        customer_detail = self.client.get(detail_url)
        self.assertEqual(customer_detail.status_code, status.HTTP_200_OK)
        self.assertNotIn('admin_notes', customer_detail.data)
        self.assertEqual(customer_detail.data['status'], EnquiryStatus.CONSULTATION_SCHEDULED)

    def test_invalid_choice_rejected(self):
        bad_resp = self.client.post(
            self.list_create_url,
            {
                'full_name': 'Guest User',
                'email': 'guest@example.com',
                'preferred_theme': 'nonexistent-theme',
                'vision': 'Testing validation.',
            },
            format='json',
        )
        self.assertEqual(bad_resp.status_code, status.HTTP_400_BAD_REQUEST)

    def test_public_submission_rate_limit_enforced(self):
        cache.clear()
        for idx in range(10):
            resp = self.client.post(
                self.list_create_url,
                {
                    'full_name': f'Guest {idx}',
                    'email': f'guest{idx}@example.com',
                    'vision': 'Enquiry message.',
                },
                format='json',
            )
            self.assertEqual(resp.status_code, status.HTTP_201_CREATED)

        throttled = self.client.post(
            self.list_create_url,
            {
                'full_name': 'Guest Over Limit',
                'email': 'guest11@example.com',
                'vision': 'Over limit.',
            },
            format='json',
        )
        self.assertEqual(throttled.status_code, status.HTTP_429_TOO_MANY_REQUESTS)
