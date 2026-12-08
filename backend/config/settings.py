"""
Django settings for THE GRAND AFFAIR backend.
"""

import os
import shutil
from pathlib import Path
import environ

# On Windows hosts where psycopg_binary's bundled DLL is blocked by Application Control
# and no libpq.dll is already discoverable on PATH, append an installed PostgreSQL bin
# directory as a fallback so psycopg can use its pure-Python ctypes wrapper without
# overriding any existing PATH-configured PostgreSQL installation.
if os.name == 'nt' and shutil.which('libpq.dll') is None:
    _existing_path = os.environ.get('PATH', '')
    _has_libpq = any(
        (Path(entry) / 'libpq.dll').is_file()
        for entry in _existing_path.split(os.pathsep)
        if entry
    )
    if not _has_libpq:
        for _pg_bin in sorted(Path(r'C:\Program Files\PostgreSQL').glob('*/bin'), reverse=True):
            if (_pg_bin / 'libpq.dll').is_file():
                os.environ['PATH'] = f"{_existing_path}{os.pathsep}{_pg_bin}" if _existing_path else str(_pg_bin)
                break

# Build paths inside the project like this: BASE_DIR / 'subdir'.
BASE_DIR = Path(__file__).resolve().parent.parent

env = environ.Env(
    DEBUG=(bool, False),
)

env_file = BASE_DIR / '.env'
if env_file.is_file():
    environ.Env.read_env(env_file)

# Core security settings (must come from environment variables; no hardcoded secrets)
SECRET_KEY = env('SECRET_KEY')
DEBUG = env.bool('DEBUG', default=False)
ALLOWED_HOSTS = env.list('ALLOWED_HOSTS', default=[])


# Application definition
INSTALLED_APPS = [
    'django.contrib.admin',
    'django.contrib.auth',
    'django.contrib.contenttypes',
    'django.contrib.sessions',
    'django.contrib.messages',
    'django.contrib.staticfiles',
    # Third-party apps
    'rest_framework',
    'corsheaders',
    # Local domain apps
    'accounts.apps.AccountsConfig',
    'enquiries.apps.EnquiriesConfig',
    'bookings.apps.BookingsConfig',
]

AUTH_USER_MODEL = 'accounts.User'

MIDDLEWARE = [
    'django.middleware.security.SecurityMiddleware',
    'corsheaders.middleware.CorsMiddleware',
    'django.contrib.sessions.middleware.SessionMiddleware',
    'django.middleware.common.CommonMiddleware',
    'django.middleware.csrf.CsrfViewMiddleware',
    'django.contrib.auth.middleware.AuthenticationMiddleware',
    'django.contrib.messages.middleware.MessageMiddleware',
    'django.middleware.clickjacking.XFrameOptionsMiddleware',
]

ROOT_URLCONF = 'config.urls'

TEMPLATES = [
    {
        'BACKEND': 'django.template.backends.django.DjangoTemplates',
        'DIRS': [],
        'APP_DIRS': True,
        'OPTIONS': {
            'context_processors': [
                'django.template.context_processors.request',
                'django.contrib.auth.context_processors.auth',
                'django.contrib.messages.context_processors.messages',
            ],
        },
    },
]

WSGI_APPLICATION = 'config.wsgi.application'
ASGI_APPLICATION = 'config.asgi.application'


# Database — PostgreSQL via psycopg (configured exclusively via environment variables)
if env.str('DATABASE_URL', default=''):
    DATABASES = {
        'default': env.db('DATABASE_URL', engine='django.db.backends.postgresql'),
    }
    DATABASES['default']['CONN_MAX_AGE'] = env.int('DB_CONN_MAX_AGE', default=60)
    DATABASES['default'].setdefault('OPTIONS', {}).setdefault('connect_timeout', 10)
else:
    DATABASES = {
        'default': {
            'ENGINE': 'django.db.backends.postgresql',
            'NAME': env.str('POSTGRES_DB'),
            'USER': env.str('POSTGRES_USER'),
            'PASSWORD': env.str('POSTGRES_PASSWORD'),
            'HOST': env.str('POSTGRES_HOST', default='localhost'),
            'PORT': env.str('POSTGRES_PORT', default='5432'),
            'CONN_MAX_AGE': env.int('DB_CONN_MAX_AGE', default=60),
            'OPTIONS': {
                'connect_timeout': 10,
            },
        }
    }

_db_sslmode = env.str('DB_SSLMODE', default='')
if _db_sslmode:
    DATABASES['default'].setdefault('OPTIONS', {})['sslmode'] = _db_sslmode


