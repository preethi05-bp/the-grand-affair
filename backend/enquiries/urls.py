from django.urls import include, path
from rest_framework.routers import DefaultRouter

from .views import EnquiryViewSet

app_name = 'enquiries'

router = DefaultRouter()
router.register('', EnquiryViewSet, basename='enquiry')

urlpatterns = [
    path('', include(router.urls)),
]
