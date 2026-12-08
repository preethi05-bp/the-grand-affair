from django.contrib.auth import get_user_model
from django.contrib.auth.password_validation import validate_password
from rest_framework import serializers

from config.domain import normalize_email, validate_clean_text, validate_phone_number

User = get_user_model()


def split_full_name(full_name: str) -> tuple[str, str]:
    """Split a full name string into (first_name, last_name)."""
    parts = full_name.strip().split(None, 1)
    if not parts:
        return '', ''
    first = parts[0]
    last = parts[1] if len(parts) > 1 else ''
    return first, last


class UserProfileSerializer(serializers.ModelSerializer):
    """Sanitized representation and safe profile update serializer for the current user."""

    full_name = serializers.SerializerMethodField()
    name = serializers.CharField(
        write_only=True,
        required=False,
        allow_blank=True,
        max_length=150,
    )

    class Meta:
        model = User
        fields = (
            'id',
            'email',
            'first_name',
            'last_name',
            'full_name',
            'name',
            'phone',
            'is_customer',
            'is_staff',
            'date_joined',
        )
        read_only_fields = (
            'id',
            'email',
            'full_name',
            'is_customer',
            'is_staff',
            'date_joined',
        )

    def get_full_name(self, obj) -> str:
        return obj.get_full_name() or obj.email

    def validate_first_name(self, value: str) -> str:
        return validate_clean_text(value, 'First name', allow_empty=False)

    def validate_last_name(self, value: str) -> str:
        return validate_clean_text(value, 'Last name', allow_empty=True)

    def validate_name(self, value: str) -> str:
        return validate_clean_text(value, 'Name', allow_empty=True)

    def validate_phone(self, value: str) -> str:
        return validate_phone_number(value)

    def validate(self, attrs):
        raw_name = attrs.pop('name', None)
        if raw_name is not None:
            if not raw_name:
                raise serializers.ValidationError({'name': 'Name cannot be blank.'})
            first_name, last_name = split_full_name(raw_name)
            attrs.setdefault('first_name', first_name)
            attrs.setdefault('last_name', last_name)
        return attrs


class RegisterSerializer(serializers.Serializer):
    """Customer registration serializer enforcing password validation and non-privileged user creation."""

    email = serializers.EmailField(max_length=254)
    name = serializers.CharField(max_length=150, required=False, allow_blank=True, write_only=True)
    full_name = serializers.CharField(max_length=150, required=False, allow_blank=True, write_only=True)
    first_name = serializers.CharField(max_length=150, required=False, allow_blank=True)
    last_name = serializers.CharField(max_length=150, required=False, allow_blank=True, default='')
    phone = serializers.CharField(max_length=24, required=False, allow_blank=True, default='')
    password = serializers.CharField(
        write_only=True,
        min_length=8,
        max_length=128,
        trim_whitespace=False,
        style={'input_type': 'password'},
    )

    def validate_email(self, value: str) -> str:
        email = normalize_email(value)
        if User.objects.filter(email__iexact=email).exists():
            raise serializers.ValidationError('An account with this email already exists.')
        return email

    def validate_first_name(self, value: str) -> str:
        return validate_clean_text(value, 'First name', allow_empty=True)

    def validate_last_name(self, value: str) -> str:
        return validate_clean_text(value, 'Last name', allow_empty=True)

    def validate_name(self, value: str) -> str:
        return validate_clean_text(value, 'Name', allow_empty=True)

    def validate_full_name(self, value: str) -> str:
        return validate_clean_text(value, 'Full name', allow_empty=True)

    def validate_phone(self, value: str) -> str:
        return validate_phone_number(value)

    def validate(self, attrs):
        first_name = attrs.get('first_name', '')
        last_name = attrs.get('last_name', '')
        combined_name = attrs.pop('full_name', '') or attrs.pop('name', '')

        if not first_name and combined_name:
            parsed_first, parsed_last = split_full_name(combined_name)
            first_name = parsed_first
            if not last_name:
                last_name = parsed_last

        if not first_name:
            raise serializers.ValidationError({'name': 'Please provide your name or first_name.'})

        attrs['first_name'] = first_name
        attrs['last_name'] = last_name

        candidate_user = User(
            email=attrs['email'],
            first_name=first_name,
            last_name=last_name,
        )
        validate_password(attrs['password'], user=candidate_user)
        return attrs

    def create(self, validated_data):
        return User.objects.create_user(
            email=validated_data['email'],
            password=validated_data['password'],
            first_name=validated_data['first_name'],
            last_name=validated_data.get('last_name', ''),
            phone=validated_data.get('phone', ''),
        )


class LoginSerializer(serializers.Serializer):
    """Credential payload serializer for session authentication."""

    email = serializers.EmailField(max_length=254)
    password = serializers.CharField(
        write_only=True,
        trim_whitespace=False,
        style={'input_type': 'password'},
    )

    def validate_email(self, value: str) -> str:
        return normalize_email(value)
