from django.contrib.auth import authenticate, get_user_model, login, logout
from django.middleware.csrf import get_token
from django.utils.decorators import method_decorator
from django.views.decorators.csrf import csrf_protect, ensure_csrf_cookie
from rest_framework import generics, status
from rest_framework.permissions import AllowAny, IsAuthenticated
from rest_framework.response import Response
from rest_framework.throttling import AnonRateThrottle, ScopedRateThrottle, UserRateThrottle
from rest_framework.views import APIView

from .serializers import LoginSerializer, RegisterSerializer, UserProfileSerializer

User = get_user_model()


class CsrfTokenView(APIView):
    """Issue and refresh a CSRF cookie for the SPA client before unsafe requests."""

    permission_classes = [AllowAny]
    throttle_classes = [AnonRateThrottle, UserRateThrottle]

    @method_decorator(ensure_csrf_cookie)
    def get(self, request):
        return Response(
            {
                'detail': 'CSRF cookie set.',
                'csrf_token': get_token(request),
            },
            status=status.HTTP_200_OK,
        )


class RegisterView(APIView):
    """Public rate-limited customer registration endpoint."""

    permission_classes = [AllowAny]
    throttle_classes = [ScopedRateThrottle, AnonRateThrottle]
    throttle_scope = 'register'

    def post(self, request):
        serializer = RegisterSerializer(data=request.data)
        serializer.is_valid(raise_exception=True)
        user = serializer.save()
        return Response(
            {
                'detail': 'Customer account registered successfully.',
                'user': UserProfileSerializer(user).data,
            },
            status=status.HTTP_201_CREATED,
        )


@method_decorator(csrf_protect, name='dispatch')
class LoginView(APIView):
    """Session-based authentication endpoint supporting case-insensitive email lookup."""

    permission_classes = [AllowAny]
    throttle_classes = [ScopedRateThrottle, AnonRateThrottle]
    throttle_scope = 'login'

    def post(self, request):
        serializer = LoginSerializer(data=request.data)
        serializer.is_valid(raise_exception=True)

        submitted_email = serializer.validated_data['email']
        password = serializer.validated_data['password']

        matched_email = (
            User.objects.filter(email__iexact=submitted_email)
            .values_list('email', flat=True)
            .first()
            or submitted_email
        )
        user = authenticate(request, username=matched_email, password=password)
        if user is None:
            return Response(
                {'detail': 'Invalid email or password.'},
                status=status.HTTP_401_UNAUTHORIZED,
            )

        login(request, user)
        return Response(
            {
                'detail': 'Login successful.',
                'user': UserProfileSerializer(user).data,
            },
            status=status.HTTP_200_OK,
        )


class LogoutView(APIView):
    """Terminate the current authenticated session."""

    permission_classes = [IsAuthenticated]

    def post(self, request):
        logout(request)
        return Response(
            {'detail': 'Successfully logged out.'},
            status=status.HTTP_200_OK,
        )


class CurrentUserProfileView(generics.RetrieveUpdateAPIView):
    """Retrieve or update only safe profile fields for the authenticated user."""

    permission_classes = [IsAuthenticated]
    serializer_class = UserProfileSerializer

    def get_object(self):
        return self.request.user
