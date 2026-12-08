from rest_framework import permissions, status, viewsets
from rest_framework.response import Response
from rest_framework.throttling import AnonRateThrottle, ScopedRateThrottle, UserRateThrottle

from .models import Enquiry, EnquiryStatus
from .serializers import (
    EnquiryAdminSerializer,
    EnquiryCreateSerializer,
    EnquiryCustomerSerializer,
)


class IsEnquiryOwnerOrAdmin(permissions.BasePermission):
    """Allow staff full access and enquiry owners read-only access to their own submissions."""

    def has_object_permission(self, request, view, obj):
        if not request.user or not request.user.is_authenticated:
            return False
        if request.user.is_staff:
            return True
        if request.method in permissions.SAFE_METHODS:
            return obj.user_id == request.user.id
        return False


class EnquiryViewSet(viewsets.ModelViewSet):
    """Public enquiry submission plus customer-scoped reads and admin management."""

    http_method_names = ['get', 'post', 'patch', 'put', 'delete', 'head', 'options']

    def get_permissions(self):
        if self.action == 'create':
            return [permissions.AllowAny()]
        if self.action in ('update', 'partial_update', 'destroy'):
            return [permissions.IsAdminUser()]
        return [permissions.IsAuthenticated(), IsEnquiryOwnerOrAdmin()]

    def get_throttles(self):
        if self.action == 'create':
            self.throttle_scope = 'enquiry_submit'
            return [ScopedRateThrottle(), AnonRateThrottle(), UserRateThrottle()]
        return [AnonRateThrottle(), UserRateThrottle()]

    def get_serializer_class(self):
        if self.action == 'create':
            return EnquiryCreateSerializer
        if self.request.user.is_staff:
            return EnquiryAdminSerializer
        return EnquiryCustomerSerializer

    def get_queryset(self):
        user = self.request.user
        if not user or not user.is_authenticated:
            return Enquiry.objects.none()

        queryset = Enquiry.objects.select_related('user')
        if not user.is_staff:
            queryset = queryset.filter(user=user)

        status_filter = self.request.query_params.get('status')
        if status_filter:
            queryset = queryset.filter(status=status_filter)
        return queryset

    def create(self, request, *args, **kwargs):
        serializer = self.get_serializer(data=request.data)
        serializer.is_valid(raise_exception=True)
        enquiry = serializer.save()
        return Response(
            {
                'detail': 'Your consultation dossier has been received.',
                'enquiry': EnquiryCreateSerializer(enquiry).data,
            },
            status=status.HTTP_201_CREATED,
        )
