from django.contrib.auth import get_user_model
from django.core.cache import cache
from django.urls import reverse
from rest_framework import status
from rest_framework.test import APIClient, APITestCase

User = get_user_model()


class AccountsAPITests(APITestCase):
    """Security and functional tests for customer registration, session auth, CSRF, and profile updates."""

    def setUp(self):
        cache.clear()
        self.register_url = reverse('accounts:register')
        self.login_url = reverse('accounts:login')
        self.logout_url = reverse('accounts:logout')
        self.profile_url = reverse('accounts:profile')
        self.csrf_url = reverse('accounts:csrf')
        self.strong_password = 'GrandAffair!2027Luxury'

    def test_register_customer_with_name_and_phone(self):
        response = self.client.post(
            self.register_url,
            {
                'email': '  Alice.Vance@Example.COM ',
                'name': 'Alice Vance',
                'phone': '+1 (212) 555-0194',
                'password': self.strong_password,
            },
            format='json',
        )
        self.assertEqual(response.status_code, status.HTTP_201_CREATED)
        user_data = response.data['user']
        self.assertEqual(user_data['email'], 'alice.vance@example.com')
        self.assertEqual(user_data['first_name'], 'Alice')
        self.assertEqual(user_data['last_name'], 'Vance')
        self.assertEqual(user_data['phone'], '+1 (212) 555-0194')
        self.assertTrue(user_data['is_customer'])
        self.assertFalse(user_data['is_staff'])
        self.assertNotIn('password', user_data)

        user = User.objects.get(email='alice.vance@example.com')
        self.assertTrue(user.check_password(self.strong_password))
        self.assertNotEqual(user.password, self.strong_password)
        self.assertFalse(user.is_staff)
        self.assertFalse(user.is_superuser)
        self.assertTrue(user.is_customer)

    def test_register_rejects_weak_password_and_duplicate_email(self):
        weak_resp = self.client.post(
            self.register_url,
            {
                'email': 'client1@example.com',
                'name': 'Client One',
                'password': 'password',
            },
            format='json',
        )
        self.assertEqual(weak_resp.status_code, status.HTTP_400_BAD_REQUEST)

        User.objects.create_user(
            email='taken@example.com',
            password=self.strong_password,
            first_name='First',
            last_name='User',
        )
        dup_resp = self.client.post(
            self.register_url,
            {
                'email': 'TAKEN@example.com',
                'name': 'Second User',
                'password': self.strong_password,
            },
            format='json',
        )
        self.assertEqual(dup_resp.status_code, status.HTTP_400_BAD_REQUEST)

    def test_register_prevents_privilege_escalation(self):
        response = self.client.post(
            self.register_url,
            {
                'email': 'escalate@example.com',
                'first_name': 'Sneaky',
                'last_name': 'User',
                'password': self.strong_password,
                'is_staff': True,
                'is_superuser': True,
                'is_customer': False,
            },
            format='json',
        )
        self.assertEqual(response.status_code, status.HTTP_201_CREATED)
        user = User.objects.get(email='escalate@example.com')
        self.assertFalse(user.is_staff)
        self.assertFalse(user.is_superuser)
        self.assertTrue(user.is_customer)

    def test_login_logout_and_case_insensitive_email(self):
        User.objects.create_user(
            email='bride@example.com',
            password=self.strong_password,
            first_name='Elena',
            last_name='Laurent',
        )

        # Unauthenticated profile access denied
        self.assertEqual(self.client.get(self.profile_url).status_code, status.HTTP_403_FORBIDDEN)

        # Invalid password rejected
        bad_login = self.client.post(
            self.login_url,
            {'email': 'bride@example.com', 'password': 'WrongPassword!123'},
            format='json',
        )
        self.assertEqual(bad_login.status_code, status.HTTP_401_UNAUTHORIZED)

        # Valid login succeeds with mixed-case email
        ok_login = self.client.post(
            self.login_url,
            {'email': 'BRIDE@Example.com', 'password': self.strong_password},
            format='json',
        )
        self.assertEqual(ok_login.status_code, status.HTTP_200_OK)
        self.assertEqual(ok_login.data['user']['email'], 'bride@example.com')

        # Profile readable when authenticated
        me_resp = self.client.get(self.profile_url)
        self.assertEqual(me_resp.status_code, status.HTTP_200_OK)
        self.assertEqual(me_resp.data['first_name'], 'Elena')

        # Logout invalidates session
        logout_resp = self.client.post(self.logout_url)
        self.assertEqual(logout_resp.status_code, status.HTTP_200_OK)
        self.assertEqual(self.client.get(self.profile_url).status_code, status.HTTP_403_FORBIDDEN)

    def test_profile_update_blocks_privilege_or_email_mutation(self):
        user = User.objects.create_user(
            email='profile@example.com',
            password=self.strong_password,
            first_name='Clara',
            last_name='Dupont',
            phone='+33 1 42 68 55 00',
        )
        self.client.force_authenticate(user=user)

        resp = self.client.patch(
            self.profile_url,
            {
                'first_name': 'Clara-Louise',
                'phone': '+33 1 42 68 55 99',
                'email': 'hijack@example.com',
                'is_staff': True,
                'is_superuser': True,
                'is_customer': False,
            },
            format='json',
        )
        self.assertEqual(resp.status_code, status.HTTP_200_OK)
        user.refresh_from_db()
        self.assertEqual(user.first_name, 'Clara-Louise')
        self.assertEqual(user.phone, '+33 1 42 68 55 99')
        self.assertEqual(user.email, 'profile@example.com')
        self.assertFalse(user.is_staff)
        self.assertFalse(user.is_superuser)
        self.assertTrue(user.is_customer)

    def test_csrf_enforced_for_session_authenticated_updates(self):
        User.objects.create_user(
            email='csrf@example.com',
            password=self.strong_password,
            first_name='Sofia',
            last_name='Rossi',
        )
        csrf_client = APIClient(enforce_csrf_checks=True)

        csrf_init = csrf_client.get(self.csrf_url)
        self.assertEqual(csrf_init.status_code, status.HTTP_200_OK)
        token = csrf_init.cookies['csrftoken'].value

        missing_login_csrf = csrf_client.post(
            self.login_url,
            {'email': 'csrf@example.com', 'password': self.strong_password},
        )
        self.assertEqual(missing_login_csrf.status_code, status.HTTP_403_FORBIDDEN)

        login_resp = csrf_client.post(
            self.login_url,
            {'email': 'csrf@example.com', 'password': self.strong_password},
            format='json',
            HTTP_X_CSRFTOKEN=token,
        )
        self.assertEqual(login_resp.status_code, status.HTTP_200_OK)

        # Authenticated PATCH without CSRF header must fail
        missing_csrf = csrf_client.patch(
            self.profile_url,
            {'phone': '+1 212 555 0100'},
            format='json',
        )
        self.assertEqual(missing_csrf.status_code, status.HTTP_403_FORBIDDEN)

        # Refresh CSRF token rotated on login and retry PATCH cleanly
        fresh_token = csrf_client.cookies['csrftoken'].value
        valid_patch = csrf_client.patch(
            self.profile_url,
            {'phone': '+1 212 555 0100'},
            format='json',
            HTTP_X_CSRFTOKEN=fresh_token,
        )
        self.assertEqual(valid_patch.status_code, status.HTTP_200_OK)

    def test_login_rate_limiting_enforced(self):
        for _ in range(10):
            resp = self.client.post(
                self.login_url,
                {'email': 'nobody@example.com', 'password': 'wrong'},
                format='json',
            )
            self.assertEqual(resp.status_code, status.HTTP_401_UNAUTHORIZED)

        throttled = self.client.post(
            self.login_url,
            {'email': 'nobody@example.com', 'password': 'wrong'},
            format='json',
        )
        self.assertEqual(throttled.status_code, status.HTTP_429_TOO_MANY_REQUESTS)