# Password validation
AUTH_PASSWORD_VALIDATORS = [
    {
        'NAME': 'django.contrib.auth.password_validation.UserAttributeSimilarityValidator',
    },
    {
        'NAME': 'django.contrib.auth.password_validation.MinimumLengthValidator',
        'OPTIONS': {'min_length': 10},
    },
    {
        'NAME': 'django.contrib.auth.password_validation.CommonPasswordValidator',
    },
    {
        'NAME': 'django.contrib.auth.password_validation.NumericPasswordValidator',
    },
]


# Internationalization & Timezone
LANGUAGE_CODE = 'en-us'
TIME_ZONE = 'Asia/Kolkata'
USE_I18N = True
USE_TZ = True


# Static files
STATIC_URL = 'static/'
STATIC_ROOT = BASE_DIR / 'staticfiles'

DEFAULT_AUTO_FIELD = 'django.db.models.BigAutoField'


# Django REST Framework
REST_FRAMEWORK = {
    'DEFAULT_AUTHENTICATION_CLASSES': [
        'rest_framework.authentication.SessionAuthentication',
    ],
    'DEFAULT_PERMISSION_CLASSES': [
        'rest_framework.permissions.IsAuthenticated',
    ],
    'DEFAULT_RENDERER_CLASSES': (
        [
            'rest_framework.renderers.JSONRenderer',
            'rest_framework.renderers.BrowsableAPIRenderer',
        ]
        if DEBUG
        else ['rest_framework.renderers.JSONRenderer']
    ),
    'DEFAULT_THROTTLE_CLASSES': [
        'rest_framework.throttling.AnonRateThrottle',
        'rest_framework.throttling.UserRateThrottle',
        'rest_framework.throttling.ScopedRateThrottle',
    ],
    'DEFAULT_THROTTLE_RATES': {
        'anon': '30/minute',
        'user': '120/minute',
        'register': '10/hour',
        'login': '10/minute',
        'enquiry_submit': '10/hour',
    },
}


# CORS & CSRF Configuration (strict origin allowlist; no wildcards)
CORS_ALLOW_ALL_ORIGINS = False
CORS_ALLOW_CREDENTIALS = True

if DEBUG:
    CORS_ALLOWED_ORIGINS = env.list(
        'CORS_ALLOWED_ORIGINS',
        default=[
            'http://localhost:5173',
            'http://localhost:5174',
        ],
    )
    CSRF_TRUSTED_ORIGINS = env.list(
        'CSRF_TRUSTED_ORIGINS',
        default=[
            'http://localhost:5173',
            'http://localhost:5174',
        ],
    )
else:
    CORS_ALLOWED_ORIGINS = env.list('CORS_ALLOWED_ORIGINS', default=[])
    CSRF_TRUSTED_ORIGINS = env.list('CSRF_TRUSTED_ORIGINS', default=[])


# Session, CSRF, and HTTP/HTTPS Security Settings
# When DEBUG=True, HTTPS enforcement defaults to False so local HTTP development works cleanly;
# when DEBUG=False, full HTTPS/HSTS and secure-cookie protections activate automatically.
USE_HTTPS = env.bool('USE_HTTPS', default=not DEBUG)

SESSION_COOKIE_AGE = env.int('SESSION_COOKIE_AGE', default=604800)
SESSION_COOKIE_HTTPONLY = True
SESSION_COOKIE_SAMESITE = env.str('SESSION_COOKIE_SAMESITE', default='Lax')
SESSION_COOKIE_SECURE = env.bool('SESSION_COOKIE_SECURE', default=USE_HTTPS)

CSRF_COOKIE_HTTPONLY = env.bool('CSRF_COOKIE_HTTPONLY', default=False)
CSRF_COOKIE_SAMESITE = env.str('CSRF_COOKIE_SAMESITE', default='Lax')
CSRF_COOKIE_SECURE = env.bool('CSRF_COOKIE_SECURE', default=USE_HTTPS)

SECURE_SSL_REDIRECT = env.bool('SECURE_SSL_REDIRECT', default=USE_HTTPS)
SECURE_HSTS_SECONDS = env.int('SECURE_HSTS_SECONDS', default=31536000 if USE_HTTPS else 0)
SECURE_HSTS_INCLUDE_SUBDOMAINS = env.bool('SECURE_HSTS_INCLUDE_SUBDOMAINS', default=USE_HTTPS)
SECURE_HSTS_PRELOAD = env.bool('SECURE_HSTS_PRELOAD', default=False)

SECURE_CONTENT_TYPE_NOSNIFF = True
SECURE_REFERRER_POLICY = 'strict-origin-when-cross-origin'
X_FRAME_OPTIONS = 'DENY'

if env.bool('BEHIND_PROXY', default=False):
    SECURE_PROXY_SSL_HEADER = ('HTTP_X_FORWARDED_PROTO', 'https')
