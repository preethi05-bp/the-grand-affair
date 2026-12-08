from rest_framework import permissions, status, viewsets
from rest_framework.decorators import action
from rest_framework.response import Response

from .models import Booking, BookingStatus
from .serializers import (
    BookingAdminSerializer,
    BookingCreateSerializer,
    BookingCustomerSerializer,
    BookingStatusUpdateSerializer,
)


class IsBookingOwnerOrAdmin(permissions.BasePermission):
    """Allow staff full booking management and owners read/pending-cancel access only."""

    def has_object_permission(self, request, view, obj):
        if not request.user or not request.user.is_authenticated:
            return False
        if request.user.is_staff:
            return True
        if view.action == 'cancel':
            return obj.customer_id == request.user.id
        if request.method in permissions.SAFE_METHODS:
            return obj.customer_id == request.user.id
        return False


class BookingViewSet(viewsets.ModelViewSet):
    """Authenticated booking endpoints with strict ownership and status controls."""

    http_method_names = ['get', 'post', 'patch', 'put', 'delete', 'head', 'options']

    def get_permissions(self):
        if self.action in ('update', 'partial_update', 'destroy', 'update_status'):
            return [permissions.IsAdminUser()]
        if self.action == 'cancel':
            return [permissions.IsAuthenticated(), IsBookingOwnerOrAdmin()]
        return [permissions.IsAuthenticated(), IsBookingOwnerOrAdmin()]

    def get_serializer_class(self):
        if self.action == 'create':
            return BookingCreateSerializer
        if self.action == 'update_status':
            return BookingStatusUpdateSerializer
        if self.request.user.is_staff:
            return BookingAdminSerializer
        return BookingCustomerSerializer

    def get_queryset(self):
        user = self.request.user
        if not user or not user.is_authenticated:
            return Booking.objects.none()

        queryset = Booking.objects.select_related('customer', 'enquiry')
        if not user.is_staff:
            queryset = queryset.filter(customer=user)

        status_filter = self.request.query_params.get('status')
        if status_filter:
            queryset = queryset.filter(status=status_filter)
        return queryset

    def create(self, request, *args, **kwargs):
        serializer = self.get_serializer(data=request.data)
        serializer.is_valid(raise_exception=True)
        booking = serializer.save()
        return Response(
            {
                'detail': 'Booking request submitted successfully.',
                'booking': BookingCustomerSerializer(booking).data,
            },
            status=status.HTTP_201_CREATED,
        )

    @action(detail=True, methods=['post'], url_path='cancel')
    def cancel(self, request, pk=None):
        """Allow the owning customer to cancel a booking only while still pending review."""
        booking = self.get_object()
        if booking.status != BookingStatus.PENDING:
            return Response(
                {
                    'detail': (
                        'Only pending bookings can be cancelled directly. '
                        'Please contact your event director for assistance.'
                    )
                },
                status=status.HTTP_400_BAD_REQUEST,
            )

        booking.status = BookingStatus.CANCELLED
        booking.save(update_fields=['status', 'updated_at'])
        return Response(
            {
                'detail': 'Booking cancelled.',
                'booking': BookingCustomerSerializer(booking).data,
            },
            status=status.HTTP_200_OK,
        )

    @action(
        detail=True,
        methods=['post', 'patch'],
        url_path='status',
        permission_classes=[permissions.IsAdminUser],
    )
    def update_status(self, request, pk=None):
        """Admin-only endpoint for transitioning booking status and internal concierge notes."""
        booking = self.get_object()
        serializer = self.get_serializer(booking, data=request.data, partial=True)
        serializer.is_valid(raise_exception=True)
        serializer.save()
        return Response(
            {
                'detail': 'Booking status updated.',
                'booking': BookingAdminSerializer(booking).data,
            },
            status=status.HTTP_200_OK,
        )
